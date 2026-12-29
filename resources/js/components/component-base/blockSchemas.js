export const BLOCK_CATALOG = [
    {
        type: 'hero_banner',
        label: 'Hero Banner',
        badge: 'Hero',
        description: 'Full-width hero header with optional eyebrow, title, and background image.',
    },
    {
        type: 'two_column_definition',
        label: 'Two Column Definition',
        badge: 'Text Split',
        description: 'Left headline paired with multi-paragraph rich text content on the right.',
    },
    {
        type: 'pillar_section',
        label: 'Pillar Section',
        badge: 'Pillars',
        description: 'Sticky left navigation paired with interactive pillar banner cards.',
    },
    {
        type: 'tab_switcher',
        label: 'Tab Switcher',
        badge: 'Tabs',
        description: 'Tabbed container holding nested page blocks per tab (e.g. Energy / Chemicals).',
    },
    {
        type: 'aster_highlight_card',
        label: 'Aster Highlight Card',
        badge: 'Highlight',
        description: 'Brand highlight card with description, CTA, and product tag list.',
    },
    {
        type: 'product_grid',
        label: 'Product Grid',
        badge: 'Grid',
        description: 'Grid of product cards with title, subtitle, image, and CTA link.',
    },
    {
        type: 'production_flow',
        label: 'Production Flow',
        badge: 'Flow',
        description: 'Production flow heading, description, and optional interactive diagram toggle.',
    },
    {
        type: 'production_flow_diagram',
        label: 'Production Flow Diagram',
        badge: 'Diagram',
        description: 'Standalone interactive chemical production flow diagram block.',
    },
    {
        type: 'facilities_grid',
        label: 'Facilities Grid',
        badge: 'Facilities',
        description: 'Grid of facility cards with title, description, and image.',
    },
    {
        type: 'video_section',
        label: 'Video Section',
        badge: 'Video',
        description: 'Centered title with embedded YouTube video player.',
    },
    {
        type: 'zigzag_feature_list',
        label: 'Zigzag Feature List',
        badge: 'Zigzag',
        description: 'Alternating image & text feature rows with optional CTA.',
    },
    {
        type: 'cta_banner',
        label: 'CTA Banner',
        badge: 'CTA',
        description: 'Bottom call-to-action banner with brand badge, copy, button, and background.',
    },
];

export const BRAND_OPTIONS = [
    { value: 'chandra-asri', label: 'Chandra Asri' },
    { value: 'aster', label: 'Aster' },
    { value: 'cdi', label: 'CDI (Chandra Daya Investasi)' },
    { value: 'cass', label: 'CASS (Chandra Asri Sentral Solusi)' },
];

export const IMAGE_POSITION_OPTIONS = [
    { value: 'left', label: 'Left' },
    { value: 'right', label: 'Right' },
];

export function generateBlockId(prefix = 'block') {
    const cleanPrefix = String(prefix || 'block')
        .toLowerCase()
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-+|-+$/g, '');
    const suffix = Math.random().toString(36).substring(2, 7);
    return `${cleanPrefix}-${suffix}`;
}

export function createDefaultData(type) {
    switch (type) {
        case 'hero_banner':
            return {
                eyebrow_en: '',
                eyebrow_id: '',
                title_en: '',
                title_id: '',
                background_image: '',
                alt_en: '',
                alt_id: '',
            };
        case 'two_column_definition':
            return {
                title_en: '',
                title_id: '',
                paragraphs_en: [''],
                paragraphs_id: [''],
            };
        case 'pillar_section':
            return {
                section_title_en: '',
                section_title_id: '',
                items: [],
            };
        case 'tab_switcher':
            return {
                default_tab: '',
                tabs: [],
            };
        case 'aster_highlight_card':
            return {
                brand: 'aster',
                title_en: '',
                title_id: '',
                description_en: '',
                description_id: '',
                cta_label_en: 'Learn our Products',
                cta_label_id: 'Pelajari Produk Kami',
                cta_url: '',
                products: [],
                products_en: [],
                products_id: [],
            };
        case 'product_grid':
            return {
                title_en: '',
                title_id: '',
                items: [],
            };
        case 'production_flow':
            return {
                title_en: '',
                title_id: '',
                description_en: '',
                description_id: '',
                show_diagram: true,
                interactive_slug: 'chemical-production-flow',
            };
        case 'production_flow_diagram':
            return {
                title_en: '',
                title_id: '',
                interactive_slug: 'chemical-production-flow',
                show_legend: true,
            };
        case 'facilities_grid':
            return {
                title_en: '',
                title_id: '',
                items: [],
            };
        case 'video_section':
            return {
                title_en: '',
                title_id: '',
                youtube_url: 'https://www.youtube.com/embed/SEvwaaO7gy4',
            };
        case 'zigzag_feature_list':
            return {
                title_en: '',
                title_id: '',
                items: [],
            };
        case 'cta_banner':
            return {
                brand: 'chandra-asri',
                title_en: '',
                title_id: '',
                description_en: '',
                description_id: '',
                cta_label_en: 'Contact Us',
                cta_label_id: 'Hubungi Kami',
                cta_url: '/contact-us',
                background_image: '',
            };
        default:
            return {};
    }
}

export function createDefaultBlock(type) {
    return {
        id: generateBlockId(type),
        type,
        data: createDefaultData(type),
    };
}

export function createDefaultSubItem(kind) {
    switch (kind) {
        case 'pillar':
            return {
                id: generateBlockId('pillar'),
                nav_label_en: '',
                nav_label_id: '',
                badge_label_en: '',
                badge_label_id: '',
                banner_image: '',
                cta_label_en: 'View Detail',
                cta_label_id: 'Lihat Detail',
                cta_url: '',
                description_en: '',
                description_id: '',
            };
        case 'product':
            return {
                title: '',
                title_en: '',
                title_id: '',
                subtitle_en: '',
                subtitle_id: '',
                image: '',
                cta_label_en: 'View Details',
                cta_label_id: 'Lihat Detail',
                cta_url: '',
            };
        case 'facility':
            return {
                title: '',
                title_en: '',
                title_id: '',
                description_en: '',
                description_id: '',
                image: '',
            };
        case 'zigzag':
            return {
                title_en: '',
                title_id: '',
                image: '',
                image_position: 'left',
                description_en: '',
                description_id: '',
                cta_label_en: '',
                cta_label_id: '',
                cta_url: '',
            };
        case 'tab':
            return {
                id: generateBlockId('tab'),
                label_en: 'New Tab',
                label_id: 'Tab Baru',
                blocks: [],
            };
        default:
            return {};
    }
}

export function getBlockMeta(type) {
    return (
        BLOCK_CATALOG.find((item) => item.type === type) || {
            type,
            label: type || 'Unknown Block',
            badge: 'Block',
            description: '',
        }
    );
}

export function getBlockSummary(block) {
    if (!block || !block.data) return '';
    const d = block.data;
    if (d.title_en) return stripTags(d.title_en);
    if (d.title_id) return stripTags(d.title_id);
    if (d.section_title_en) return stripTags(d.section_title_en);
    if (d.section_title_id) return stripTags(d.section_title_id);
    if (block.type === 'tab_switcher' && Array.isArray(d.tabs)) {
        const names = d.tabs
            .map((t) => {
                const label = t.label_en || t.id;
                const count = Array.isArray(t.blocks) ? t.blocks.length : 0;
                return label ? `${label} (${count})` : '';
            })
            .filter(Boolean);
        return names.length ? `Tabs: ${names.join(', ')}` : 'No tabs yet';
    }
    if (Array.isArray(d.items)) {
        return `${d.items.length} item(s)`;
    }
    return block.id || '';
}

export function stripTags(html) {
    if (!html || typeof html !== 'string') return '';
    return html.replace(/<[^>]*>/g, ' ').replace(/\s+/g, ' ').trim();
}

export function normalizeBlocks(raw) {
    let parsed = raw;
    if (typeof raw === 'string') {
        const trimmed = raw.trim();
        if (!trimmed) return [];
        try {
            parsed = JSON.parse(trimmed);
        } catch (e) {
            return [];
        }
    }
    if (!Array.isArray(parsed)) return [];
    return parsed.map((block) => normalizeSingleBlock(block));
}

function normalizeSingleBlock(block) {
    const type = block && block.type ? block.type : 'hero_banner';
    const defaults = createDefaultData(type);
    const mergedData = Object.assign({}, defaults, (block && block.data) || {});

    if (type === 'two_column_definition') {
        mergedData.paragraphs_en = Array.isArray(mergedData.paragraphs_en) ? [...mergedData.paragraphs_en] : [];
        mergedData.paragraphs_id = Array.isArray(mergedData.paragraphs_id) ? [...mergedData.paragraphs_id] : [];
    } else if (type === 'aster_highlight_card') {
        const fallbackProducts = Array.isArray(mergedData.products) ? [...mergedData.products] : [];
        mergedData.products_en =
            Array.isArray(mergedData.products_en) && mergedData.products_en.length > 0
                ? [...mergedData.products_en]
                : [...fallbackProducts];
        mergedData.products_id =
            Array.isArray(mergedData.products_id) && mergedData.products_id.length > 0
                ? [...mergedData.products_id]
                : [...fallbackProducts];
        mergedData.products = [...mergedData.products_en];
    } else if (type === 'tab_switcher') {
        mergedData.tabs = Array.isArray(mergedData.tabs)
            ? mergedData.tabs.map((tab) => ({
                  id: tab.id || generateBlockId('tab'),
                  label_en: tab.label_en || '',
                  label_id: tab.label_id || '',
                  blocks: Array.isArray(tab.blocks) ? tab.blocks.map((b) => normalizeSingleBlock(b)) : [],
              }))
            : [];
    } else if (type === 'production_flow') {
        mergedData.show_diagram = mergedData.show_diagram !== false;
    } else if (type === 'production_flow_diagram') {
        mergedData.show_legend = mergedData.show_legend !== false;
    } else if (Array.isArray(defaults.items)) {
        mergedData.items = Array.isArray(mergedData.items)
            ? mergedData.items.map((item) => {
                  const copy = { ...item };
                  if ((type === 'product_grid' || type === 'facilities_grid') && copy.title) {
                      if (!copy.title_en) copy.title_en = copy.title;
                      if (!copy.title_id) copy.title_id = copy.title;
                  }
                  return copy;
              })
            : [];
    }

    return {
        id: (block && block.id) || generateBlockId(type),
        type,
        data: mergedData,
    };
}

export function cloneBlockWithNewIds(block) {
    const copy = JSON.parse(JSON.stringify(block));
    copy.id = generateBlockId(copy.type);
    if (copy.type === 'tab_switcher' && copy.data && Array.isArray(copy.data.tabs)) {
        copy.data.tabs = copy.data.tabs.map((tab) => ({
            ...tab,
            blocks: Array.isArray(tab.blocks) ? tab.blocks.map((b) => cloneBlockWithNewIds(b)) : [],
        }));
    }
    return copy;
}
