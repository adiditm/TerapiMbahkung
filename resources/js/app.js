import Alpine from 'alpinejs';
import Quill from 'quill';
import 'quill/dist/quill.snow.css';

function formatHtmlForCode(html) {
    return (html || '')
        .replace(/>\s*</g, '><')
        .replace(/(<\/(?:h2|h3|h4|p|ul|ol|blockquote)>)/gi, '$1\n')
        .replace(/(<(?:ul|ol)>)/gi, '$1\n')
        .replace(/(<li>)/gi, '  $1')
        .replace(/(<\/li>)/gi, '$1\n')
        .trim();
}

Alpine.data('cmsWysiwygEditor', (initialHtml = '') => ({
    mode: 'wysiwyg',
    html: initialHtml || '',
    quill: null,
    syncingFromCode: false,

    init() {
        this.quill = new Quill(this.$refs.quillContainer, {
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

        if (this.html) {
            this.quill.clipboard.dangerouslyPasteHTML(this.html);
            this.html = this.quill.getSemanticHTML();
        }

        this.quill.on('text-change', () => {
            if (!this.syncingFromCode && this.mode === 'wysiwyg') {
                this.html = this.quill.getSemanticHTML();
            }
        });
    },

    switchMode(nextMode) {
        if (nextMode === this.mode) {
            return;
        }

        if (nextMode === 'code') {
            if (this.quill) {
                this.html = formatHtmlForCode(this.quill.getSemanticHTML());
            }
            this.mode = 'code';
            return;
        }

        this.syncingFromCode = true;
        if (this.quill) {
            this.quill.setText('');
            if ((this.html || '').trim() !== '') {
                this.quill.clipboard.dangerouslyPasteHTML(this.html);
            }
        }
        this.syncingFromCode = false;
        this.mode = 'wysiwyg';
    },

    syncBeforeSubmit() {
        if (this.mode === 'wysiwyg' && this.quill) {
            this.html = this.quill.getSemanticHTML();
        }
    },
}));

window.Alpine = Alpine;
Alpine.start();
