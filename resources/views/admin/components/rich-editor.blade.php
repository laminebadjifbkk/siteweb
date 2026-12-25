@php
    $id = $id ?? 'rich-editor';
    $name = $name ?? 'content';
    $value = $value ?? '';
    $label = $label ?? 'Contenu';
    $placeholder = $placeholder ?? 'Commencez votre rédaction...';
    $required = $required ?? false;
    $stats = $stats ?? false;

    $inputId = $inputId ?? ($name === 'body' ? 'body' : $id . '_input');
    $wordCountId = $wordCountId ?? 'wc';
    $readingTimeId = $readingTimeId ?? 'rt';
@endphp


<div class="rich-editor" data-rich-editor>
    @if($label)
        <label class="rich-editor-label" for="{{ $id }}">{{ $label }}</label>
    @endif

    <div class="rich-editor-toolbar" role="toolbar" aria-label="Outils de mise en forme">

        <div class="rich-editor-group">
            <button type="button" data-command="bold" title="Gras" aria-label="Gras"><b>G</b></button>
            <button type="button" data-command="italic" title="Italique" aria-label="Italique"><i>I</i></button>
            <button type="button" data-command="underline" title="Souligné" aria-label="Souligné"><u>S</u></button>
            <button type="button" data-command="strikeThrough" title="Barré" aria-label="Barré"><s>abc</s></button>
        </div>

        <span class="rich-editor-separator"></span>

        <div class="rich-editor-group">
            <button type="button" data-command="justifyLeft" title="Aligner à gauche"
                aria-label="Aligner à gauche">☰</button>
            <button type="button" data-command="justifyCenter" title="Centrer" aria-label="Centrer">≡</button>
            <button type="button" data-command="justifyRight" title="Aligner à droite"
                aria-label="Aligner à droite">☷</button>
            <button type="button" data-command="justifyFull" title="Justifier" aria-label="Justifier">▤</button>
        </div>

        <span class="rich-editor-separator"></span>

        <div class="rich-editor-group">
            <button type="button" data-block="h2" title="Titre 2">H2</button>
            <button type="button" data-block="h3" title="Titre 3">H3</button>
            <button type="button" data-block="p" title="Paragraphe">¶</button>
        </div>

        <span class="rich-editor-separator"></span>

        <div class="rich-editor-group">
            <button type="button" data-command="insertUnorderedList" title="Liste à puces">• Liste</button>
            <button type="button" data-command="insertOrderedList" title="Liste numérotée">1. Liste</button>
            <button type="button" data-block="blockquote" title="Citation">❝</button>
        </div>

        <span class="rich-editor-separator"></span>

        <div class="rich-editor-group">
            <button type="button" data-link title="Insérer un lien">Lien</button>
            <button type="button" data-command="removeFormat" title="Effacer la mise en forme">Effacer</button>
            <button type="button" data-command="undo" title="Annuler">↶</button>
            <button type="button" data-command="redo" title="Rétablir">↷</button>
        </div>
    </div>

    <div class="rich-editor-surface" id="{{ $id }}" contenteditable="true" role="textbox" aria-multiline="true"
        aria-label="{{ $label }}" data-placeholder="{{ $placeholder }}"
        data-required="{{ $required ? 'true' : 'false' }}"></div>

    <textarea name="{{ $name }}" id="{{ $inputId }}" hidden>{{ $value }}</textarea>

    @if($stats)
        <div class="rich-editor-stats">
            <span id="{{ $wordCountId }}" data-word-count>0 mot</span>
            <span id="{{ $readingTimeId }}" data-reading-time>Lecture : 0 min</span>
        </div>
    @endif
</div>

@once
    @push('styles')
        <style>
            .rich-editor {
                width: 100%;
                min-width: 0;
            }

            .rich-editor textarea[hidden] {
                display: none !important;
            }

            .rich-editor-label {
                display: block;
                margin-bottom: 9px;
                font-weight: 600;
            }

            .rich-editor-toolbar {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                gap: 5px;
                padding: 7px;
                border: 1px solid var(--line);
                border-radius: 8px 8px 0 0;
                background: var(--bg);
            }

            .rich-editor-group {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                gap: 3px;
            }

            .rich-editor-toolbar button {
                min-width: 34px;
                min-height: 32px;
                padding: 5px 8px;
                border: 0;
                border-radius: 5px;
                background: transparent;
                color: inherit;
                cursor: pointer;
                font: inherit;
                font-size: 13px;
            }

            .rich-editor-toolbar button:hover,
            .rich-editor-toolbar button:focus-visible {
                background: var(--line);
                outline: none;
            }

            .rich-editor-separator {
                width: 1px;
                height: 24px;
                margin: 0 3px;
                background: var(--line);
            }

            .rich-editor-surface {
                min-height: 320px;
                padding: 16px;
                border: 1px solid var(--line);
                border-radius: 0 0 8px 8px;
                background: var(--surface);
                color: inherit;
                line-height: 1.7;
                outline: none;
                overflow-wrap: anywhere;
            }

            .rich-editor-surface:focus {
                border-color: var(--accent);
            }

            .rich-editor-surface:empty::before {
                content: attr(data-placeholder);
                color: var(--muted);
                pointer-events: none;
            }

            .rich-editor-surface h2 {
                margin: 24px 0 12px;
                font-size: 1.65rem;
            }

            .rich-editor-surface h3 {
                margin: 20px 0 10px;
                font-size: 1.3rem;
            }

            .rich-editor-surface p {
                margin: 0 0 14px;
            }

            .rich-editor-surface blockquote {
                margin: 18px 0;
                padding: 12px 18px;
                border-left: 4px solid var(--accent);
                background: var(--bg);
            }

            .rich-editor-surface ul,
            .rich-editor-surface ol {
                padding-left: 28px;
                margin: 12px 0;
            }

            .rich-editor-surface a {
                color: var(--accent);
                text-decoration: underline;
            }

            .rich-editor-stats {
                display: flex;
                justify-content: space-between;
                gap: 10px;
                margin-top: 7px;
                color: var(--muted);
                font-size: 12px;
            }

            @media (max-width: 600px) {
                .rich-editor-toolbar {
                    gap: 3px;
                }

                .rich-editor-separator {
                    display: none;
                }

                .rich-editor-surface {
                    min-height: 260px;
                }
            }
        </style>
    @endpush


    @push('scripts')
        <script>
            (() => {
                function initRichEditors() {
                    document.querySelectorAll('[data-rich-editor]').forEach(wrapper => {
                        if (wrapper.dataset.initialized === 'true') return;

                        const editor = wrapper.querySelector('.rich-editor-surface');
                        const hidden = wrapper.querySelector('textarea');
                        const wordCount = wrapper.querySelector('[data-word-count]');
                        const readingTime = wrapper.querySelector('[data-reading-time]');

                        if (!editor || !hidden) return;

                        wrapper.dataset.initialized = 'true';

                        // Le contenu initial est échappé par Blade dans le textarea.
                        editor.innerHTML = hidden.value;

                        function sync() {
                            hidden.value = editor.innerHTML;

                            const content = editor.innerText.trim();
                            const count = content ? content.split(/\s+/).length : 0;

                            if (wordCount) {
                                wordCount.textContent = count + (count > 1 ? ' mots' : ' mot');
                            }

                            if (readingTime) {
                                readingTime.textContent =
                                    'Lecture : ' + Math.max(count ? 1 : 0, Math.round(count / 220)) + ' min';
                            }
                        }

                        wrapper.querySelectorAll('[data-command]').forEach(button => {
                            button.addEventListener('mousedown', event => event.preventDefault());

                            button.addEventListener('click', () => {
                                editor.focus();
                                document.execCommand(button.dataset.command, false, null);
                                sync();
                            });
                        });

                        wrapper.querySelectorAll('[data-block]').forEach(button => {
                            button.addEventListener('mousedown', event => event.preventDefault());

                            button.addEventListener('click', () => {
                                editor.focus();
                                document.execCommand('formatBlock', false, button.dataset.block);
                                sync();
                            });
                        });

                        const linkButton = wrapper.querySelector('[data-link]');

                        if (linkButton) {
                            linkButton.addEventListener('mousedown', event => event.preventDefault());

                            linkButton.addEventListener('click', () => {
                                const url = prompt('Adresse du lien (https://…)');

                                if (!url) return;

                                const cleanUrl = url.trim();

                                if (!/^(https?:\/\/|mailto:)[^\s]+$/i.test(cleanUrl)) {
                                    alert('Veuillez saisir une adresse HTTP, HTTPS ou mailto valide.');
                                    return;
                                }

                                editor.focus();
                                document.execCommand('createLink', false, cleanUrl);
                                sync();
                            });
                        }

                        editor.addEventListener('paste', event => {
                            event.preventDefault();

                            const pastedText = event.clipboardData?.getData('text/plain') || '';
                            document.execCommand('insertText', false, pastedText);

                            sync();
                        });

                        editor.addEventListener('input', sync);

                        const form = wrapper.closest('form');

                        if (form && form.dataset.richEditorSync !== 'true') {
                            form.addEventListener('submit', () => {
                                form.querySelectorAll('[data-rich-editor]').forEach(item => {
                                    const surface = item.querySelector('.rich-editor-surface');
                                    const field = item.querySelector('textarea');

                                    if (surface && field) {
                                        field.value = surface.innerHTML;
                                    }
                                });
                            });

                            form.dataset.richEditorSync = 'true';
                        }

                        sync();
                    });
                }

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', initRichEditors);
                } else {
                    initRichEditors();
                }
            })();
        </script>
    @endpush
@endonce
