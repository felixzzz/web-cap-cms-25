<template>
    <div class="component-base-image-field border rounded p-3 bg-light">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <label class="form-label fw-bold mb-0">{{ label }}</label>
            <span class="text-muted fs-8">Max 2 MB (JPG, PNG, WEBP, GIF, SVG)</span>
        </div>

        <div v-if="value" class="mb-3">
            <div v-if="!previewFailed && previewUrl" class="d-inline-block position-relative">
                <img
                    :src="previewUrl"
                    :alt="label"
                    class="img-thumbnail"
                    style="max-height: 150px; object-fit: cover;"
                    @error="onPreviewError"
                />
            </div>
            <div v-else class="alert alert-secondary py-2 px-3 mb-2 fs-8">
                <i class="fas fa-image me-1"></i>
                Path: <code>{{ value }}</code>
            </div>
            <div class="mt-2">
                <button
                    type="button"
                    class="btn btn-sm btn-light-danger py-1 px-2"
                    @click="clearImage"
                >
                    <i class="fas fa-trash me-1"></i> Remove
                </button>
            </div>
        </div>

        <div class="row g-2 align-items-center">
            <div class="col-md-7">
                <input
                    type="text"
                    class="form-control form-control-sm"
                    :value="value"
                    placeholder="/images/our-business-v2/... or S3 path"
                    @input="onPathInput($event.target.value)"
                />
            </div>
            <div class="col-md-5">
                <label class="btn btn-sm btn-light-primary w-100 mb-0">
                    <span v-if="uploading">
                        <span class="spinner-border spinner-border-sm me-1"></span> Uploading...
                    </span>
                    <span v-else>
                        <i class="fas fa-upload me-1"></i> Upload Image
                    </span>
                    <input
                        ref="fileInput"
                        type="file"
                        class="d-none"
                        accept="image/jpeg,image/png,image/gif,image/webp,image/svg+xml"
                        :disabled="uploading"
                        @change="onFileSelected"
                    />
                </label>
            </div>
        </div>

        <div v-if="errorMessage" class="text-danger fs-8 mt-2">
            {{ errorMessage }}
        </div>
    </div>
</template>

<script>
const MAX_FILE_SIZE_BYTES = 2 * 1024 * 1024;
const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];

export default {
    name: 'BlockImageField',
    emits: ['input'],
    props: {
        label: {
            type: String,
            default: 'Image',
        },
        value: {
            type: String,
            default: '',
        },
        uploadUrl: {
            type: String,
            default: '/antiadmin/page/image',
        },
        storageUrl: {
            type: String,
            default: '',
        },
        frontendUrl: {
            type: String,
            default: '',
        },
    },
    data() {
        return {
            uploading: false,
            errorMessage: '',
            previewFailed: false,
            lastUploadedPath: '',
            lastUploadedFullPath: '',
        };
    },
    computed: {
        previewUrl() {
            const val = (this.value || '').trim();
            if (!val) return '';
            if (this.lastUploadedFullPath && val === this.lastUploadedPath) {
                return this.lastUploadedFullPath;
            }
            if (/^https?:\/\//i.test(val)) {
                return val;
            }
            if (val.startsWith('/images/') || val.startsWith('/img/')) {
                return this.frontendUrl ? `${this.frontendUrl.replace(/\/+$/, '')}${val}` : val;
            }
            if (val.startsWith('/')) {
                return val;
            }
            const base = (this.storageUrl || '').replace(/\/+$/, '');
            return base ? `${base}/${val.replace(/^\/+/, '')}` : `/${val.replace(/^\/+/, '')}`;
        },
    },
    watch: {
        value() {
            this.previewFailed = false;
        },
    },
    methods: {
        onPathInput(newVal) {
            this.errorMessage = '';
            this.lastUploadedFullPath = '';
            this.lastUploadedPath = '';
            this.$emit('input', newVal);
        },
        onPreviewError() {
            this.previewFailed = true;
        },
        clearImage() {
            this.errorMessage = '';
            this.lastUploadedFullPath = '';
            this.lastUploadedPath = '';
            this.$emit('input', '');
            if (this.$refs.fileInput) {
                this.$refs.fileInput.value = '';
            }
        },
        validateFile(file) {
            const ext = (file.name.split('.').pop() || '').toLowerCase();
            if (!ALLOWED_EXTENSIONS.includes(ext)) {
                this.errorMessage = `Unsupported file type. Allowed: ${ALLOWED_EXTENSIONS.join(', ').toUpperCase()}.`;
                return false;
            }
            if (file.size > MAX_FILE_SIZE_BYTES) {
                this.errorMessage = 'File size exceeds 2 MB limit.';
                return false;
            }
            return true;
        },
        onFileSelected(event) {
            const file = event.target.files && event.target.files[0];
            if (!file) return;

            this.errorMessage = '';
            if (!this.validateFile(file)) {
                event.target.value = '';
                return;
            }

            const formData = new FormData();
            formData.append('image', file);

            this.uploading = true;
            window.axios
                .post(this.uploadUrl, formData)
                .then((response) => {
                    const res = response.data || {};
                    if (res.path) {
                        this.lastUploadedPath = res.path;
                        this.lastUploadedFullPath = res.full_path || '';
                        this.previewFailed = false;
                        this.$emit('input', res.path);
                    } else {
                        this.errorMessage = 'Upload succeeded but no file path was returned.';
                    }
                })
                .catch((err) => {
                    const msg =
                        (err.response && err.response.data && err.response.data.message) ||
                        'Image upload failed. Please try again.';
                    this.errorMessage = msg;
                })
                .finally(() => {
                    this.uploading = false;
                    if (this.$refs.fileInput) {
                        this.$refs.fileInput.value = '';
                    }
                });
        },
    },
};
</script>
