@if(config('wysiwyg.enabled', true) && config('wysiwyg.driver', 'quill') === 'quill')
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
    <script>
        window.initGlaciaryQuill = function (editorSelector, hiddenInputSelector, placeholderText, initialHtml) {
            const editorEl = document.querySelector(editorSelector);
            const hiddenInput = document.querySelector(hiddenInputSelector);

            if (!editorEl || !hiddenInput || typeof Quill === 'undefined') {
                return null;
            }

            const quill = new Quill(editorEl, {
                theme: 'snow',
                placeholder: placeholderText || 'Tulis catatan...',
                modules: {
                    toolbar: [
                        ['bold', 'italic', 'underline', 'strike'],
                        [{ list: 'ordered' }, { list: 'bullet' }],
                        ['blockquote', 'link'],
                        ['clean']
                    ]
                }
            });

            function extractValue() {
                const plain = quill.getText().replace(/\u00a0/g, ' ').trim();
                if (!plain) {
                    return '';
                }
                return typeof quill.getSemanticHTML === 'function'
                    ? quill.getSemanticHTML()
                    : quill.root.innerHTML;
            }

            function syncToInput() {
                hiddenInput.value = extractValue();
            }

            function setHtml(html) {
                const value = String(html ?? '').trim();
                if (!value) {
                    quill.setText('');
                } else {
                    quill.clipboard.dangerouslyPasteHTML(value);
                }
                syncToInput();
            }

            if (initialHtml) {
                setHtml(initialHtml);
            }

            quill.on('text-change', syncToInput);

            return {
                quill,
                setHtml,
                syncToInput
            };
        };
    </script>
@endif
