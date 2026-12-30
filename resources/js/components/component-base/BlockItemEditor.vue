<template>
    <div class="component-base-block-editor">
        <!-- Block Metadata (ID) -->
        <div class="row g-3 mb-4 pb-3 border-bottom">
            <div class="col-md-6">
                <label class="form-label fw-semibold fs-7">Block ID</label>
                <input
                    type="text"
                    class="form-control form-control-sm"
                    :value="block.id"
                    placeholder="unique-block-id"
                    @input="$emit('update-id', $event.target.value)"
                />
                <div class="form-text fs-8">Used as anchor/React key. Keep unique on this page.</div>
            </div>
            <div class="col-md-6 d-flex align-items-center">
                <div class="text-muted fs-8">
                    <strong>Type:</strong> <code>{{ block.type }}</code>
                </div>
            </div>
        </div>

        <!-- 1. hero_banner -->
        <template v-if="block.type === 'hero_banner'">
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Eyebrow (EN) <span class="text-muted fw-normal">(optional)</span></label>
                    <input type="text" class="form-control form-control-sm" :value="data.eyebrow_en" @input="set('eyebrow_en', $event.target.value)" />
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Eyebrow (ID) <span class="text-muted fw-normal">(optional)</span></label>
                    <input type="text" class="form-control form-control-sm" :value="data.eyebrow_id" @input="set('eyebrow_id', $event.target.value)" />
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Title (EN)</label>
                    <input type="text" class="form-control form-control-sm" :value="data.title_en" @input="set('title_en', $event.target.value)" />
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Title (ID)</label>
                    <input type="text" class="form-control form-control-sm" :value="data.title_id" @input="set('title_id', $event.target.value)" />
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Image Alt Text (EN)</label>
                    <input type="text" class="form-control form-control-sm" :value="data.alt_en" @input="set('alt_en', $event.target.value)" />
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Image Alt Text (ID)</label>
                    <input type="text" class="form-control form-control-sm" :value="data.alt_id" @input="set('alt_id', $event.target.value)" />
                </div>
            </div>
            <block-image-field
                label="Background Image"
                :value="data.background_image"
                :upload-url="uploadUrl"
                :storage-url="storageUrl"
                :frontend-url="frontendUrl"
                @input="set('background_image', $event)"
            />
        </template>

        <!-- 2. two_column_definition -->
        <template v-else-if="block.type === 'two_column_definition'">
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Title (EN)</label>
                    <input type="text" class="form-control form-control-sm" :value="data.title_en" @input="set('title_en', $event.target.value)" />
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Title (ID)</label>
                    <input type="text" class="form-control form-control-sm" :value="data.title_id" @input="set('title_id', $event.target.value)" />
                </div>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <block-repeater-field
                        label="Paragraphs (EN)"
                        add-label="Add Paragraph"
                        item-kind="string_wysiwyg"
                        :value="data.paragraphs_en"
                        @input="set('paragraphs_en', $event)"
                    />
                </div>
                <div class="col-md-6">
                    <block-repeater-field
                        label="Paragraphs (ID)"
                        add-label="Add Paragraph"
                        item-kind="string_wysiwyg"
                        :value="data.paragraphs_id"
                        @input="set('paragraphs_id', $event)"
                    />
                </div>
            </div>
        </template>

        <!-- 3. pillar_section -->
        <template v-else-if="block.type === 'pillar_section'">
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Section Title (EN)</label>
                    <input type="text" class="form-control form-control-sm" :value="data.section_title_en" @input="set('section_title_en', $event.target.value)" />
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Section Title (ID)</label>
                    <input type="text" class="form-control form-control-sm" :value="data.section_title_id" @input="set('section_title_id', $event.target.value)" />
                </div>
            </div>
            <block-repeater-field
                label="Pillar Items"
                add-label="Add Pillar"
                item-kind="pillar"
                :value="data.items"
                @input="set('items', $event)"
            >
                <template #item="{ item, update }">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Pillar ID</label>
                            <input type="text" class="form-control form-control-sm" :value="item.id" @input="update('id', $event.target.value)" />
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Nav Label (EN)</label>
                            <input type="text" class="form-control form-control-sm" :value="item.nav_label_en" @input="update('nav_label_en', $event.target.value)" />
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Nav Label (ID)</label>
                            <input type="text" class="form-control form-control-sm" :value="item.nav_label_id" @input="update('nav_label_id', $event.target.value)" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Badge Label (EN)</label>
                            <input type="text" class="form-control form-control-sm" :value="item.badge_label_en" @input="update('badge_label_en', $event.target.value)" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Badge Label (ID)</label>
                            <input type="text" class="form-control form-control-sm" :value="item.badge_label_id" @input="update('badge_label_id', $event.target.value)" />
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">CTA Label (EN)</label>
                            <input type="text" class="form-control form-control-sm" :value="item.cta_label_en" @input="update('cta_label_en', $event.target.value)" />
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">CTA Label (ID)</label>
                            <input type="text" class="form-control form-control-sm" :value="item.cta_label_id" @input="update('cta_label_id', $event.target.value)" />
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">CTA URL</label>
                            <input type="text" class="form-control form-control-sm" :value="item.cta_url" @input="update('cta_url', $event.target.value)" />
                        </div>
                        <div class="col-12">
                            <block-image-field
                                label="Banner Image"
                                :value="item.banner_image"
                                :upload-url="uploadUrl"
                                :storage-url="storageUrl"
                                :frontend-url="frontendUrl"
                                @input="update('banner_image', $event)"
                            />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Description (EN)</label>
                            <simple-wysiwyg-field :value="item.description_en" @input="update('description_en', $event)" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Description (ID)</label>
                            <simple-wysiwyg-field :value="item.description_id" @input="update('description_id', $event)" />
                        </div>
                    </div>
                </template>
            </block-repeater-field>
        </template>

        <!-- 4. tab_switcher -->
        <template v-else-if="block.type === 'tab_switcher'">
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Default Active Tab</label>
                    <select
                        v-if="Array.isArray(data.tabs) && data.tabs.length > 0"
                        class="form-select form-select-sm"
                        :value="data.default_tab"
                        @change="set('default_tab', $event.target.value)"
                    >
                        <option value="">-- First Tab --</option>
                        <option v-for="(tab, tIdx) in data.tabs" :key="tIdx" :value="tab.id">
                            {{ tab.label_en || tab.id }} ({{ tab.id }})
                        </option>
                    </select>
                    <input
                        v-else
                        type="text"
                        class="form-control form-control-sm"
                        :value="data.default_tab"
                        placeholder="Tab ID (e.g. chemicals)"
                        @input="set('default_tab', $event.target.value)"
                    />
                </div>
            </div>
            <block-repeater-field
                label="Tabs"
                add-label="Add Tab"
                item-kind="tab"
                :value="data.tabs"
                @input="set('tabs', $event)"
            >
                <template #item="{ item, update }">
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Tab ID</label>
                            <input type="text" class="form-control form-control-sm" :value="item.id" @input="update('id', $event.target.value)" />
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Tab Label (EN)</label>
                            <input type="text" class="form-control form-control-sm" :value="item.label_en" @input="update('label_en', $event.target.value)" />
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Tab Label (ID)</label>
                            <input type="text" class="form-control form-control-sm" :value="item.label_id" @input="update('label_id', $event.target.value)" />
                        </div>
                    </div>
                    <div class="border-top pt-3">
                        <block-manager-component
                            :label="'Blocks inside Tab: ' + (item.label_en || item.id || 'Tab')"
                            :value="item.blocks || []"
                            :depth="depth + 1"
                            :upload-url="uploadUrl"
                            :storage-url="storageUrl"
                            :frontend-url="frontendUrl"
                            @input="update('blocks', $event)"
                        />
                    </div>
                </template>
            </block-repeater-field>
        </template>

        <!-- 5. aster_highlight_card -->
        <template v-else-if="block.type === 'aster_highlight_card'">
            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Brand</label>
                    <select class="form-select form-select-sm" :value="data.brand || 'aster'" @change="set('brand', $event.target.value)">
                        <option v-for="opt in brandOptions" :key="opt.value" :value="opt.value">{{ opt.label }}</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Title (EN)</label>
                    <input type="text" class="form-control form-control-sm" :value="data.title_en" @input="set('title_en', $event.target.value)" />
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Title (ID)</label>
                    <input type="text" class="form-control form-control-sm" :value="data.title_id" @input="set('title_id', $event.target.value)" />
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Description (EN)</label>
                    <simple-wysiwyg-field :value="data.description_en" @input="set('description_en', $event)" />
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Description (ID)</label>
                    <simple-wysiwyg-field :value="data.description_id" @input="set('description_id', $event)" />
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">CTA Label (EN)</label>
                    <input type="text" class="form-control form-control-sm" :value="data.cta_label_en" @input="set('cta_label_en', $event.target.value)" />
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">CTA Label (ID)</label>
                    <input type="text" class="form-control form-control-sm" :value="data.cta_label_id" @input="set('cta_label_id', $event.target.value)" />
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">CTA URL</label>
                    <input type="text" class="form-control form-control-sm" :value="data.cta_url" @input="set('cta_url', $event.target.value)" />
                </div>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <block-repeater-field
                        label="Products List (EN)"
                        add-label="Add Product (EN)"
                        item-kind="string"
                        :value="data.products_en && data.products_en.length ? data.products_en : data.products"
                        @input="set({ products_en: $event, products: $event })"
                    />
                </div>
                <div class="col-md-6">
                    <block-repeater-field
                        label="Products List (ID)"
                        add-label="Add Product (ID)"
                        item-kind="string"
                        :value="data.products_id && data.products_id.length ? data.products_id : data.products"
                        @input="set('products_id', $event)"
                    />
                </div>
            </div>
        </template>

        <!-- 6. product_grid -->
        <template v-else-if="block.type === 'product_grid'">
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Title (EN)</label>
                    <input type="text" class="form-control form-control-sm" :value="data.title_en" @input="set('title_en', $event.target.value)" />
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Title (ID)</label>
                    <input type="text" class="form-control form-control-sm" :value="data.title_id" @input="set('title_id', $event.target.value)" />
                </div>
            </div>
            <block-repeater-field
                label="Product Cards"
                add-label="Add Product Card"
                item-kind="product"
                :value="data.items"
                @input="set('items', $event)"
            >
                <template #item="{ item, update }">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Product Title (EN)</label>
                            <input type="text" class="form-control form-control-sm" :value="item.title_en || item.title" @input="update({ title_en: $event.target.value, title: $event.target.value })" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Product Title (ID)</label>
                            <input type="text" class="form-control form-control-sm" :value="item.title_id || item.title" @input="update('title_id', $event.target.value)" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Subtitle (EN)</label>
                            <textarea class="form-control form-control-sm" rows="2" :value="item.subtitle_en" @input="update('subtitle_en', $event.target.value)"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Subtitle (ID)</label>
                            <textarea class="form-control form-control-sm" rows="2" :value="item.subtitle_id" @input="update('subtitle_id', $event.target.value)"></textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">CTA Label (EN)</label>
                            <input type="text" class="form-control form-control-sm" :value="item.cta_label_en" @input="update('cta_label_en', $event.target.value)" />
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">CTA Label (ID)</label>
                            <input type="text" class="form-control form-control-sm" :value="item.cta_label_id" @input="update('cta_label_id', $event.target.value)" />
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">CTA URL</label>
                            <input type="text" class="form-control form-control-sm" :value="item.cta_url" @input="update('cta_url', $event.target.value)" />
                        </div>
                        <div class="col-12">
                            <block-image-field
                                label="Product Image"
                                :value="item.image"
                                :upload-url="uploadUrl"
                                :storage-url="storageUrl"
                                :frontend-url="frontendUrl"
                                @input="update('image', $event)"
                            />
                        </div>
                    </div>
                </template>
            </block-repeater-field>
        </template>

        <!-- 7. production_flow -->
        <template v-else-if="block.type === 'production_flow'">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Title (EN)</label>
                    <input type="text" class="form-control form-control-sm" :value="data.title_en" @input="set('title_en', $event.target.value)" />
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Title (ID)</label>
                    <input type="text" class="form-control form-control-sm" :value="data.title_id" @input="set('title_id', $event.target.value)" />
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Description (EN)</label>
                    <simple-wysiwyg-field :value="data.description_en" @input="set('description_en', $event)" />
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Description (ID)</label>
                    <simple-wysiwyg-field :value="data.description_id" @input="set('description_id', $event)" />
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Interactive Flow Slug <span class="text-muted fw-normal">(optional)</span></label>
                    <input type="text" class="form-control form-control-sm" :value="data.interactive_slug" placeholder="chemical-production-flow" @input="set('interactive_slug', $event.target.value)" />
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <div class="form-check form-switch mb-1">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            :id="'showDiagram_' + block.id"
                            :checked="data.show_diagram !== false"
                            @change="set('show_diagram', $event.target.checked)"
                        />
                        <label class="form-check-label fw-semibold" :for="'showDiagram_' + block.id">
                            Show Interactive Diagram
                        </label>
                    </div>
                </div>
            </div>
        </template>

        <!-- 7b. production_flow_diagram -->
        <template v-else-if="block.type === 'production_flow_diagram'">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Title (EN) <span class="text-muted fw-normal">(optional)</span></label>
                    <input type="text" class="form-control form-control-sm" :value="data.title_en" @input="set('title_en', $event.target.value)" />
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Title (ID) <span class="text-muted fw-normal">(optional)</span></label>
                    <input type="text" class="form-control form-control-sm" :value="data.title_id" @input="set('title_id', $event.target.value)" />
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Interactive Flow Slug</label>
                    <input type="text" class="form-control form-control-sm" :value="data.interactive_slug" placeholder="chemical-production-flow" @input="set('interactive_slug', $event.target.value)" />
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <div class="form-check form-switch mb-1">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            :id="'showLegend_' + block.id"
                            :checked="data.show_legend !== false"
                            @change="set('show_legend', $event.target.checked)"
                        />
                        <label class="form-check-label fw-semibold" :for="'showLegend_' + block.id">
                            Show Diagram Legend
                        </label>
                    </div>
                </div>
            </div>
        </template>

        <!-- 8. facilities_grid -->
        <template v-else-if="block.type === 'facilities_grid'">
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Title (EN)</label>
                    <input type="text" class="form-control form-control-sm" :value="data.title_en" @input="set('title_en', $event.target.value)" />
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Title (ID)</label>
                    <input type="text" class="form-control form-control-sm" :value="data.title_id" @input="set('title_id', $event.target.value)" />
                </div>
            </div>
            <block-repeater-field
                label="Facilities"
                add-label="Add Facility"
                item-kind="facility"
                :value="data.items"
                @input="set('items', $event)"
            >
                <template #item="{ item, update }">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Facility Title (EN)</label>
                            <input type="text" class="form-control form-control-sm" :value="item.title_en || item.title" @input="update({ title_en: $event.target.value, title: $event.target.value })" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Facility Title (ID)</label>
                            <input type="text" class="form-control form-control-sm" :value="item.title_id || item.title" @input="update('title_id', $event.target.value)" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Description (EN)</label>
                            <simple-wysiwyg-field :value="item.description_en" @input="update('description_en', $event)" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Description (ID)</label>
                            <simple-wysiwyg-field :value="item.description_id" @input="update('description_id', $event)" />
                        </div>
                        <div class="col-12">
                            <block-image-field
                                label="Facility Image"
                                :value="item.image"
                                :upload-url="uploadUrl"
                                :storage-url="storageUrl"
                                :frontend-url="frontendUrl"
                                @input="update('image', $event)"
                            />
                        </div>
                    </div>
                </template>
            </block-repeater-field>
        </template>

        <!-- 9. video_section -->
        <template v-else-if="block.type === 'video_section'">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Title (EN)</label>
                    <textarea class="form-control form-control-sm" rows="2" :value="data.title_en" @input="set('title_en', $event.target.value)"></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Title (ID)</label>
                    <textarea class="form-control form-control-sm" rows="2" :value="data.title_id" @input="set('title_id', $event.target.value)"></textarea>
                </div>
                <div class="col-md-12">
                    <label class="form-label fw-semibold">YouTube URL or Video ID</label>
                    <input
                        type="text"
                        class="form-control form-control-sm"
                        :value="data.youtube_url"
                        placeholder="https://www.youtube.com/embed/SEvwaaO7gy4 or SEvwaaO7gy4"
                        @input="set('youtube_url', $event.target.value)"
                    />
                    <div class="form-text fs-8">
                        Supports YouTube embed URL, watch URL, youtu.be link, or 11-character video ID.
                    </div>
                    <div v-if="youtubeVideoId" class="mt-3 d-flex align-items-center gap-3 border rounded p-2 bg-light">
                        <img
                            :src="'https://img.youtube.com/vi/' + youtubeVideoId + '/hqdefault.jpg'"
                            alt="YouTube Preview"
                            class="rounded"
                            style="height: 64px; width: 114px; object-fit: cover;"
                        />
                        <div class="fs-8">
                            <div class="fw-semibold text-dark">Detected Video ID: <code>{{ youtubeVideoId }}</code></div>
                            <div class="text-muted">Embed: <code>https://www.youtube.com/embed/{{ youtubeVideoId }}</code></div>
                        </div>
                    </div>
                </div>
            </div>
        </template>

        <!-- 10. zigzag_feature_list -->
        <template v-else-if="block.type === 'zigzag_feature_list'">
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Section Title (EN) <span class="text-muted fw-normal">(optional)</span></label>
                    <input type="text" class="form-control form-control-sm" :value="data.title_en" @input="set('title_en', $event.target.value)" />
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Section Title (ID) <span class="text-muted fw-normal">(optional)</span></label>
                    <input type="text" class="form-control form-control-sm" :value="data.title_id" @input="set('title_id', $event.target.value)" />
                </div>
            </div>
            <block-repeater-field
                label="Feature Rows"
                add-label="Add Feature Row"
                item-kind="zigzag"
                :value="data.items"
                @input="set('items', $event)"
            >
                <template #item="{ item, update }">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Title (EN) <span class="text-muted fw-normal">(optional)</span></label>
                            <input type="text" class="form-control form-control-sm" :value="item.title_en" @input="update('title_en', $event.target.value)" />
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Title (ID) <span class="text-muted fw-normal">(optional)</span></label>
                            <input type="text" class="form-control form-control-sm" :value="item.title_id" @input="update('title_id', $event.target.value)" />
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Image Position</label>
                            <select class="form-select form-select-sm" :value="item.image_position || 'left'" @change="update('image_position', $event.target.value)">
                                <option v-for="pos in imagePositions" :key="pos.value" :value="pos.value">{{ pos.label }}</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Description (EN)</label>
                            <simple-wysiwyg-field :value="item.description_en" @input="update('description_en', $event)" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Description (ID)</label>
                            <simple-wysiwyg-field :value="item.description_id" @input="update('description_id', $event)" />
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">CTA Label (EN) <span class="text-muted fw-normal">(optional)</span></label>
                            <input type="text" class="form-control form-control-sm" :value="item.cta_label_en" @input="update('cta_label_en', $event.target.value)" />
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">CTA Label (ID) <span class="text-muted fw-normal">(optional)</span></label>
                            <input type="text" class="form-control form-control-sm" :value="item.cta_label_id" @input="update('cta_label_id', $event.target.value)" />
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">CTA URL <span class="text-muted fw-normal">(optional)</span></label>
                            <input type="text" class="form-control form-control-sm" :value="item.cta_url" @input="update('cta_url', $event.target.value)" />
                        </div>
                        <div class="col-12">
                            <block-image-field
                                label="Feature Image"
                                :value="item.image"
                                :upload-url="uploadUrl"
                                :storage-url="storageUrl"
                                :frontend-url="frontendUrl"
                                @input="update('image', $event)"
                            />
                        </div>
                    </div>
                </template>
            </block-repeater-field>
        </template>

        <!-- 11. cta_banner -->
        <template v-else-if="block.type === 'cta_banner'">
            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Brand</label>
                    <select class="form-select form-select-sm" :value="data.brand || 'chandra-asri'" @change="set('brand', $event.target.value)">
                        <option v-for="opt in brandOptions" :key="opt.value" :value="opt.value">{{ opt.label }}</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Title (EN)</label>
                    <input type="text" class="form-control form-control-sm" :value="data.title_en" @input="set('title_en', $event.target.value)" />
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Title (ID)</label>
                    <input type="text" class="form-control form-control-sm" :value="data.title_id" @input="set('title_id', $event.target.value)" />
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Description (EN)</label>
                    <simple-wysiwyg-field :value="data.description_en" @input="set('description_en', $event)" />
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Description (ID)</label>
                    <simple-wysiwyg-field :value="data.description_id" @input="set('description_id', $event)" />
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">CTA Label (EN)</label>
                    <input type="text" class="form-control form-control-sm" :value="data.cta_label_en" @input="set('cta_label_en', $event.target.value)" />
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">CTA Label (ID)</label>
                    <input type="text" class="form-control form-control-sm" :value="data.cta_label_id" @input="set('cta_label_id', $event.target.value)" />
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">CTA URL</label>
                    <input type="text" class="form-control form-control-sm" :value="data.cta_url" @input="set('cta_url', $event.target.value)" />
                </div>
            </div>
            <block-image-field
                label="Background Image"
                :value="data.background_image"
                :upload-url="uploadUrl"
                :storage-url="storageUrl"
                :frontend-url="frontendUrl"
                @input="set('background_image', $event)"
            />
        </template>

        <!-- Unknown fallback -->
        <div v-else class="alert alert-warning mb-0">
            Unknown block type: <code>{{ block.type }}</code>. Use Raw JSON mode to edit this block.
        </div>
    </div>
</template>

<script>
import BlockImageField from './BlockImageField.vue';
import BlockRepeaterField from './BlockRepeaterField.vue';
import SimpleWysiwygField from './SimpleWysiwygField.vue';
import { BRAND_OPTIONS, IMAGE_POSITION_OPTIONS } from './blockSchemas';

export default {
    name: 'BlockItemEditor',
    emits: ['update-id', 'update-data'],
    components: {
        BlockImageField,
        BlockRepeaterField,
        SimpleWysiwygField,
    },
    props: {
        block: {
            type: Object,
            required: true,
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
    computed: {
        data() {
            return (this.block && this.block.data) || {};
        },
        brandOptions() {
            return BRAND_OPTIONS;
        },
        imagePositions() {
            return IMAGE_POSITION_OPTIONS;
        },
        youtubeVideoId() {
            const raw = (this.data && this.data.youtube_url ? String(this.data.youtube_url) : '').trim();
            if (!raw) return '';
            if (/^[a-zA-Z0-9_-]{11}$/.test(raw)) return raw;
            const match = raw.match(/(?:\/embed\/|youtu\.be\/|\/shorts\/|[?&]v=)([a-zA-Z0-9_-]{11})/);
            return match ? match[1] : '';
        },
    },
    methods: {
        set(key, val) {
            const patch = key && typeof key === 'object' ? key : { [key]: val };
            const nextData = Object.assign({}, this.data, patch);
            this.$emit('update-data', nextData);
        },
    },
};
</script>
