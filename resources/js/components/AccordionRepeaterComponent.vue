<template>
    <div class="card card-custom card-bordered repeater mt-6">
        <div class="card-header">
            <div class="h5">
                {{ field.label }}
            </div>

            <input type="hidden" v-bind:name="component" :value="JSON.stringify(lists)" />
            <div class="card-toolbar">
                <button type="button" class="btn btn-sm btn-icon btn-primary" @click="openModal">
                    <i class="fa fa-plus"></i>
                </button>
            </div>
        </div>

        <div class="card-body">
            <draggable v-model="lists" @end="onDragEnd" :item-key="getItemKey" handle=".drag-handle" class="accordion"
                id="accordionRepeater">
                <template #item="{ element: list, index: no }">
                <div class="accordion-item">
                    <h2 class="accordion-header" :id="'heading' + no">
                        <button class="accordion-button collapsed d-flex align-items-center" type="button"
                            data-bs-toggle="collapse" :data-bs-target="'#collapse' + no" aria-expanded="false"
                            :aria-controls="'collapse' + no">
                            <span class="drag-handle me-3 stop-propagation" style="cursor: move" @click.stop>
                                <i class="fas fa-bars"></i>
                            </span>
                            <span class="flex-grow-1">
                                {{ list.title || "Item " + (no + 1) }}
                            </span>
                            <span class="ms-auto me-3 stop-propagation" @click.stop>
                                <a href="javascript:;" class="btn btn-sm btn-icon btn-light-primary me-2"
                                    @click="editList(list, no)">
                                    <i class="fa fa-edit"></i>
                                </a>
                                <a href="javascript:;" class="btn btn-sm btn-icon btn-light-danger"
                                    @click="removeList(list, no)">
                                    <i class="fa fa-trash"></i>
                                </a>
                            </span>
                        </button>
                    </h2>
                    <div :id="'collapse' + no" class="accordion-collapse collapse" :aria-labelledby="'heading' + no"
                        data-bs-parent="#accordionRepeater">
                        <div class="accordion-body">
                            <template v-for="(group, gIndex) in fieldGroups" :key="'acc-group-' + gIndex">
                                <div class="mb-6">
                                    <h6 class="mb-3 text-primary border-bottom pb-2" v-if="group.title && fieldGroups.length > 1">
                                        {{ group.title }}
                                        <i class="fas fa-info-circle ms-2 text-muted fs-7" style="cursor: help" v-if="group.title === 'Mobile Media'" data-bs-toggle="tooltip" title="Jika ingin mengupload media dan setting yang berbeda di resolusi tablet dan handphone dengan versi media desktop. Jika tidak ingin mengubahnya, biarkan kolom kosong"></i>
                                    </h6>
                                    <div class="row align-items-center">
                                        <div class="col-md-3 mb-4" v-for="col in group.fields" :key="col.name">
                                            <label class="fw-bold text-muted d-block mb-1">
                                                {{ col.label }}
                                                <i class="fas fa-info-circle ms-1 text-muted fs-7" style="cursor: help" v-if="position === 'pages' && (col.name === 'aspect_ratio' || col.name === 'aspect_ratio_mobile')" data-bs-toggle="tooltip" title="apabila banner di aktifkan pada posisi navbar, maka aspect ratio tidak bekerja. hal ini dikarenakan banner pada navbar menggunakan ukuran yang fixed(tetap)"></i>
                                                <span v-if="col.required" class="text-danger">*</span>
                                                <span v-if="group.isMobile" class="text-muted fw-normal fs-7 ms-1">(Optional)</span>
                                            </label>
                                    <div v-if="col.type === 'image' || col.type === 'video'">
                                        <template v-if="list[col.name]">
                                            <template v-if="isNaN(list[col.name])">
                                                <img v-if="col.type === 'image'" :src="url + '/' + list[col.name]"
                                                    style="height: 50px" class="rounded" />
                                                <video v-else :src="url + '/' + list[col.name]" style="height: 50px"
                                                    class="rounded"></video>
                                            </template>
                                            <span v-else class="badge badge-light-success">New Upload</span>
                                        </template>
                                        <span v-else class="text-gray-400">No Media</span>
                                    </div>
                                    <div v-else-if="
                                        col.type === 'editor' ||
                                        col.type === 'editor_simple' ||
                                        col.type === 'code'
                                    ">
                                        <div v-if="col.type === 'code'" class="bg-dark text-white p-3 rounded"
                                            style="font-family: monospace; white-space: pre-wrap;">{{ list[col.name] ||
                                                '-' }}</div>
                                        <span v-else v-html="list[col.name]
                                            ? list[col.name]
                                            : '-'
                                            "></span>
                                    </div>
                                    <div v-else>
                                        <span class="text-dark fw-bolder text-hover-primary mb-1 fs-6">
                                            {{
                                                list[col.name]
                                                    ? list[col.name]
                                                    : "-"
                                            }}
                                        </span>
                                    </div>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
                </template>
            </draggable>
        </div>

        <div class="modal fade" tabindex="-1" :class="{ show: showModal }" :style="showModal ? 'display: block' : ''">
            <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            {{ modeEdit ? "Edit" : "Add" }} {{ field.label }}
                        </h5>
                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" @click="showModal = false">
                            <span class="svg-icon svg-icon-2x">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none">
                                    <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1"
                                        transform="rotate(-45 6 17.3137)" fill="black" />
                                    <rect x="7.41422" y="6" width="16" height="2" rx="1"
                                        transform="rotate(45 7.41422 6)" fill="black" />
                                </svg>
                            </span>
                        </div>
                    </div>

                    <div class="modal-body">
                        <template v-for="(group, gIndex) in fieldGroups" :key="'group-' + gIndex">
                            <div class="mb-8">
                                <h4 class="mb-4 text-primary border-bottom pb-2" v-if="group.title && fieldGroups.length > 1">
                                    {{ group.title }}
                                    <i class="fas fa-info-circle ms-2 text-muted fs-6" style="cursor: help" v-if="group.title === 'Mobile Media'" data-bs-toggle="tooltip" title="Jika ingin mengupload media dan setting yang berbeda di resolusi tablet dan handphone dengan versi media desktop. Jika tidak ingin mengubahnya, biarkan kolom kosong"></i>
                                </h4>
                                <div class="form-group row mb-5" v-for="col in group.fields" v-bind:key="col.name">
                                    <label class="col-md-3 col-form-label">
                                        {{ col.label }}
                                        <i class="fas fa-info-circle ms-1 text-muted fs-7" style="cursor: help" v-if="position === 'pages' && (col.name === 'aspect_ratio' || col.name === 'aspect_ratio_mobile')" data-bs-toggle="tooltip" title="apabila banner di aktifkan pada posisi navbar, maka aspect ratio tidak bekerja. hal ini dikarenakan banner pada navbar menggunakan ukuran yang fixed(tetap)"></i>
                                        <span v-if="col.required" class="text-danger">*</span>
                                        <span v-if="group.isMobile" class="text-muted fw-normal fs-7 ms-1">(Optional)</span>
                                    </label>
                            <div class="col-md-9">
                                <template v-if="col.type == 'text'">
                                    <input type="text" class="form-control" v-model="formModal[col.name]" />
                                </template>
                                <template v-if="col.type == 'number'">
                                    <input type="number" class="form-control" v-model="formModal[col.name]" />
                                </template>
                                <template v-if="col.type == 'date'">
                                    <input type="date" class="form-control" v-model="formModal[col.name]" />
                                </template>
                                <template v-if="col.type == 'textarea'">
                                    <textarea class="form-control" rows="3" v-model="formModal[col.name]"></textarea>
                                </template>
                                <template v-if="col.type == 'select'">
                                    <select class="form-select" v-model="formModal[col.name]">
                                        <option value="">
                                            Select {{ col.label }}
                                        </option>
                                        <option v-for="option in col.options" v-bind:key="option.value"
                                            :value="option.value">
                                            {{ option.label }}
                                        </option>
                                    </select>
                                </template>
                                <template v-if="col.type == 'image'">
                                    <div class="mb-3" v-if="formModal[col.name] && isNaN(formModal[col.name])">
                                        <label class="form-label d-block">Current Image:</label>
                                        <div class="position-relative d-inline-block">
                                            <img :src="url + '/' + formModal[col.name]" alt="image"
                                                style="max-height: 100px; max-width: 100%;" class="rounded border" />
                                            <button type="button"
                                                class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow position-absolute top-0 end-0 translate-middle-y translate-middle-x"
                                                @click="removeImage(null, col.name)">
                                                <i class="bi bi-x fs-2"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <input type="file"
                                        :id="(aliascomponent || component) + '_' + col.name + '_filepond'"
                                        class="filepond" :name="col.name" />
                                </template>
                                <template v-if="col.type == 'video'">
                                    <div class="mb-3" v-if="formModal[col.name] && isNaN(formModal[col.name])">
                                        <label class="form-label d-block">Current Video:</label>
                                        <div class="position-relative d-inline-block">
                                            <video :src="url + '/' + formModal[col.name]" controls
                                                style="max-height: 150px; max-width: 100%;"
                                                class="rounded border"></video>
                                            <button type="button"
                                                class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow position-absolute top-0 end-0 translate-middle-y translate-middle-x"
                                                @click="removeImage(null, col.name)">
                                                <i class="bi bi-x fs-2"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <input type="file"
                                        :id="(aliascomponent || component) + '_' + col.name + '_filepond' + '_video'"
                                        class="filepond" :name="col.name" />
                                </template>
                                <template v-if="col.type == 'editor'">
                                    <div :id="aliascomponent + '_' + col.name"></div>
                                </template>
                                <template v-if="col.type == 'editor_simple'">
                                    <div :id="aliascomponent + '_' + col.name"></div>
                                </template>
                                <template v-if="col.type == 'code'">
                                    <div class="code-editor-container">
                                        <div class="line-numbers" :id="'line-numbers-' + col.name">
                                            <span v-for="n in (lineNumbers[col.name] || 1)" :key="n">{{ n }}</span>
                                        </div>
                                        <textarea class="form-control code-textarea" v-model="formModal[col.name]"
                                            @input="updateLineNumbers(col.name)" @scroll="syncScroll($event, col.name)"
                                            rows="10" placeholder="Enter HTML code here..."></textarea>
                                    </div>
                                </template>
                            </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" @click="showModal = false">
                            Cancel
                        </button>
                        <button type="button" class="btn btn-primary" @click="modeEdit ? updateList() : submitList()">
                            Save
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-backdrop fade show" v-if="showModal"></div>
    </div>
</template>

<script>
import { toRaw } from "vue";
import draggable from "vuedraggable";

export default {
    components: {
        draggable,
    },
    props: [
        "url",
        "field",
        "value",
        "component",
        "aliascomponent",
        "editor_fields",
        "editor_simple_fields",
        "locale",
        "position",
    ],
    computed: {
        fieldGroups() {
            if (!this.field || !this.field.list) return [];
            
            const desktopNames = ['aspect_ratio', 'image', 'video'];
            const mobileNames = ['aspect_ratio_mobile', 'image_mobile', 'video_mobile'];
            
            const desktopFields = this.field.list.filter(c => desktopNames.includes(c.name));
            const mobileFields = this.field.list.filter(c => mobileNames.includes(c.name));
            const otherFields = this.field.list.filter(c => !desktopNames.includes(c.name) && !mobileNames.includes(c.name));
            
            let groups = [];
            if (otherFields.length) groups.push({ title: 'General Information', isMobile: false, fields: otherFields });
            if (desktopFields.length) groups.push({ title: 'Desktop Media', isMobile: false, fields: desktopFields });
            if (mobileFields.length) groups.push({ title: 'Mobile Media', isMobile: true, fields: mobileFields });
            
            return groups;
        },
        resolvedEditorFields() {
            if (this.editor_fields) return this.editor_fields;
            if (!this.field || !this.field.list) return [];
            return this.field.list
                .filter((col) => col.type === "editor")
                .map((col) => col.name);
        },
        resolvedEditorSimpleFields() {
            if (this.editor_simple_fields) return this.editor_simple_fields;
            if (!this.field || !this.field.list) return [];
            return this.field.list
                .filter((col) => col.type === "editor_simple")
                .map((col) => col.name);
        },
    },
    created() {
        this.itemKeyCounter = 1;
        this.itemKeyWeakMap = new WeakMap();
    },
    data() {
        return {
            feUrl: "",
            showModal: false,
            formModal: {},
            lists: [],
            modeEdit: false,
            formIndex: "",
            allowableTypes: [
                "jpg",
                "jpeg",
                "png",
                "gif",
                "webp",
                "mp4",
                "avi",
                "mov",
                "wmv",
                "flv",
            ],
            maximumSize: 26214400,
            allowableImageTypes: ["jpg", "jpeg", "webp", "png"],
            allowableDocsTypes: ["docs", "pdf"],
            maxImageSize: 500 * 1024,
            maxVideoSize: 35 * 1024 * 1024,
            selectedImage: null,
            size: null,
            imageSrc: "",
            whatsapp: [],
            colorPalette: [],
            allCkEditors: {},
            products: [],
            subsidiary_list: [],
            allFilePonds: {},
            lineNumbers: {},
        };
    },
    mounted() {
        this.fetchProducts();
        this.generateFormModal();
        if (this.value) {
            this.lists = JSON.parse(this.value);
        }
    },

    methods: {
        getItemKey(item) {
            if (!item || typeof item !== "object") return String(item);
            const raw = toRaw(item);
            if (!this.itemKeyWeakMap.has(raw)) {
                this.itemKeyWeakMap.set(raw, `acc_${this.itemKeyCounter++}`);
            }
            return this.itemKeyWeakMap.get(raw);
        },
        onDragEnd(event) {
            console.log("Drag ended", event);
            console.log(this.lists);
        },
        fetchProducts() {
            axios
                .get("/api/products/json")
                .then((response) => {
                    this.products = response.data.map((product) => ({
                        value: product.slug,
                        label: product.title,
                    }));
                })
                .catch((error) => {
                    console.error("Error fetching products:", error);
                });
        },
        getEditorFields(list) {
            let editor_fields = [];
            list.forEach((col) => {
                if (col.type === "editor") {
                    editor_fields.push(col.name);
                }
            });
            return editor_fields;
        },
        getEditorSimpleFields(list) {
            if (!list) return [];
            let editor_simple_fields = [];
            list.forEach((col) => {
                if (col.type === "editor_simple") {
                    editor_simple_fields.push(col.name);
                }
            });
            return editor_simple_fields;
        },
        openModal() {
            this.showModal = true;
            this.resetFrom();
            this.generateFormModal();
            this.generateFormModal();
            this.generateEditor();
            this.generateFilePond();
        },
        resetFrom() {
            this.modeEdit = false;
            this.formIndex = "";
            this.selectedImage = "";
            this.imageSrc = "";
        },
        generateFormModal() {
            this.formModal = {};
            if (this.field && this.field.list) {
                this.field.list.forEach((item) => {
                    this.formModal[item.name] = "";
                });
            }
            this.subsidiary_list = [];
        },
        generateEditor() {
            this.$nextTick(() => {
                if (this.resolvedEditorFields.length) {
                    this.resolvedEditorFields.forEach((editor_field) => {
                        if (
                            !document.querySelector(
                                "#" + this.aliascomponent + "_" + editor_field
                            )
                        )
                            return;
                        ClassicEditor.create(
                            document.querySelector(
                                "#" + this.aliascomponent + "_" + editor_field
                            ),
                            {
                                ckfinder: {
                                    uploadUrl: "/antiadmin/image-upload",
                                },
                                mediaEmbed: {
                                    previewsInData: true,
                                },
                                toolbar: [
                                    "heading",
                                    "|",
                                    "bold",
                                    "italic",
                                    "link",
                                    "|",
                                    "bulletedList",
                                    "numberedList",
                                    "|",
                                    "imageUpload",
                                    "blockQuote",
                                    "insertTable",
                                    "mediaEmbed",
                                    "|",
                                    "undo",
                                    "redo",
                                ],
                                heading: {
                                    options: [
                                        {
                                            model: "paragraph",
                                            title: "Paragraph",
                                            class: "ck-heading_paragraph",
                                        },
                                        {
                                            model: "heading1",
                                            view: "h1",
                                            title: "Heading 1",
                                            class: "ck-heading_heading1",
                                        },
                                        {
                                            model: "heading2",
                                            view: "h2",
                                            title: "Heading 2",
                                            class: "ck-heading_heading2",
                                        },
                                        {
                                            model: "heading3",
                                            view: "h3",
                                            title: "Heading 3",
                                            class: "ck-heading_heading3",
                                        },
                                        {
                                            model: "heading4",
                                            view: "h4",
                                            title: "Heading 4",
                                            class: "ck-heading_heading4",
                                        },
                                        {
                                            model: "heading5",
                                            view: "h5",
                                            title: "Heading 5",
                                            class: "ck-heading_heading5",
                                        },
                                        {
                                            model: "heading6",
                                            view: "h6",
                                            title: "Heading 6",
                                            class: "ck-heading_heading6",
                                        },
                                    ],
                                },
                            }
                        )
                            .then((editor) => {
                                this.allCkEditors[editor_field] = editor;
                                if (
                                    this.modeEdit &&
                                    this.formModal[editor_field]
                                ) {
                                    editor.setData(
                                        this.formModal[editor_field]
                                    );
                                }
                            })
                            .catch((error) => {
                                console.error(error);
                            });
                    });
                }
                if (this.resolvedEditorSimpleFields.length) {
                    this.resolvedEditorSimpleFields.forEach((editor_field) => {
                        if (
                            !document.querySelector(
                                "#" + this.aliascomponent + "_" + editor_field
                            )
                        )
                            return;
                        ClassicEditor.create(
                            document.querySelector(
                                "#" + this.aliascomponent + "_" + editor_field
                            ),
                            {
                                ckfinder: {
                                    uploadUrl: "/antiadmin/image-upload",
                                },
                                mediaEmbed: {
                                    previewsInData: true,
                                },
                                toolbar: [],
                            }
                        )
                            .then((editor) => {
                                this.allCkEditors[editor_field] = editor;
                                if (
                                    this.modeEdit &&
                                    this.formModal[editor_field]
                                ) {
                                    editor.setData(
                                        this.formModal[editor_field]
                                    );
                                }
                            })
                            .catch((error) => {
                                console.error(error);
                            });
                    });
                }
            });
        },
        generateFilePond() {
            this.$nextTick(() => {
                if (this.field && this.field.list) {
                    this.field.list.forEach((col) => {
                        if (col.type === 'image' || col.type === 'video') {
                            let compName = (this.aliascomponent || this.component) + '_' + col.name + '_filepond';
                            if (col.type === 'video') compName += '_video';

                            const el = document.getElementById(compName);
                            if (el) {
                                if (this.allFilePonds[col.name]) {
                                    this.allFilePonds[col.name].removeFiles();
                                } else {
                                    if (window.FilePondPluginFileValidateType) FilePond.registerPlugin(FilePondPluginFileValidateType);
                                    if (window.FilePondPluginImagePreview) FilePond.registerPlugin(FilePondPluginImagePreview);
                                    if (window.FilePondPluginFileValidateSize) FilePond.registerPlugin(FilePondPluginFileValidateSize);

                                    let options = {
                                        server: {
                                            url: '/ajax/upload/filepond',
                                            headers: {
                                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                            }
                                        }
                                    };

                                    if (col.type === 'image') {
                                        options.acceptedFileTypes = ['image/png', 'image/jpg', 'image/webp', 'image/jpeg'];
                                    } else if (col.type === 'video') {
                                        options.acceptedFileTypes = ['video/mp4', 'video/quicktime'];
                                        options.maxFileSize = '2MB';
                                    }

                                    const pond = FilePond.create(el, options);

                                    pond.on('processfile', (error, file) => {
                                        if (!error) {
                                            this.formModal[col.name] = file.serverId;
                                        }
                                    });

                                    pond.on('removefile', (error, file) => {
                                        if (this.formModal[col.name] == file.serverId) {
                                            this.formModal[col.name] = "";
                                        }
                                    });

                                    this.allFilePonds[col.name] = pond;
                                }
                            }
                        }
                    });
                }
            });
        },
        prepareDataEditor() {
            this.resolvedEditorFields.forEach((editor_field) => {
                if (this.allCkEditors[editor_field])
                    this.formModal[editor_field] =
                        this.allCkEditors[editor_field].getData();
            });
            this.resolvedEditorSimpleFields.forEach((editor_field) => {
                if (this.allCkEditors[editor_field])
                    this.formModal[editor_field] =
                        this.allCkEditors[editor_field].getData();
            });
        },
        submitList() {
            this.prepareDataEditor();
            // Validation
            if (this.field && this.field.list) {
                for (let col of this.field.list) {
                    if (col.required && !this.formModal[col.name]) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Validation Error',
                            text: `${col.label} is required!`,
                        });
                        return;
                    }
                }
            }
            if (this.subsidiary_list?.length) {
                this.formModal.subsidiary_list = this.subsidiary_list;
            }
            this.lists.push({ ...this.formModal }); // Clone object to avoid reference issues
            this.showModal = false;
        },
        removeList(list, index) {
            Swal.fire({
                title: "Are you sure you want to delete this item?",
                showCancelButton: true,
                confirmButtonText: "Confirm Delete",
                cancelButtonText: "Cancel",
                icon: "warning",
            }).then((result) => {
                if (result.value) {
                    this.lists.splice(index, 1);
                }
            });
        },
        editList(list, index) {
            this.showModal = true;
            this.modeEdit = true;
            this.imageSrc = "";
            this.formIndex = index;
            this.generateFormModal();
            this.generateEditor();
            this.generateFilePond();
            this.formModal = { ...list }; // Clone object
            if (list.image) {
                this.imageSrc = this.url + "/" + list.image;
            }
        },
        updateList() {
            this.prepareDataEditor();
            // Validation
            if (this.field && this.field.list) {
                for (let col of this.field.list) {
                    if (col.required && !this.formModal[col.name]) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Validation Error',
                            text: `${col.label} is required!`,
                        });
                        return;
                    }
                }
            }
            if (this.subsidiary_list?.length) {
                this.formModal.subsidiary_list = this.subsidiary_list;
            }
            this.lists.splice(this.formIndex, 1, { ...this.formModal });
            this.formIndex = "";
            this.showModal = false;
            this.modeEdit = false;
            this.formModal = {};
        },
        validate(image) {
            const extension = image.name.split(".").pop().toLowerCase();
            const isImage = this.allowableImageTypes.includes(extension);
            const isDocs = this.allowableDocsTypes.includes(extension);

            if (!isImage && !isDocs) {
                alert(
                    `Sorry, you can only upload ${this.allowableImageTypes
                        .join(", ")
                        .toUpperCase()} images or ${this.allowableDocsTypes
                            .join(", ")
                            .toUpperCase()} document.`
                );
                return false;
            }
            if (isImage && image.size > this.maxImageSize) {
                alert(`Upload failed, please use an image under 500 KB.`);
                return false;
            }

            if (isDocs && image.size > this.maxVideoSize) {
                alert(`Upload failed, please use a file under 35 MB.`);
                return false;
            }

            return true;
        },
        changeImage($event, name) {
            this.selectedImage = $event.target.files[0];
            if (!this.validate(this.selectedImage)) return;
            const form = new FormData();
            form.append("image", this.selectedImage);
            let self = this;
            window.axios
                .post("/antiadmin/page/image", form)
                .then((response) => {
                    const res = response.data;
                    self.formModal[name] = res.path;
                    self.imageSrc = res.full_path;
                })
                .catch((err) => console.log(err));
        },
        removeImage($event, name) {
            let self = this;
            self.formModal[name] = "";
            self.imageSrc = "";
        },
        updateLineNumbers(fieldName) {
            const content = this.formModal[fieldName] || "";
            const lines = content.split("\n").length;
            this.lineNumbers[fieldName] = lines;
        },
        syncScroll(event, fieldName) {
            const lineNumbers = document.getElementById('line-numbers-' + fieldName);
            if (lineNumbers) {
                lineNumbers.scrollTop = event.target.scrollTop;
            }
        },
    },
};
</script>

<style scoped>
.accordion-button:not(.collapsed) {
    background-color: #f5f8fa;
    color: #181c32;
}

.stop-propagation {
    cursor: pointer;
}

.code-editor-container {
    display: flex;
    border: 1px solid #ced4da;
    border-radius: 0.475rem;
    overflow: hidden;
}

.line-numbers {
    background-color: #f5f8fa;
    border-right: 1px solid #ced4da;
    padding: 0.75rem 0.5rem;
    text-align: right;
    font-family: monospace;
    font-size: 1rem;
    line-height: 1.5;
    color: #a1a5b7;
    user-select: none;
    overflow: hidden;
    min-width: 3rem;
}

.line-numbers span {
    display: block;
}

.code-textarea {
    border: none !important;
    border-radius: 0 !important;
    font-family: monospace;
    font-size: 1rem;
    line-height: 1.5;
    resize: none;
    white-space: pre;
    overflow-x: auto;
}

.code-textarea:focus {
    box-shadow: none !important;
}
</style>
