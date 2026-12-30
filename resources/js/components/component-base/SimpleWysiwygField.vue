<template>
    <div class="component-base-wysiwyg">
        <div v-if="!useFallback">
            <div ref="editorHost"></div>
        </div>
        <textarea
            v-else
            class="form-control form-control-sm"
            :rows="rows"
            :value="value"
            :placeholder="placeholder"
            @input="$emit('input', $event.target.value)"
        ></textarea>
    </div>
</template>

<script>
export default {
    name: 'SimpleWysiwygField',
    emits: ['input'],
    props: {
        value: {
            type: String,
            default: '',
        },
        placeholder: {
            type: String,
            default: '',
        },
        rows: {
            type: Number,
            default: 3,
        },
        unwrapSingleParagraph: {
            type: Boolean,
            default: false,
        },
    },
    data() {
        return {
            editorInstance: null,
            useFallback: false,
            isUpdatingFromEditor: false,
            isDestroyed: false,
        };
    },
    watch: {
        value(newVal) {
            if (!this.editorInstance || this.isUpdatingFromEditor) return;
            const current = this.formatOut(this.editorInstance.getData());
            if ((newVal || '') !== current) {
                this.editorInstance.setData(newVal || '');
            }
        },
    },
    mounted() {
        this.initWhenReady(0);
    },
    beforeUnmount() {
        this.isDestroyed = true;
        if (this.editorInstance) {
            const instance = this.editorInstance;
            this.editorInstance = null;
            instance.destroy().catch(() => {});
        }
    },
    methods: {
        initWhenReady(attempt) {
            if (this.isDestroyed) return;
            if (typeof window.ClassicEditor !== 'undefined') {
                this.mountCkEditor();
                return;
            }
            if (attempt < 20) {
                setTimeout(() => this.initWhenReady(attempt + 1), 150);
            } else {
                this.useFallback = true;
            }
        },
        mountCkEditor() {
            const host = this.$refs.editorHost;
            if (!host || this.isDestroyed) return;

            window.ClassicEditor.create(host, {
                toolbar: [
                    'bold',
                    'italic',
                    'link',
                    '|',
                    'bulletedList',
                    'numberedList',
                    '|',
                    'undo',
                    'redo',
                ],
                placeholder: this.placeholder || '',
            })
                .then((editor) => {
                    if (this.isDestroyed) {
                        editor.destroy().catch(() => {});
                        return;
                    }
                    this.editorInstance = editor;
                    editor.setData(this.value || '');

                    editor.model.document.on('change:data', () => {
                        this.isUpdatingFromEditor = true;
                        const cleaned = this.formatOut(editor.getData());
                        this.$emit('input', cleaned);
                        this.$nextTick(() => {
                            this.isUpdatingFromEditor = false;
                        });
                    });
                })
                .catch(() => {
                    this.useFallback = true;
                });
        },
        formatOut(rawHtml) {
            if (!rawHtml) return '';
            if (!this.unwrapSingleParagraph) return rawHtml;
            const trimmed = rawHtml.trim();
            const singleParagraphMatch = trimmed.match(/^<p>([\s\S]*)<\/p>$/i);
            if (singleParagraphMatch && !/<p[\s>]/i.test(singleParagraphMatch[1])) {
                return singleParagraphMatch[1];
            }
            return trimmed;
        },
    },
};
</script>

<style scoped>
.component-base-wysiwyg :deep(.ck-editor__editable_inline) {
    min-height: 90px;
    max-height: 260px;
    font-size: 0.925rem;
}
</style>
