<template>
    <div class="component-base-repeater border rounded p-3 bg-white">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="fw-bold text-gray-800">{{ label }} ({{ items.length }})</span>
            <button type="button" class="btn btn-sm btn-light-primary py-1 px-3" @click="addItem">
                <i class="fas fa-plus me-1"></i> {{ addLabel }}
            </button>
        </div>

        <div v-if="items.length === 0" class="text-muted fs-8 fst-italic py-2">
            No items yet. Click "{{ addLabel }}" to add one.
        </div>

        <draggable
            v-else
            :model-value="items"
            @update:model-value="emitItems"
            :item-key="getDraggableKey"
            handle=".sub-drag-handle"
            class="d-flex flex-column gap-2"
        >
            <template #item="{ element: item, index: idx }">
            <div
                class="border rounded bg-light-subtle"
            >
                <div class="d-flex align-items-center justify-content-between px-3 py-2 bg-light border-bottom">
                    <div class="d-flex align-items-center gap-2 flex-grow-1 min-w-0">
                        <span class="sub-drag-handle text-muted" style="cursor: grab;" title="Drag to reorder">
                            <i class="fas fa-grip-vertical"></i>
                        </span>
                        <span class="badge badge-light-dark">#{{ idx + 1 }}</span>
                        <button
                            v-if="isObjectList"
                            type="button"
                            class="btn btn-link btn-sm text-start text-dark fw-semibold text-decoration-none p-0 text-truncate"
                            @click="toggleItem(item, idx)"
                        >
                            {{ getItemHeading(item, idx) }}
                        </button>
                        <span
                            v-if="itemKind === 'tab' && Array.isArray(item.blocks)"
                            class="badge badge-light-primary ms-1"
                        >
                            {{ item.blocks.length }} block(s)
                        </span>
                        <span v-else-if="!isObjectList" class="text-muted fs-8">Item {{ idx + 1 }}</span>
                    </div>
                    <div class="d-flex align-items-center gap-1 ms-2">
                        <button
                            type="button"
                            class="btn btn-xs btn-icon btn-light"
                            :disabled="idx === 0"
                            title="Move up"
                            @click="moveItem(idx, -1)"
                        >
                            <i class="fas fa-arrow-up fs-9"></i>
                        </button>
                        <button
                            type="button"
                            class="btn btn-xs btn-icon btn-light"
                            :disabled="idx === items.length - 1"
                            title="Move down"
                            @click="moveItem(idx, 1)"
                        >
                            <i class="fas fa-arrow-down fs-9"></i>
                        </button>
                        <button
                            v-if="isObjectList"
                            type="button"
                            class="btn btn-xs btn-icon btn-light-primary"
                            :title="isItemOpen(item, idx) ? 'Collapse' : 'Expand'"
                            @click="toggleItem(item, idx)"
                        >
                            <i :class="isItemOpen(item, idx) ? 'fas fa-chevron-up fs-9' : 'fas fa-chevron-down fs-9'"></i>
                        </button>
                        <button
                            type="button"
                            class="btn btn-xs btn-icon btn-light-danger"
                            title="Remove"
                            @click="removeItem(idx)"
                        >
                            <i class="fas fa-trash fs-9"></i>
                        </button>
                    </div>
                </div>

                <!-- String / WYSIWYG String Item -->
                <div v-if="!isObjectList" class="p-3 bg-white">
                    <simple-wysiwyg-field
                        v-if="itemKind === 'string_wysiwyg'"
                        :value="item"
                        :unwrap-single-paragraph="true"
                        placeholder="Paragraph content..."
                        @input="updatePrimitive(idx, $event)"
                    />
                    <input
                        v-else
                        type="text"
                        class="form-control form-control-sm"
                        :value="item"
                        placeholder="Enter value..."
                        @input="updatePrimitive(idx, $event.target.value)"
                    />
                </div>

                <!-- Object Item Body -->
                <div v-else-if="isItemOpen(item, idx)" class="p-3 bg-white">
                    <slot name="item" :item="item" :index="idx" :update="(k, v) => updateField(idx, k, v)"></slot>
                </div>
            </div>
            </template>
        </draggable>
    </div>
</template>

<script>
import { toRaw } from 'vue';
import draggable from 'vuedraggable';
import SimpleWysiwygField from './SimpleWysiwygField.vue';
import { createDefaultSubItem, stripTags } from './blockSchemas';

export default {
    name: 'BlockRepeaterField',
    emits: ['input'],
    components: {
        draggable,
        SimpleWysiwygField,
    },
    props: {
        label: {
            type: String,
            default: 'Items',
        },
        addLabel: {
            type: String,
            default: 'Add Item',
        },
        value: {
            type: Array,
            default: () => [],
        },
        itemKind: {
            type: String,
            required: true,
        },
    },
    data() {
        return {
            openMap: {},
        };
    },
    created() {
        this.keyCounter = 1;
        this.keyWeakMap = new WeakMap();
    },
    computed: {
        items() {
            return Array.isArray(this.value) ? this.value : [];
        },
        isObjectList() {
            return this.itemKind !== 'string' && this.itemKind !== 'string_wysiwyg';
        },
    },
    methods: {
        getDraggableKey(item) {
            if (!item || typeof item !== 'object') {
                return `${this.itemKind}_str_${this.items.indexOf(item)}`;
            }
            const raw = toRaw(item);
            if (!this.keyWeakMap.has(raw)) {
                this.keyWeakMap.set(raw, `${this.itemKind}_${this.keyCounter++}`);
            }
            return this.keyWeakMap.get(raw);
        },
        itemKey(item, idx) {
            if (!item || typeof item !== 'object') {
                return `${this.itemKind}_str_${idx}`;
            }
            const raw = toRaw(item);
            if (!this.keyWeakMap.has(raw)) {
                this.keyWeakMap.set(raw, `${this.itemKind}_${this.keyCounter++}`);
            }
            return this.keyWeakMap.get(raw);
        },
        emitItems(next) {
            this.$emit('input', next);
        },
        addItem() {
            const next = [...this.items];
            if (this.itemKind === 'string' || this.itemKind === 'string_wysiwyg') {
                next.push('');
            } else {
                const newItem = createDefaultSubItem(this.itemKind);
                next.push(newItem);
                this.openMap[this.itemKey(newItem, next.length - 1)] = true;
            }
            this.emitItems(next);
        },
        removeItem(idx) {
            const next = [...this.items];
            next.splice(idx, 1);
            this.emitItems(next);
        },
        moveItem(idx, delta) {
            const target = idx + delta;
            if (target < 0 || target >= this.items.length) return;
            const next = [...this.items];
            const [moved] = next.splice(idx, 1);
            next.splice(target, 0, moved);
            this.emitItems(next);
        },
        toggleItem(item, idx) {
            const key = this.itemKey(item, idx);
            this.openMap[key] = !this.openMap[key];
        },
        isItemOpen(item, idx) {
            return !!this.openMap[this.itemKey(item, idx)];
        },
        updatePrimitive(idx, val) {
            const next = [...this.items];
            next.splice(idx, 1, val);
            this.emitItems(next);
        },
        updateField(idx, key, val) {
            const next = [...this.items];
            const existing = next[idx];
            const stableKey = this.itemKey(existing, idx);
            const patch = key && typeof key === 'object' ? key : { [key]: val };
            const updated = Object.assign({}, existing, patch);
            if (existing && typeof existing === 'object') {
                this.keyWeakMap.set(toRaw(updated), stableKey);
            }
            next.splice(idx, 1, updated);
            this.emitItems(next);
        },
        getItemHeading(item, idx) {
            if (!item || typeof item !== 'object') return `Item ${idx + 1}`;
            return (
                stripTags(item.nav_label_en) ||
                stripTags(item.label_en) ||
                stripTags(item.title_en) ||
                stripTags(item.title) ||
                item.id ||
                `Item ${idx + 1}`
            );
        },
    },
};
</script>
