<?php

use App\Support\Settings;
use Illuminate\Support\Facades\Storage;

if (! function_exists('settings')) {
    function settings(): Settings
    {
        return app(Settings::class);
    }
}

if (! function_exists('setting')) {
    function setting(string $key, mixed $default = null): mixed
    {
        return settings()->get($key, $default);
    }
}

if (! function_exists('setting_bool')) {
    function setting_bool(string $key, bool $default = false): bool
    {
        return settings()->bool($key, $default);
    }
}

if (! function_exists('setting_array')) {
    function setting_array(string $key, array $default = []): array
    {
        return settings()->array($key, $default);
    }
}

if (! function_exists('media_url')) {
    function media_url(?string $path, ?string $fallback = null): ?string
    {
        if (blank($path)) {
            return $fallback;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, 'data:')) {
            return $path;
        }

        if (str_starts_with($path, 'images/') || str_starts_with($path, 'build/') || str_starts_with($path, '/')) {
            return asset($path);
        }

        return Storage::disk('public')->url($path);
    }
}

if (! function_exists('highlight_word')) {
    /**
     * Wrap the first occurrence of a word/phrase in an orange span.
     * Returns sanitised HTML.
     */
    function highlight_word(?string $text, ?string $highlight): string
    {
        $text = e((string) $text);

        if (blank($highlight)) {
            return $text;
        }

        $needle = e($highlight);
        $position = strpos($text, $needle);

        if ($position !== false) {
            $text = substr_replace($text, '<span class="text-orange">'.$needle.'</span>', $position, strlen($needle));
        }

        if (str_ends_with($text, '.')) {
            $text = substr($text, 0, -1).'<span class="text-orange">.</span>';
        }

        return $text;
    }
}

if (! function_exists('paragraphs')) {
    function paragraphs(?string $text): array
    {
        return collect(preg_split('/\R{2,}/', (string) $text))
            ->map(fn ($paragraph) => trim($paragraph))
            ->filter()
            ->values()
            ->all();
    }
}
