import Quill from 'quill';
import 'quill/dist/quill.snow.css';
import '../css/post-editor.css';

const BlockEmbed = Quill.import('blots/block/embed');

class DividerBlot extends BlockEmbed {
    static blotName = 'divider';

    static tagName = 'HR';

    static value() {
        return true;
    }
}

Quill.register(DividerBlot, true);

const ImageBlot = Quill.import('formats/image');

class PostImageBlot extends ImageBlot {
    static blotName = 'image';

    static tagName = 'IMG';

    static create(value) {
        const src = typeof value === 'string' ? value : value?.src ?? '';
        const node = super.create(src);

        if (typeof value === 'object' && value?.alt) {
            node.setAttribute('alt', value.alt);
        }

        return node;
    }

    static value(node) {
        return {
            src: node.getAttribute('src') || '',
            alt: node.getAttribute('alt') || '',
        };
    }
}

Quill.register(PostImageBlot, true);

export function initPostEditor(root) {
    const textarea = root.querySelector('textarea');
    const shell = root.querySelector('.post-editor__shell');
    const canvas = root.querySelector('.post-editor__canvas');
    const toolbar = root.querySelector('.post-editor__toolbar');
    const toggle = root.closest('form')?.querySelector('[data-post-editor-toggle]')
        ?? document.querySelector('[data-post-editor-toggle]');

    if (!textarea || !shell || !canvas || !toolbar) {
        return;
    }

    const initialHtml = textarea.value.trim();

    textarea.hidden = true;
    shell.hidden = false;

    let quill;
    let preview = false;

    const sync = () => {
        if (!quill) {
            return;
        }

        // Quill's semantic export turns every content space into &nbsp;.
        // Normalise those back to regular spaces so articles wrap naturally
        // and the stored HTML stays readable and search-friendly.
        const html = quill
            .getSemanticHTML()
            .replace(/&nbsp;/gi, ' ')
            .replace(/\u00a0/g, ' ')
            .trim();

        textarea.value = html === '' || html === '<p></p>' ? '' : html;
    };

    const resetHeadingButton = () => {
        root.querySelectorAll('.post-editor__toolbar button.ql-header').forEach((button) => {
            button.classList.remove('ql-active');
            button.setAttribute('aria-pressed', 'false');
        });
    };

    quill = new Quill(canvas, {
        theme: 'snow',
        placeholder: root.dataset.editorPlaceholder || 'Write your content...',
        formats: [
            'header', 'bold', 'italic', 'underline', 'strike',
            'blockquote', 'list', 'link', 'image', 'code-block', 'code', 'divider',
        ],
        modules: {
            toolbar: {
                container: toolbar,
                handlers: {
                    undo() {
                        quill.history.undo();
                    },
                    redo() {
                        quill.history.redo();
                    },
                    divider() {
                        const range = quill.getSelection(true) ?? { index: quill.getLength(), length: 0 };
                        quill.insertEmbed(range.index, 'divider', true, Quill.sources.USER);
                        quill.setSelection(range.index + 1, 0, Quill.sources.SILENT);
                        sync();
                    },
                    image() {
                        const range = quill.getSelection(true) ?? { index: quill.getLength(), length: 0 };
                        const url = window.prompt(
                            'Image URL (use the media library for uploads, e.g. /storage/media/... or /images/...):',
                            '',
                        );

                        if (!url || !url.trim()) {
                            return;
                        }

                        const alt = window.prompt('Describe the image for accessibility (alt text):', '') ?? '';

                        quill.insertEmbed(
                            range.index,
                            'image',
                            { src: url.trim(), alt: alt.trim() },
                            Quill.sources.USER,
                        );
                        quill.setSelection(range.index + 1, 0, Quill.sources.SILENT);
                        sync();
                    },
                },
            },
        },
    });

    if (initialHtml !== '') {
        const delta = quill.clipboard.convert({ html: initialHtml });
        quill.setContents(delta, Quill.sources.SILENT);
    }

    const editor = quill.root;
    editor.setAttribute('aria-label', root.dataset.editorLabel || 'Content');
    editor.setAttribute('spellcheck', 'true');

    quill.on('text-change', () => {
        if (!quill.getSelection()) {
            resetHeadingButton();
        }

        sync();
    });

    // Keep the heading buttons in step with Quill's own active formatting state.
    quill.on('selection-change', (range) => {
        root.querySelectorAll('.post-editor__toolbar button.ql-header').forEach((button) => {
            const level = range ? quill.getFormat(range).header : null;
            const active = String(level) === button.value;

            button.classList.toggle('ql-active', active);
            button.setAttribute('aria-pressed', active ? 'true' : 'false');
        });
    });

    textarea.form?.addEventListener('submit', sync);

    if (toggle) {
        const label = toggle.querySelector('[data-post-editor-toggle-label]');
        const icon = toggle.querySelector('i');

        toggle.hidden = false;

        toggle.addEventListener('click', () => {
            preview = !preview;
            root.classList.toggle('is-preview', preview);
            quill.enable(!preview);

            if (label) {
                label.textContent = preview ? 'Edit' : 'Preview';
            }

            if (icon) {
                icon.className = preview ? 'fa-solid fa-pen' : 'fa-solid fa-eye';
            }

            if (preview) {
                sync();
            } else {
                quill.focus();
            }
        });
    }

    sync();
}
