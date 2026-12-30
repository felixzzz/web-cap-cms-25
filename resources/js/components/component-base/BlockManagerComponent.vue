<template>
    <div class="component-base-manager border rounded bg-white">
        <!-- Hidden form input only at root level -->
        <input v-if="depth === 0 && component" type="hidden" :name="component" :value="serializedBlocks" />

        <!-- Toolbar Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 p-3 bg-light border-bottom">
            <div class="d-flex align-items-center gap-2">
                <span class="fw-bold text-gray-800">{{ label }}</span>
                <span class="badge badge-light-primary">{{ blocks.length }} block(s)</span>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <button
                    v-if="blocks.length > 0"
                    type="button"
                    class="btn btn-sm btn-light"
                    @click="toggleExpandAll"
                >
                    <i :class="allExpanded ? 'fas fa-compress-alt me-1' : 'fas fa-expand-alt me-1'"></i>
                    {{ allExpanded ? 'Collapse All' : 'Expand All' }}
                </button>

                <button
                    v-if="depth === 0"
                    type="button"
                    class="btn btn-sm"
                    :class="showRawJson ? 'btn-dark' : 'btn-light-dark'"
                    @click="toggleRawJson"
                >
                    <i class="fas fa-code me-1"></i>
                    {{ showRawJson ? 'Visual Mode' : 'Raw JSON' }}
                </button>

                <button
                    type="button"
                    class="btn btn-sm btn-primary"
                    @click="openAddModal"
                >
                    <i class="fas fa-plus me-1"></i> Add Block
                </button>
            </div>
        </div>

        <!-- Raw JSON Mode (root only) -->
        <div v-if="depth === 0 && showRawJson" class="p-4">
            <div class="alert alert-info py-2 px-3 fs-8 mb-3">
                Inspect or paste valid <code>blocks</code> JSON array here, then click <strong>Apply JSON</strong> to update the visual blocks.
            </div>
            <textarea
                v-model="rawJsonDraft"
                class="form-control font-monospace fs-8"
                rows="16"
                spellcheck="false"
            ></textarea>
            <div v-if="rawJsonError" class="text-danger fs-8 mt-2">
                {{ rawJsonError }}
            </div>
            <div class="d-flex flex-wrap gap-2 mt-3">
                <button type="button" class="btn btn-sm btn-primary" @click="applyRawJson">
                    <i class="fas fa-check me-1"></i> Apply JSON
                </button>
                <button type="button" class="btn btn-sm btn-light" @click="formatRawJson">
                    Format JSON
                </button>
                <button type="button" class="btn btn-sm btn-light" @click="copyRawJson">
                    <i class="fas fa-copy me-1"></i> {{ copied ? 'Copied!' : 'Copy JSON' }}
                </button>
            </div>
        </div>

        <!-- Visual Block Accordion List -->
        <div v-else class="p-3">
            <div v-if="blocks.length === 0" class="text-center py-5 text-muted border border-dashed rounded">
                <p class="mb-2">No blocks added yet.</p>
                <button type="button" class="btn btn-sm btn-light-primary" @click="openAddModal">
                    <i class="fas fa-plus me-1"></i> Add First Block
                </button>
            </div>

            <draggable
                v-else
                :model-value="blocks"
                @update:model-value="emitBlocks"
                :item-key="getStableKey"
                handle=".block-drag-handle"
                class="d-flex flex-column gap-3"
            >
                <template #item="{ element: block, index: idx }">
                <div
                    class="border rounded shadow-xs bg-white overflow-hidden"
                >
                    <!-- Accordion Header -->
                    <div
                        class="d-flex align-items-center justify-content-between px-3 py-2 bg-light border-bottom"
                        :class="{ 'bg-light-primary': isExpanded(block) }"
                    >
                        <div class="d-flex align-items-center gap-2 flex-grow-1 min-w-0">
                            <span
                                class="block-drag-handle text-muted px-1"
                                style="cursor: grab;"
                                title="Drag to reorder"
                            >
                                <i class="fas fa-grip-vertical"></i>
                            </span>
                            <span class="badge badge-secondary">#{{ idx + 1 }}</span>
                            <span class="badge badge-light-info">{{ getMeta(block.type).label }}</span>
                            <button
                                type="button"
                                class="btn btn-link btn-sm text-start text-dark fw-semibold text-decoration-none p-0 text-truncate"
                                @click="toggleBlock(block)"
                            >
                                {{ getSummary(block) || block.id }}
                            </button>
                            <code class="text-muted fs-8 d-none d-md-inline">{{ block.id }}</code>
                        </div>

                        <div class="d-flex align-items-center gap-1 ms-2 flex-shrink-0">
                            <button
                                type="button"
                                class="btn btn-xs btn-icon btn-light"
                                :disabled="idx === 0"
                                title="Move up"
                                @click="moveBlock(idx, -1)"
                            >
                                <i class="fas fa-arrow-up fs-9"></i>
                            </button>
                            <button
                                type="button"
                                class="btn btn-xs btn-icon btn-light"
                                :disabled="idx === blocks.length - 1"
                                title="Move down"
                                @click="moveBlock(idx, 1)"
                            >
                                <i class="fas fa-arrow-down fs-9"></i>
                            </button>
                            <button
                                type="button"
                                class="btn btn-xs btn-icon btn-light-success"
                                title="Duplicate block"
                                @click="duplicateBlock(idx)"
                            >
                                <i class="fas fa-copy fs-9"></i>
                            </button>
                            <button
                                type="button"
                                class="btn btn-xs btn-icon btn-light-primary"
                                :title="isExpanded(block) ? 'Collapse' : 'Edit block'"
                                @click="toggleBlock(block)"
                            >
                                <i :class="isExpanded(block) ? 'fas fa-chevron-up fs-9' : 'fas fa-chevron-down fs-9'"></i>
                            </button>
                            <button
                                type="button"
                                class="btn btn-xs btn-icon btn-light-danger"
                                title="Delete block"
                                @click="deleteBlock(idx)"
                            >
                                <i class="fas fa-trash fs-9"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Accordion Body (Lazy Mounted) -->
                    <div v-if="isExpanded(block)" class="p-4 bg-white">
                        <block-item-editor
                            :block="block"
                            :depth="depth"
                            :upload-url="uploadUrl"
                            :storage-url="storageUrl"
                            :frontend-url="frontendUrl"
                            @update-id="updateBlockId(idx, $event)"
                            @update-data="updateBlockData(idx, $event)"
                        />
                    </div>
                </div>
                </template>
            </draggable>
        </div>

        <!-- Add Block Catalog Modal -->
        <div v-if="showAddModal">
            <div class="modal fade show d-block" tabindex="-1" role="dialog" @click.self="showAddModal = false">
                <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Add Component Block</h5>
                            <button type="button" class="btn-close" aria-label="Close" @click="showAddModal = false"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row g-3">
                                <div
                                    v-for="item in availableCatalog"
                                    :key="item.type"
                                    class="col-md-6"
                                >
                                    <button
                                        type="button"
                                        class="btn btn-outline btn-outline-dashed btn-outline-default w-100 text-start p-3 h-100"
                                        @click="addBlock(item.type)"
                                    >
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="fw-bold text-dark">{{ item.label }}</span>
                                            <span class="badge badge-light-primary">{{ item.badge }}</span>
                                        </div>
                                        <div class="text-muted fs-8">{{ item.description }}</div>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-sm btn-light" @click="showAddModal = false">Cancel</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-backdrop fade show"></div>
        </div>
    </div>
</template>

<script>
import { toRaw } from 'vue';
import draggable from 'vuedraggable';
import BlockItemEditor from './BlockItemEditor.vue';
import {
    BLOCK_CATALOG,
    cloneBlockWithNewIds,
    createDefaultBlock,
    getBlockMeta,
    getBlockSummary,
    normalizeBlocks,
} from './blockSchemas';

export default {
    name: 'BlockManagerComponent',
    emits: ['input'],
    components: {
        draggable,
        BlockItemEditor,
    },
    props: {
        label: {
            type: String,
            default: 'Page Blocks',
        },
        component: {
            type: String,
            default: '',
        },
        initialValue: {
            type: [String, Array],
            default: '[]',
        },
        value: {
            type: Array,
            default: null,
        },
        depth: {
            type: Number,
            default: 0,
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
            internalBlocks: this.value !== null ? normalizeBlocks(this.value) : normalizeBlocks(this.initialValue),
            expandedKeys: {},
            showAddModal: false,
            showRawJson: false,
            rawJsonDraft: '',
            rawJsonError: '',
            copied: false,
        };
    },
    created() {
        this.keyCounter = 1;
        this.keyWeakMap = new WeakMap();
    },
    computed: {
        blocks() {
            return this.value !== null ? this.value : this.internalBlocks;
        },
        serializedBlocks() {
            return JSON.stringify(this.blocks);
        },
        availableCatalog() {
            if (this.depth >= 1) {
                return BLOCK_CATALOG.filter((b) => b.type !== 'tab_switcher');
            }
            return BLOCK_CATALOG;
        },
        allExpanded() {
            if (this.blocks.length === 0) return false;
            return this.blocks.every((b) => this.isExpanded(b));
        },
    },
    watch: {
        value(newVal) {
            if (newVal !== null) {
                this.internalBlocks = newVal;
            }
        },
    },
    methods: {
        getStableKey(block) {
            if (!block || typeof block !== 'object') return String(block);
            const raw = toRaw(block);
            if (!this.keyWeakMap.has(raw)) {
                this.keyWeakMap.set(raw, `blk_${this.keyCounter++}`);
            }
            return this.keyWeakMap.get(raw);
        },
        emitBlocks(next) {
            this.internalBlocks = next;
            this.$emit('input', next);
        },
        getMeta(type) {
            return getBlockMeta(type);
        },
        getSummary(block) {
            return getBlockSummary(block);
        },
        isExpanded(block) {
            return !!this.expandedKeys[this.getStableKey(block)];
        },
        toggleBlock(block) {
            const key = this.getStableKey(block);
            this.expandedKeys[key] = !this.expandedKeys[key];
        },
        toggleExpandAll() {
            const target = !this.allExpanded;
            const nextMap = {};
            this.blocks.forEach((b) => {
                nextMap[this.getStableKey(b)] = target;
            });
            this.expandedKeys = nextMap;
        },
        openAddModal() {
            this.showAddModal = true;
        },
        addBlock(type) {
            const newBlock = createDefaultBlock(type);
            const next = [...this.blocks, newBlock];
            this.emitBlocks(next);
            this.expandedKeys[this.getStableKey(newBlock)] = true;
            this.showAddModal = false;
        },
        duplicateBlock(idx) {
            const copy = cloneBlockWithNewIds(this.blocks[idx]);
            const next = [...this.blocks];
            next.splice(idx + 1, 0, copy);
            this.emitBlocks(next);
            this.expandedKeys[this.getStableKey(copy)] = true;
        },
        moveBlock(idx, delta) {
            const target = idx + delta;
            if (target < 0 || target >= this.blocks.length) return;
            const next = [...this.blocks];
            const [moved] = next.splice(idx, 1);
            next.splice(target, 0, moved);
            this.emitBlocks(next);
        },
        deleteBlock(idx) {
            const meta = getBlockMeta(this.blocks[idx] && this.blocks[idx].type);
            if (!window.confirm(`Delete block #${idx + 1} (${meta.label})?`)) {
                return;
            }
            const next = [...this.blocks];
            next.splice(idx, 1);
            this.emitBlocks(next);
        },
        updateBlockId(idx, newId) {
            const existing = this.blocks[idx];
            if (!existing) return;
            const oldKey = this.getStableKey(existing);
            const wasExpanded = !!this.expandedKeys[oldKey];
            const updated = Object.assign({}, existing, { id: newId });
            this.keyWeakMap.set(toRaw(updated), oldKey);
            if (wasExpanded) {
                this.expandedKeys[oldKey] = true;
            }
            const next = [...this.blocks];
            next.splice(idx, 1, updated);
            this.emitBlocks(next);
        },
        updateBlockData(idx, newData) {
            const existing = this.blocks[idx];
            if (!existing) return;
            const oldKey = this.getStableKey(existing);
            const updated = Object.assign({}, existing, { data: newData });
            this.keyWeakMap.set(toRaw(updated), oldKey);
            const next = [...this.blocks];
            next.splice(idx, 1, updated);
            this.emitBlocks(next);
        },
        toggleRawJson() {
            if (!this.showRawJson) {
                this.rawJsonDraft = JSON.stringify(this.blocks, null, 2);
                this.rawJsonError = '';
                this.showRawJson = true;
            } else {
                this.showRawJson = false;
            }
        },
        formatRawJson() {
            this.rawJsonError = '';
            try {
                const parsed = JSON.parse(this.rawJsonDraft || '[]');
                this.rawJsonDraft = JSON.stringify(parsed, null, 2);
            } catch (e) {
                this.rawJsonError = `Invalid JSON: ${e.message}`;
            }
        },
        applyRawJson() {
            this.rawJsonError = '';
            try {
                const parsed = JSON.parse(this.rawJsonDraft || '[]');
                if (!Array.isArray(parsed)) {
                    this.rawJsonError = 'Root JSON value must be an array of blocks.';
                    return;
                }
                const normalized = normalizeBlocks(parsed);
                this.emitBlocks(normalized);
                this.expandedKeys = {};
                this.showRawJson = false;
            } catch (e) {
                this.rawJsonError = `Invalid JSON: ${e.message}`;
            }
        },
        copyRawJson() {
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(this.rawJsonDraft).then(() => {
                    this.copied = true;
                    setTimeout(() => {
                        this.copied = false;
                    }, 1500);
                });
            }
        },
    },
};
</script>
