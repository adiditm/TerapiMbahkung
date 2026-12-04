import Alpine from 'alpinejs';
import Quill from 'quill';
import 'quill/dist/quill.snow.css';

function cleanQuillHtml(html) {
    return (html || '')
        .replace(/&nbsp;/gi, ' ')
        .replace(/\u00A0/g, ' ');
}

function formatHtmlForCode(html) {
    return cleanQuillHtml(html)
        .replace(/>\s*</g, '><')
        .replace(/(<\/(?:h2|h3|h4|p|ul|ol|blockquote)>)/gi, '$1\n')
        .replace(/(<(?:ul|ol)>)/gi, '$1\n')
        .replace(/(<li>)/gi, '  $1')
        .replace(/(<\/li>)/gi, '$1\n')
        .trim();
}

Alpine.data('cmsWysiwygEditor', () => {
    // Keep Quill instance and lock flag outside Alpine's reactive Proxy
    let quill = null;
    let syncingFromCode = false;

    const loadHtmlIntoQuill = (rawHtml) => {
        if (!quill) {
            return;
        }
        syncingFromCode = true;
        try {
            const clean = (rawHtml || '').trim();
            if (clean === '') {
                quill.setText('', 'silent');
            } else if (typeof quill.clipboard.convert === 'function') {
                const delta = quill.clipboard.convert({ html: clean });
                quill.setContents(delta, 'silent');
            } else {
                quill.setText('', 'silent');
                quill.clipboard.dangerouslyPasteHTML(clean, 'silent');
            }
        } catch (_err) {
            quill.setText('', 'silent');
            quill.clipboard.dangerouslyPasteHTML(rawHtml || '', 'silent');
        } finally {
            syncingFromCode = false;
        }
    };

    return {
        mode: 'wysiwyg',
        html: '',

        init() {
            const initialEl = this.$refs.initialContent;
            this.html = initialEl ? initialEl.value : '';

            this.$nextTick(() => {
                if (!this.$refs.quillContainer) {
                    return;
                }

                quill = new Quill(this.$refs.quillContainer, {
                    theme: 'snow',
                    placeholder: 'Tulis konten halaman di sini...',
                    modules: {
                        toolbar: [
                            [{ header: [2, 3, false] }],
                            ['bold', 'italic', 'underline'],
                            [{ list: 'ordered' }, { list: 'bullet' }],
                            ['blockquote', 'link'],
                            ['clean'],
                        ],
                    },
                });

                loadHtmlIntoQuill(this.html);
                this.html = cleanQuillHtml(quill.getSemanticHTML());

                quill.on('text-change', () => {
                    if (!syncingFromCode && this.mode === 'wysiwyg') {
                        this.html = cleanQuillHtml(quill.getSemanticHTML());
                    }
                });
            });
        },

        switchMode(nextMode) {
            if (nextMode === this.mode) {
                return;
            }

            if (nextMode === 'code') {
                if (quill) {
                    this.html = formatHtmlForCode(quill.getSemanticHTML());
                }
                this.mode = 'code';
                return;
            }

            this.mode = 'wysiwyg';
            this.$nextTick(() => {
                loadHtmlIntoQuill(this.html);
            });
        },

        syncBeforeSubmit() {
            if (this.mode === 'wysiwyg' && quill) {
                this.html = cleanQuillHtml(quill.getSemanticHTML());
            }
        },
    };
});

window.Alpine = Alpine;
Alpine.start();
