@props([
    'name',
    'id' => null,
    'label' => 'Content',
    'value' => '',
    'placeholder' => 'Write your content...',
    'help' => 'Visual editor — no Markdown needed',
    'rows' => 22,
    'editorLabel' => 'Content',
])

@php
    $fieldId = $id ?: $name;
    $editorHtml = \App\Services\PostContent::toEditorHtml($value);
@endphp

<div {{ $attributes }}>
    <div class="flex flex-wrap items-center justify-between gap-2">
        <label class="a-label" for="{{ $fieldId }}">{{ $label }}</label>
        <div class="flex items-center gap-2">
            <span class="text-[10px] text-muted">{{ $help }}</span>
            <button type="button" class="a-btn a-btn-ghost a-btn-sm" data-post-editor-toggle hidden>
                <i class="fa-solid fa-eye" aria-hidden="true"></i>
                <span data-post-editor-toggle-label>Preview</span>
            </button>
        </div>
    </div>
    <div
        class="post-editor mt-1"
        data-post-editor
        data-editor-placeholder="{{ $placeholder }}"
        data-editor-label="{{ $editorLabel }}"
    >
        <textarea id="{{ $fieldId }}" name="{{ $name }}" rows="{{ $rows }}" class="a-input post-editor__fallback font-mono text-[12.5px] leading-6" placeholder="{{ $placeholder }}">{{ $editorHtml }}</textarea>
        <div class="post-editor__shell" hidden>
            <div id="post-editor-toolbar" class="post-editor__toolbar" role="toolbar" aria-label="Text formatting">
                <span class="ql-formats">
                    <button type="button" class="ql-undo" title="Undo" aria-label="Undo"><i class="fa-solid fa-rotate-left" aria-hidden="true"></i></button>
                    <button type="button" class="ql-redo" title="Redo" aria-label="Redo"><i class="fa-solid fa-rotate-right" aria-hidden="true"></i></button>
                </span>
                <span class="ql-formats">
                    <button type="button" class="ql-header" value="2" title="Heading 2" aria-label="Heading 2">H2</button>
                    <button type="button" class="ql-header" value="3" title="Heading 3" aria-label="Heading 3">H3</button>
                    <button type="button" class="ql-header" value="4" title="Heading 4" aria-label="Heading 4">H4</button>
                </span>
                <span class="ql-formats">
                    <button type="button" class="ql-bold" title="Bold" aria-label="Bold"></button>
                    <button type="button" class="ql-italic" title="Italic" aria-label="Italic"></button>
                    <button type="button" class="ql-underline" title="Underline" aria-label="Underline"></button>
                    <button type="button" class="ql-strike" title="Strikethrough" aria-label="Strikethrough"></button>
                </span>
                <span class="ql-formats">
                    <button type="button" class="ql-blockquote" title="Blockquote" aria-label="Blockquote"></button>
                    <button type="button" class="ql-code-block" title="Code block" aria-label="Code block"></button>
                    <button type="button" class="ql-list" value="ordered" title="Numbered list" aria-label="Numbered list"></button>
                    <button type="button" class="ql-list" value="bullet" title="Bulleted list" aria-label="Bulleted list"></button>
                </span>
                <span class="ql-formats">
                    <button type="button" class="ql-link" title="Link" aria-label="Insert or edit link"></button>
                    <button type="button" class="ql-image" title="Image" aria-label="Insert image"></button>
                    <button type="button" class="ql-divider" title="Horizontal divider" aria-label="Insert horizontal divider"><i class="fa-solid fa-minus" aria-hidden="true"></i></button>
                    <button type="button" class="ql-clean" title="Clear formatting" aria-label="Clear formatting"></button>
                </span>
            </div>
            <div id="post-editor-canvas" class="post-editor__canvas"></div>
        </div>
    </div>
</div>
