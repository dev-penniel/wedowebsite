<?php

namespace App\Services;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMText;
use Illuminate\Support\Str;

class PostContent
{
    /**
     * Semantic elements the public article design supports.
     *
     * @var list<string>
     */
    private const ALLOWED_TAGS = [
        'p', 'br', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
        'strong', 'b', 'em', 'i', 'u', 's', 'strike', 'del',
        'blockquote', 'ul', 'ol', 'li', 'a', 'img', 'hr',
        'pre', 'code', 'figure', 'figcaption',
    ];

    /**
     * Tags whose entire contents must be removed rather than unwrapped.
     *
     * @var list<string>
     */
    private const DROP_TAGS = [
        'script', 'style', 'iframe', 'object', 'embed', 'form', 'input',
        'button', 'textarea', 'select', 'option', 'svg', 'math', 'link',
        'meta', 'base', 'template', 'noscript', 'video', 'audio', 'source',
        'track', 'canvas', 'applet', 'frame', 'frameset',
    ];

    /**
     * Convert stored content to sanitized public HTML.
     *
     * Legacy Markdown posts are converted, while visual editor posts (HTML)
     * are rendered directly. Both paths pass through the same sanitizer.
     */
    public static function toHtml(?string $content): string
    {
        $content = trim((string) $content);

        if ($content === '') {
            return '';
        }

        if (! self::isHtml($content)) {
            $content = Str::markdown($content, [
                'html_input' => 'strip',
                'allow_unsafe_links' => false,
            ]);
        }

        return self::sanitize($content);
    }

    /**
     * Convert stored content into HTML suitable for loading into the editor.
     */
    public static function toEditorHtml(?string $content): string
    {
        return self::toHtml($content);
    }

    /**
     * Sanitize content before it is persisted from the admin form.
     *
     * Existing Markdown passed outside the visual editor is kept as Markdown
     * so it can still be rendered by toHtml(); HTML is cleaned immediately.
     */
    public static function forStorage(?string $content): string
    {
        $content = trim((string) $content);

        if ($content === '' || ! self::isHtml($content)) {
            return $content;
        }

        return self::sanitize($content);
    }

    /**
     * Whether the submitted body actually contains visible content.
     */
    public static function hasContent(?string $content): bool
    {
        $content = (string) $content;

        if (preg_match('/<(img|hr)\b/i', $content) === 1) {
            return true;
        }

        $text = strip_tags($content);
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/[\s\x{00A0}]+/u', '', $text) ?? '';

        return $text !== '';
    }

    /**
     * Detect whether the body is HTML from an editor rather than Markdown.
     */
    public static function isHtml(string $content): bool
    {
        return preg_match('/<(p|div|h[1-6]|ul|ol|li|blockquote|pre|hr|figure|img|table)\b/i', $content) === 1;
    }

    /**
     * Allowlist sanitizer for article HTML.
     */
    public static function sanitize(string $html): string
    {
        $html = trim($html);

        if ($html === '') {
            return '';
        }

        $dom = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);

        $loaded = $dom->loadHTML(
            '<!DOCTYPE html><html><head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head><body>'.$html.'</body></html>',
            LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET
        );

        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        if (! $loaded) {
            return '';
        }

        $body = $dom->getElementsByTagName('body')->item(0);

        if (! $body) {
            return '';
        }

        self::cleanChildren($body);

        $output = '';

        foreach ($body->childNodes as $child) {
            $output .= $dom->saveHTML($child);
        }

        return trim($output);
    }

    private static function cleanChildren(DOMNode $parent): void
    {
        $child = $parent->firstChild;

        while ($child !== null) {
            $next = $child->nextSibling;

            if ($child instanceof DOMElement) {
                $tag = strtolower($child->tagName);

                if (in_array($tag, self::DROP_TAGS, true)) {
                    $parent->removeChild($child);
                } elseif (! in_array($tag, self::ALLOWED_TAGS, true)) {
                    self::cleanChildren($child);

                    while ($child->firstChild !== null) {
                        $parent->insertBefore($child->firstChild, $child);
                    }

                    $parent->removeChild($child);
                } elseif (self::cleanAttributes($child, $tag)) {
                    self::cleanChildren($child);
                } else {
                    $parent->removeChild($child);
                }
            } elseif ($child instanceof DOMText) {
                $text = str_replace("\u{00A0}", ' ', $child->nodeValue ?? '');

                if ($text !== $child->nodeValue) {
                    $child->nodeValue = $text;
                }
            } else {
                $parent->removeChild($child);
            }

            $child = $next;
        }
    }

    private static function cleanAttributes(DOMElement $element, string $tag): bool
    {
        $allowed = match ($tag) {
            'a' => ['href', 'title', 'target'],
            'img' => ['src', 'alt', 'title', 'width', 'height'],
            'ol' => ['start'],
            'li' => ['value'],
            default => [],
        };

        $names = [];

        foreach ($element->attributes as $attribute) {
            $names[] = $attribute->name;
        }

        foreach ($names as $name) {
            if (! in_array(strtolower($name), $allowed, true)) {
                $element->removeAttribute($name);
            }
        }

        if ($tag === 'a') {
            $href = $element->getAttribute('href');

            if ($href !== '') {
                $safe = self::safeUrl($href);

                if ($safe === null) {
                    $element->removeAttribute('href');
                } else {
                    $element->setAttribute('href', $safe);
                }
            } else {
                $element->removeAttribute('href');
            }

            if (strtolower($element->getAttribute('target')) === '_blank') {
                $element->setAttribute('target', '_blank');
                $element->setAttribute('rel', 'noopener noreferrer');
            } else {
                $element->removeAttribute('target');
                $element->removeAttribute('rel');
            }
        }

        if ($tag === 'img') {
            $src = self::safeUrl($element->getAttribute('src'), false);

            if ($src === null) {
                return false;
            }

            $element->setAttribute('src', $src);
            $element->setAttribute('alt', trim($element->getAttribute('alt')));

            foreach (['width', 'height'] as $dimension) {
                if ($element->hasAttribute($dimension) && preg_match('/^\d{1,5}$/', $element->getAttribute($dimension)) !== 1) {
                    $element->removeAttribute($dimension);
                }
            }
        }

        if ($tag === 'ol' && $element->hasAttribute('start') && preg_match('/^\d{1,5}$/', $element->getAttribute('start')) !== 1) {
            $element->removeAttribute('start');
        }

        if ($tag === 'li' && $element->hasAttribute('value') && preg_match('/^-?\d{1,5}$/', $element->getAttribute('value')) !== 1) {
            $element->removeAttribute('value');
        }

        return true;
    }

    private static function safeUrl(string $url, bool $allowContact = true): ?string
    {
        $url = trim(html_entity_decode($url, ENT_QUOTES | ENT_HTML5, 'UTF-8'));

        if ($url === '') {
            return null;
        }

        // Control characters and whitespace are common obfuscation tricks in
        // schemes such as "java\tscript:".
        if (preg_match('/[\x00-\x20\x7F]/', $url) === 1) {
            return null;
        }

        $lower = strtolower($url);

        if (str_starts_with($lower, 'javascript:') || str_starts_with($lower, 'data:') || str_starts_with($lower, 'vbscript:')) {
            return null;
        }

        if (str_starts_with($url, '#') || str_starts_with($url, '/') || str_starts_with($url, './') || str_starts_with($url, '../')) {
            return $url;
        }

        if (preg_match('/^[a-z][a-z0-9+.-]*:/i', $url) !== 1) {
            // Relative media / image / page paths.
            return $url;
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        $allowed = $allowContact ? ['http', 'https', 'mailto', 'tel'] : ['http', 'https'];

        return in_array($scheme, $allowed, true) ? $url : null;
    }
}
