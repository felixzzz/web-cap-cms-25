<?php

namespace Database\Seeders;

use App\Domains\Post\Models\Post;
use App\Domains\Post\Models\PostMeta;
use Illuminate\Database\Seeder;

class OurBusinessV2Seeder extends Seeder
{
    /**
     * Canonical page definitions for Our Business V2 (Overview + 4 Subcategories).
     */
    public function pagesData(): array
    {
        return [
            [
                'slug' => 'our-business-v2',
                'title' => 'Our Business V2 - Overview',
                'title_en' => 'Our Business V2 - Overview',
                'site_url' => '/our-business',
                'seo' => [
                    'meta_title_en' => 'Our Business Solutions | Chandra Asri',
                    'meta_title_id' => 'Solusi Bisnis Kami | Chandra Asri Group',
                    'meta_desc_en' => 'Explore Chandra Asri Group business solutions across Energy & Chemicals, Integrated Infrastructure, Mobility Solutions, and Shared Services.',
                    'meta_desc_id' => 'Jelajahi solusi bisnis Chandra Asri Group yang mencakup Daya & Bahan Kimia, Infrastruktur Terintegrasi, Solusi Mobilitas, dan Layanan Bersama.',
                ],
                'blocks' => $this->overviewBlocks(),
            ],
            [
                'slug' => 'our-business-v2-energy-and-chemicals',
                'title' => 'Energy & Chemicals Solutions',
                'title_en' => 'Energy & Chemicals Solutions',
                'site_url' => '/our-business/energy-and-chemicals',
                'seo' => [
                    'meta_title_en' => 'Energy & Chemicals Solutions | Chandra Asri',
                    'meta_title_id' => 'Solusi Daya & Bahan Kimia | Chandra Asri Group',
                    'meta_desc_en' => 'A world-class integrated energy & chemicals complex across Indonesia and Singapore.',
                    'meta_desc_id' => 'Kompleks daya & bahan kimia terintegrasi kelas dunia di Indonesia dan Singapura.',
                ],
                'blocks' => $this->energyAndChemicalsBlocks(),
            ],
            [
                'slug' => 'our-business-v2-infrastructure',
                'title' => 'Integrated Infrastructure',
                'title_en' => 'Integrated Infrastructure',
                'site_url' => '/our-business/infrastructure',
                'seo' => [
                    'meta_title_en' => 'Infrastructure Solutions | Chandra Asri',
                    'meta_title_id' => 'Solusi Infrastruktur | Chandra Asri Group',
                    'meta_desc_en' => 'Integrated infrastructure services across Power, Water, Ports & Storage, and Logistics through PT Chandra Daya Investasi Tbk (CDI).',
                    'meta_desc_id' => 'Layanan infrastruktur terpadu di sektor Daya, Air, Pelabuhan & Tempat Penyimpanan, dan Logistik melalui PT Chandra Daya Investasi Tbk (CDI).',
                ],
                'blocks' => $this->infrastructureBlocks(),
            ],
            [
                'slug' => 'our-business-v2-mobility-solutions',
                'title' => 'Mobility Solutions',
                'title_en' => 'Mobility Solutions',
                'site_url' => '/our-business/mobility-solutions',
                'seo' => [
                    'meta_title_en' => 'Mobility Solutions | Chandra Asri',
                    'meta_title_id' => 'Solusi Mobilitas | Chandra Asri Group',
                    'meta_desc_en' => 'Driving connectivity through effective mobility solutions across fuel retail, aviation fuels, and automotive mobility.',
                    'meta_desc_id' => 'Mendorong konektivitas melalui solusi mobilitas yang efektif di ritel bahan bakar, bahan bakar penerbangan, dan mobilitas otomotif.',
                ],
                'blocks' => $this->mobilityBlocks(),
            ],
            [
                'slug' => 'our-business-v2-shared-service',
                'title' => 'Shared Service',
                'title_en' => 'Shared Service',
                'site_url' => '/our-business/shared-service',
                'seo' => [
                    'meta_title_en' => 'Shared Service | Chandra Asri',
                    'meta_title_id' => 'Layanan Bersama | Chandra Asri Group',
                    'meta_desc_en' => 'PT Chandra Asri Sentral Solusi (CASS) empowering Chandra Asri Group growth through integrated corporate back-office solutions.',
                    'meta_desc_id' => 'PT Chandra Asri Sentral Solusi (CASS) memberdayakan pertumbuhan Chandra Asri Group melalui solusi corporate back-office yang terintegrasi.',
                ],
                'blocks' => $this->sharedServiceBlocks(),
            ],
        ];
    }

    /**
     * Seed the component-based Our Business V2 pages (Overview + 4 Subcategories).
     */
    public function run(): void
    {
        foreach ($this->pagesData() as $pageData) {
            $post = Post::updateOrCreate(
                [
                    'slug' => $pageData['slug'],
                    'type' => Post::TYPE_PAGE,
                ],
                [
                    'title' => $pageData['title'],
                    'title_en' => $pageData['title_en'],
                    'slug_en' => $pageData['slug'],
                    'site_url' => $pageData['site_url'],
                    'status' => 'publish',
                    'published_at' => now(),
                ]
            );
            $post->template = 'component_page';
            $post->save();
            $post->updateMeta('template', 'component_page');

            PostMeta::updateOrCreate(
                [
                    'post_id' => $post->id,
                    'section' => 'page_blocks',
                    'key' => 'blocks',
                ],
                [
                    'type' => 'textarea',
                    'value' => json_encode($pageData['blocks'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
                ]
            );

            foreach ($pageData['seo'] as $key => $value) {
                PostMeta::updateOrCreate(
                    [
                        'post_id' => $post->id,
                        'section' => 'seo_meta',
                        'key' => $key,
                    ],
                    [
                        'type' => 'text',
                        'value' => $value,
                    ]
                );
            }
        }
    }

    private function overviewBlocks(): array
    {
        return [
            [
                'id' => 'overview-hero',
                'type' => 'hero_banner',
                'data' => [
                    'eyebrow_en' => 'OVERVIEW',
                    'eyebrow_id' => 'IKHTISAR',
                    'title_en' => 'Our Business Solutions are Used in a Wide Range of Industries in Southeast Asia',
                    'title_id' => 'Solusi Bisnis Kami Digunakan dalam Berbagai Industri di Asia Tenggara',
                    'background_image' => '/images/our-business-v2/overview-hero.jpg',
                    'alt_en' => 'Chandra Asri Group industrial operations',
                    'alt_id' => 'Operasional industri Chandra Asri Group',
                ],
            ],
            [
                'id' => 'overview-definition',
                'type' => 'two_column_definition',
                'data' => [
                    'title_en' => 'All-in-one solution to grow your business',
                    'title_id' => 'Solusi lengkap untuk mengembangkan bisnis Anda',
                    'paragraphs_en' => [
                        'Chandra Asri Group is a leading industrial company in Southeast Asia, spanning three strategic pillars: <strong>Energy & Chemicals</strong>, <strong>Integrated Infrastructure</strong>, and <strong>Mobility Solutions</strong>.',
                        'Since its establishment in 1992, the Group has built a strong track record as a trusted Growth Partner, with businesses and assets across Indonesia and Singapore, and an expanding presence into Malaysia.',
                        'The Group’s Singapore based activities are principally undertaken through Aster Chemicals & Energy ("Aster"), a Chandra Asri led joint venture with Glencore.',
                    ],
                    'paragraphs_id' => [
                        'Chandra Asri Group adalah perusahaan industri yang terkemuka di Asia Tenggara, yang mencakup 3 pilar strategis: <strong>Daya & Bahan Kimia</strong>, <strong>Infrastruktur Terintegrasi</strong>, dan <strong>Solusi Mobilitas</strong>.',
                        'Sejak pendiriannya pada 1992, Grup ini telah membangun catatan kinerja yang kuat sebagai Growth Partner yang dapat dipercaya dengan bisnis dan aset tersebar di Indonesia dan Singapura, serta ekspansi di Malaysia.',
                        'Aktivitas Grup di Singapura secara utama dilakukan oleh Aster Chemicals & Energy ("Aster"), sebuah joint venture Chandra Asri dengan Glencore.',
                    ],
                ],
            ],
            [
                'id' => 'overview-core-pillars',
                'type' => 'pillar_section',
                'data' => [
                    'section_title_en' => 'Our Core Business Pillars',
                    'section_title_id' => 'Bisnis Pilar Utama Kami',
                    'items' => [
                        [
                            'id' => 'energy-chemicals',
                            'nav_label_en' => 'Energy & Chemicals',
                            'nav_label_id' => 'Daya & Bahan Kimia',
                            'badge_label_en' => 'Chandra Asri Energy & Chemicals',
                            'badge_label_id' => 'Chandra Asri Daya & Bahan Kimia',
                            'banner_image' => '/images/our-business-v2/pillar-energy-chemicals.jpg',
                            'cta_label_en' => 'View Energy & Chemicals detail',
                            'cta_label_id' => 'Lihat Detail Daya & Bahan Kimia',
                            'cta_url' => '/our-business/energy-and-chemicals',
                            'description_en' => '<strong>Energy & Chemicals</strong> is anchored by integrated operations in Indonesia and Singapore. These include a 0.9 million metric ton naphtha cracker in Cilegon, a refinery with a capacity of more than 300,000 barrels per day and a 1.1 million metric ton naphtha cracker on Bukom Island, and 2.5 million metric tons of downstream chemical assets on Jurong Island. The Group is also expanding its chemicals portfolio through Chandra Asri Alkali ("CAA"), which is developing a world scale Chlor-alkali and ethylene dichloride complex in Cilegon.',
                            'description_id' => '<strong>Daya & Bahan Kimia</strong> ditopang oleh operasional yang terintegrasi di Indonesia dan Singapura. Ini mencakup naphtha cracker 0,9 juta metrik ton di Cilegon, sebuah kilang minyak dengan kapasitas lebih dari 300.000 barel per hari dan naphtha cracker 1,1 juta metrik ton di Bukom Island, serta 2,5 juta metrik ton aset kimia hilir di Jurong Island. Chandra Asri Group juga sedang mengekspansi portofolio kimia melalui Chandra Asri Alkali ("CAA"), yang sedang mengembangkan kompleks Chlor-alkali dan etilena diklorida berskala dunia di Cilegon.',
                        ],
                        [
                            'id' => 'integrated-infrastructure',
                            'nav_label_en' => 'Integrated Infrastructure',
                            'nav_label_id' => 'Infrastruktur Terintegrasi',
                            'badge_label_en' => 'Chandra Asri Integrated Infrastructure',
                            'badge_label_id' => 'Chandra Asri Infrastruktur Terintegrasi',
                            'banner_image' => '/images/our-business-v2/pillar-infrastructure.jpg',
                            'cta_label_en' => 'View Integrated Infrastructure detail',
                            'cta_label_id' => 'Lihat Detail Infrastruktur Terintegrasi',
                            'cta_url' => '/our-business/infrastructure',
                            'description_en' => '<strong>Integrated Infrastructure</strong> comprises four core areas: Energy, Water, Port & Storage, and Logistics, providing essential services that support industrial activity and regional connectivity. These businesses are held under Chandra Daya Investasi ("CDI"), the Group’s listed infrastructure holding company.',
                            'description_id' => '<strong>Infrastruktur Terintegrasi</strong> terdiri dari 4 bidang inti: Daya, Air, Pelabuhan dan Tempat Penyimpanan, serta Logistik yang menyediakan layanan-layanan penting yang mendukung aktivitas dan konektivitas regional. Bisnis-bisnis ini dipegang oleh Chandra Daya Investasi ("CDI"), perusahaan induk infrastruktur tercatat dari Grup ini.',
                        ],
                        [
                            'id' => 'mobility-solutions',
                            'nav_label_en' => 'Mobility Solutions',
                            'nav_label_id' => 'Solusi Mobilitas',
                            'badge_label_en' => 'Chandra Asri Mobility Solutions',
                            'badge_label_id' => 'Chandra Asri Solusi Mobilitas',
                            'banner_image' => '/images/our-business-v2/pillar-mobility.jpg',
                            'cta_label_en' => 'View Mobility Solutions detail',
                            'cta_label_id' => 'Lihat Detail Solusi Mobilitas',
                            'cta_url' => '/our-business/mobility-solutions',
                            'description_en' => '<strong>Mobility Solutions</strong> connects the Group with consumers across the transportation value chain, encompassing Singapore’s Esso retail fuel network, aviation fuels and infrastructure, and automotive mobility, including the proposed acquisition of Cycle & Carriage’s businesses in Singapore and Malaysia.',
                            'description_id' => '<strong>Solusi Mobilitas</strong> menghubungkan Grup ini dengan konsumen di rantai nilai transportasi yang mencakup jaringan ritel bahan bakar Esso Singapura, bahan bakar dan infrastruktur penerbangan, serta mobilitas otomotif, termasuk rencana akuisisi bisnis Cycle & Carriage di Singapura dan Malaysia.',
                        ],
                    ],
                ],
            ],
            [
                'id' => 'overview-wider-business',
                'type' => 'pillar_section',
                'data' => [
                    'section_title_en' => 'Our Wider Business',
                    'section_title_id' => 'Bisnis Kami yang Lebih Luas',
                    'items' => [
                        [
                            'id' => 'shared-service',
                            'nav_label_en' => 'Shared Service',
                            'nav_label_id' => 'Layanan Bersama',
                            'badge_label_en' => 'Chandra Asri Shared Service',
                            'badge_label_id' => 'Chandra Asri Layanan Bersama',
                            'banner_image' => '/images/our-business-v2/pillar-shared-service.jpg',
                            'cta_label_en' => 'View Shared Service detail',
                            'cta_label_id' => 'Lihat Detail Layanan Bersama',
                            'cta_url' => '/our-business/shared-service',
                            'description_en' => '<strong>Shared Services</strong> from PT Chandra Asri Sentral Solusi (CASS) is PT Chandra Asri Pacific Tbk (Chandra Asri Group) expanded and diversified business portfolio. Established formerly known as PT Chandra Asri Konsultasi (CAK), and began its first operations in 2025 as the Shared Service Center (SSC) for Aster Chemicals and Energy Pte. Ltd.<br/><br/>CASS continues its expansion by managing administrative operations for Chandra Asri Group’s assets in Singapore, while preparing to broaden its service portfolio and support more entities across the Group.',
                            'description_id' => '<strong>Layanan Bersama</strong> dari PT Chandra Asri Sentral Solusi (CASS) merupakan perluasan dan diversifikasi portofolio bisnis PT Chandra Asri Pacific Tbk (Chandra Asri Group). Sebelumnya dikenal sebagai PT Chandra Asri Konsultasi (CAK), CASS mulai beroperasi pertama kalinya pada 2025 sebagai Shared Service Center (SSC) untuk Aster Chemicals and Energy Pte. Ltd.<br/><br/>Ekspansi CASS dilanjutkan dengan mengelola kegiatan operasional administratif untuk aset Chandra Asri Group di Singapura, pada saat yang sama memperluas portofolio jasa dan mendukung lebih banyak lagi entitas di dalam Grup.',
                        ],
                    ],
                ],
            ],
            [
                'id' => 'overview-cta',
                'type' => 'cta_banner',
                'data' => [
                    'brand' => 'chandra-asri',
                    'title_en' => "Let’s Build What’s Next, Together",
                    'title_id' => 'Mari Bangun Masa Depan Bersama-sama',
                    'description_en' => 'Explore how Chandra Asri Group’s solutions across Energy & Chemicals, Integrated Infrastructure, and Mobility Solutions can help create new possibilities for your business.',
                    'description_id' => 'Eksplorasi bagaimana solusi Chandra Asri Group di sektor Daya & Bahan Kimia, Infrastruktur Terintegrasi, dan Solusi Mobilitas dapat membantu menciptakan peluang untuk bisnis Anda.',
                    'cta_label_en' => 'Contact Us',
                    'cta_label_id' => 'Hubungi Kami',
                    'cta_url' => '/contact-us',
                    'background_image' => '/images/our-business-v2/cta-bg.jpg',
                ],
            ],
        ];
    }

    private function energyAndChemicalsBlocks(): array
    {
        $asterProductsEn = [
            'Butadiene',
            'Di-Ethylene Glycols',
            'Ethoxylates',
            'Ethylene',
            'High Density Polyethylene (HDPE)',
            'High-Purity EO',
            'Mono-Ethylene Glycol',
            'Polyols',
            'Propylenes',
            'Raffinate-1',
            'Di-Propylene Glycol',
            'Propylene Glycol (Industrial Grade)',
            'Propylene Glycol (US Pharmacopeia)',
            'Propylene Oxide',
        ];

        $asterProductsId = [
            'Butadiena',
            'Dietilena Glikol',
            'Etoksilat',
            'Etilena',
            'Polietilena Berdensitas Tinggi (HDPE)',
            'EO Kemurnian Tinggi',
            'Monoetilena Glikol',
            'Poliol',
            'Propilena',
            'Raffinate-1',
            'Dipropilena Glikol',
            'Propilena Glikol (Industrial Grade)',
            'Propilena Glikol (US Pharmacopeia)',
            'Propilena Oksida',
        ];

        return [
            [
                'id' => 'ec-hero',
                'type' => 'hero_banner',
                'data' => [
                    'title_en' => 'Energy & Chemicals Solutions with Top Quality Processing',
                    'title_id' => 'Solusi Daya dan Kimia dengan Pemrosesan Kualitas Terbaik',
                    'background_image' => '/images/our-business-v2/ec-hero.jpg',
                    'alt_en' => 'Energy and Chemicals laboratory operations',
                    'alt_id' => 'Operasional laboratorium Daya dan Bahan Kimia',
                ],
            ],
            [
                'id' => 'ec-definition',
                'type' => 'two_column_definition',
                'data' => [
                    'title_en' => 'A world-class integrated energy & chemicals complex to meet your needs',
                    'title_id' => 'Kompleks daya & bahan kimia terintegrasi kelas dunia yang memenuhi kebutuhan Anda',
                    'paragraphs_en' => [
                        'Chandra Asri Group is a leading industrial company in Southeast Asia, operating the largest integrated petrochemical complex in Indonesia. We continue to grow organically through projects like the CA-EDC plant, which supports the EV ecosystem and key industries by producing caustic soda and ethylene dichloride.',
                        'As part of our regional expansion, together with Glencore, we acquired Shell Singapore Pte. Ltd. through our joint venture, CAPGC Pte. Ltd. The newly named Aster Chemicals and Energy Pte. Ltd. operates integrated facilities in Bukom and Jurong Island, including a refinery and an ethylene cracker unit.',
                        'Our operations are supported by a skilled team, on-site jetty, and tank farm, enabling efficient storage and logistics that enhance overall production reliability.',
                    ],
                    'paragraphs_id' => [
                        'Chandra Asri Group adalah perusahaan industri terkemuka di Asia Tenggara yang mengoperasikan kompleks petrokimia terintegrasi terbesar di Indonesia. Kami terus bertumbuh secara organik melalui proyek seperti pabrik CA-EDC yang mendukung ekosistem EV dan industri-industri utama yang memproduksi soda api dan etilena diklorida.',
                        'Sebagai bagian dari ekspansi regional kami bersama dengan Glencore, kami telah mengakuisisi Shell Singapore Pte. Ltd. melalui joint venture CAPGC Pte. Ltd. Dengan nama baru, Aster Chemicals and Energy Pte. Ltd. mengoperasikan fasilitas terintegrasi di Bukom dan Jurong Island, fasilitas ini sudah termasuk sebuah kilang minyak dan unit ethylene cracker.',
                        'Kegiatan operasional kami didukung oleh tim terlatih, on-site jetty, dan tank farm yang memungkinkan penyimpanan dan logistik yang efisien serta meningkatkan reliabilitas produksi.',
                    ],
                ],
            ],
            [
                'id' => 'ec-tabs',
                'type' => 'tab_switcher',
                'data' => [
                    'default_tab' => 'chemicals',
                    'tabs' => [
                        [
                            'id' => 'energy',
                            'label_en' => 'Energy',
                            'label_id' => 'Daya',
                            'blocks' => [
                                [
                                    'id' => 'energy-journey',
                                    'type' => 'two_column_definition',
                                    'data' => [
                                        'title_en' => 'Our Journey',
                                        'title_id' => 'Perjalanan Kami',
                                        'paragraphs_en' => [
                                            '<strong>In 2025</strong>, Chandra Asri Group and Glencore officially acquired the Shell Energy and Chemicals Park (SECP) in Singapore. This acquisition was carried out through CAPGC Pte. Ltd., a joint venture predominantly owned and operated by Chandra Asri Group, with Glencore holding a minority stake.',
                                            'Aster’s integrated facilities are located across two sites: Bukom and Jurong Island. The energy business is operated at Aster Bukom, which houses a refinery with a capacity of 237,000 barrels per day and an ethylene cracker unit with a capacity of 1.1 million tons per annum.',
                                        ],
                                        'paragraphs_id' => [
                                            '<strong>Pada tahun 2025</strong>, Chandra Asri Group dan Glencore mengakuisisi Shell Energy and Chemicals Park (SECP) di Singapura secara resmi. Akuisisi ini dilaksanakan melalui CAPGC Pte. Ltd., sebuah joint venture yang mayoritasnya dimiliki dan dioperasikan oleh Chandra Asri Group dengan Glencore memegang kepemilikan saham minoritas.',
                                            'Fasilitas terintegrasi Aster berlokasi di dua tempat: Bukom dan Jurong Island. Bisnis energi ini beroperasi di Aster Bukom yang mempunyai kilang minyak dengan kapasitas 237.000 barel per hari dan sebuah unit ethylene cracker dengan kapasitas 1,1 juta ton per tahun.',
                                        ],
                                    ],
                                ],
                                [
                                    'id' => 'energy-aster-solution',
                                    'type' => 'zigzag_feature_list',
                                    'data' => [
                                        'title_en' => 'Aster Energy Solution',
                                        'title_id' => 'Solusi Daya Aster',
                                        'items' => [
                                            [
                                                'title_en' => '',
                                                'title_id' => '',
                                                'image' => '/images/our-business-v2/aster-energy-solar.jpg',
                                                'image_position' => 'left',
                                                'description_en' => 'Aster Energy is transforming the energy landscape in Singapore and the region through solar innovation and sustainable solutions to empower communities and accelerate the energy transition in support of Singapore’s sustainability 2030 goals.<br/><br/>Our solar solutions are used across our manufacturing sites and are designed to meet the unique energy demands of the manufacturing sector, enabling more efficient operations for a cleaner, low-carbon future.',
                                                'description_id' => 'Aster Energy mentransformasi lanskap daya dan energi di Singapura serta kawasan sekitarnya melalui inovasi tenaga surya dan solusi berkelanjutan untuk memberdayakan masyarakat serta mempercepat transisi energi dalam mendukung target keberlanjutan Singapura 2030.<br/><br/>Solusi tenaga surya kami digunakan di seluruh lokasi manufaktur kami dan dirancang untuk memenuhi kebutuhan daya unik sektor manufaktur, memungkinkan operasional yang lebih efisien demi masa depan yang lebih bersih dan rendah karbon.',
                                            ],
                                        ],
                                    ],
                                ],
                                [
                                    'id' => 'energy-cta',
                                    'type' => 'cta_banner',
                                    'data' => [
                                        'brand' => 'aster',
                                        'title_en' => "Let’s Build What’s Next, Together",
                                        'title_id' => 'Mari Bangun Masa Depan Bersama-sama',
                                        'description_en' => 'Explore how Chandra Asri Group’s solutions across Energy & Chemicals, Integrated Infrastructure, and Mobility Solutions can help create new possibilities for your business.',
                                        'description_id' => 'Eksplorasi bagaimana solusi Chandra Asri Group di sektor Daya & Bahan Kimia, Infrastruktur Terintegrasi, dan Solusi Mobilitas dapat membantu menciptakan peluang untuk bisnis Anda.',
                                        'cta_label_en' => 'Contact Us',
                                        'cta_label_id' => 'Hubungi Kami',
                                        'cta_url' => '/contact-us',
                                        'background_image' => '/images/our-business-v2/cta-bg.jpg',
                                    ],
                                ],
                            ],
                        ],
                        [
                            'id' => 'chemicals',
                            'label_en' => 'Chemicals',
                            'label_id' => 'Bahan Kimia',
                            'blocks' => [
                                [
                                    'id' => 'chem-intro',
                                    'type' => 'two_column_definition',
                                    'data' => [
                                        'title_en' => 'Our Chemical Solution Products',
                                        'title_id' => 'Solusi Produk Kimia Kami',
                                        'paragraphs_en' => [
                                            'As a leading Energy and Chemicals solutions provider in Southeast Asia, Chandra Asri Group operates world-class chemical manufacturing facilities in <strong>Indonesia</strong> and through its subsidiary, Aster, in <strong>Singapore</strong>.',
                                        ],
                                        'paragraphs_id' => [
                                            'Sebagai penyedia solusi daya dan bahan kimia terkemuka di Asia Tenggara, Chandra Asri Group mengoperasikan fasilitas manufaktur bahan kimia kelas dunia di <strong>Indonesia</strong> dan melalui anak perusahaan Aster di <strong>Singapura</strong>.',
                                        ],
                                    ],
                                ],
                                [
                                    'id' => 'chem-product-grid',
                                    'type' => 'product_grid',
                                    'data' => [
                                        'title_en' => "Chandra Asri Group's Chemical Solution Products",
                                        'title_id' => 'Solusi Produk Kimia Chandra Asri Group',
                                        'items' => [
                                            [
                                                'title' => 'Olefins',
                                                'title_en' => 'Olefins',
                                                'title_id' => 'Olefin',
                                                'subtitle_en' => 'Building block chemicals for downstream products.',
                                                'subtitle_id' => 'Bahan kimia dasar untuk produk hilir.',
                                                'image' => '/images/our-business-v2/prod-olefins.jpg',
                                                'cta_label_en' => 'View Details',
                                                'cta_label_id' => 'Lihat Detail',
                                                'cta_url' => '/our-business/chemical-solutions',
                                            ],
                                            [
                                                'title' => 'Polyolefins',
                                                'title_en' => 'Polyolefins',
                                                'title_id' => 'Polyolefin',
                                                'subtitle_en' => 'Broad range of Polyethylene and Polypropylene.',
                                                'subtitle_id' => 'Beragam Polietilena dan Polipropilena.',
                                                'image' => '/images/our-business-v2/prod-polyolefins.jpg',
                                                'cta_label_en' => 'View Details',
                                                'cta_label_id' => 'Lihat Detail',
                                                'cta_url' => '/our-business/chemical-solutions',
                                            ],
                                            [
                                                'title' => 'Styrene Monomer',
                                                'title_en' => 'Styrene Monomer',
                                                'title_id' => 'Monomer Stirena',
                                                'subtitle_en' => 'Materials for downstream polymer production.',
                                                'subtitle_id' => 'Bahan kimia dasar untuk produksi polimer hilir.',
                                                'image' => '/images/our-business-v2/prod-styrene.jpg',
                                                'cta_label_en' => 'View Details',
                                                'cta_label_id' => 'Lihat Detail',
                                                'cta_url' => '/our-business/chemical-solutions',
                                            ],
                                            [
                                                'title' => 'Butadiene',
                                                'title_en' => 'Butadiene',
                                                'title_id' => 'Butadiene',
                                                'subtitle_en' => 'Commercially viable raw material for synthetic rubber.',
                                                'subtitle_id' => 'Bahan baku yang layak secara komersial untuk karet sintetis.',
                                                'image' => '/images/our-business-v2/prod-butadiene.jpg',
                                                'cta_label_en' => 'View Details',
                                                'cta_label_id' => 'Lihat Detail',
                                                'cta_url' => '/our-business/chemical-solutions',
                                            ],
                                            [
                                                'title' => 'MTBE',
                                                'title_en' => 'MTBE',
                                                'title_id' => 'MTBE',
                                                'subtitle_en' => 'Octane enhancer in gasoline blending.',
                                                'subtitle_id' => 'Peningkat oktan dalam pencampuran bensin.',
                                                'image' => '/images/our-business-v2/prod-mtbe.jpg',
                                                'cta_label_en' => 'View Details',
                                                'cta_label_id' => 'Lihat Detail',
                                                'cta_url' => '/our-business/chemical-solutions',
                                            ],
                                            [
                                                'title' => 'Chlor Alkali',
                                                'title_en' => 'Chlor Alkali',
                                                'title_id' => 'Chlor Alkali',
                                                'subtitle_en' => 'Produces hydrogen, sodium hypochlorite, and caustic soda.',
                                                'subtitle_id' => 'Memproduksi hidrogen, natrium hipoklorit, dan soda api.',
                                                'image' => '/images/our-business-v2/prod-chlor-alkali.jpg',
                                                'cta_label_en' => 'View Details',
                                                'cta_label_id' => 'Lihat Detail',
                                                'cta_url' => '/our-business/chemical-solutions',
                                            ],
                                            [
                                                'title' => 'Ethylene Dichloride',
                                                'title_en' => 'Ethylene Dichloride',
                                                'title_id' => 'Etilen Diklorida',
                                                'subtitle_en' => 'Chlorine-based chemical used to produce PVC.',
                                                'subtitle_id' => 'Kimia berbahan dasar klorin yang digunakan untuk memproduksi PVC.',
                                                'image' => '/images/our-business-v2/prod-edc.jpg',
                                                'cta_label_en' => 'View Details',
                                                'cta_label_id' => 'Lihat Detail',
                                                'cta_url' => '/our-business/chemical-solutions',
                                            ],
                                            [
                                                'title' => 'Industrial Packaging',
                                                'title_en' => 'Industrial Packaging',
                                                'title_id' => 'Kemasan Industri',
                                                'subtitle_en' => 'Sustainable film solutions engineered for high-performance packaging.',
                                                'subtitle_id' => 'Solusi film berkelanjutan yang dirancang secara teknis untuk kemasan dengan performa tinggi.',
                                                'image' => '/images/our-business-v2/prod-packaging.jpg',
                                                'cta_label_en' => 'View Details',
                                                'cta_label_id' => 'Lihat Detail',
                                                'cta_url' => '/our-business/chemical-solutions',
                                            ],
                                        ],
                                    ],
                                ],
                                [
                                    'id' => 'chem-aster-card',
                                    'type' => 'aster_highlight_card',
                                    'data' => [
                                        'brand' => 'aster',
                                        'title_en' => "Aster's Chemical Solution Products",
                                        'title_id' => 'Solusi Produk Kimia Aster',
                                        'description_en' => 'As part of Chandra Asri Group, Aster operates facilities on Bukom and Jurong Island in Singapore for integrated refining and petrochemical production.<br/><br/>Aster Bukom focuses on refining and ethylene production, while Aster Jurong Island manufactures key chemicals.',
                                        'description_id' => 'Sebagai bagian dari Chandra Asri Group, Aster mengoperasikan fasilitas di Bukom dan Jurong Island di Singapura untuk pengilangan dan produksi petrokimia terintegrasi.<br/><br/>Aster Bukom berfokus dalam pengilangan dan produksi etilena, sedangkan Aster Jurong Island memanufaktur bahan kimia utama.',
                                        'cta_label_en' => 'Learn our Products',
                                        'cta_label_id' => 'Pelajari Produk Kami',
                                        'cta_url' => 'https://www.aster.com.sg',
                                        'products' => $asterProductsEn,
                                        'products_en' => $asterProductsEn,
                                        'products_id' => $asterProductsId,
                                    ],
                                ],
                                [
                                    'id' => 'chem-production-flow',
                                    'type' => 'production_flow',
                                    'data' => [
                                        'title_en' => 'Explore Our Production Flow',
                                        'title_id' => 'Jelajahi Alur Produksi Kami',
                                        'description_en' => 'We pride ourselves on a meticulously designed production chemical flow that ensures precision, reliability, and optimal performance at every stage. Dive into the heart of our process to discover how we turn raw materials into high-quality products seamlessly.',
                                        'description_id' => 'Kami bangga dengan alur produksi bahan kimia yang dirancang dengan cermat untuk menjamin presisi, reliabilitas, dan performa yang optimal dalam setiap tahapan. Lihat detail proses kami untuk mengetahui lebih lanjut bagaimana kami mengubah bahan baku menjadi produk berkualitas tinggi.',
                                        'show_diagram' => true,
                                        'interactive_slug' => 'chemical-production-flow',
                                    ],
                                ],
                                [
                                    'id' => 'chem-facilities',
                                    'type' => 'facilities_grid',
                                    'data' => [
                                        'title_en' => 'Chemical Solution Facilities',
                                        'title_id' => 'Fasilitas Solusi Kimia',
                                        'items' => [
                                            [
                                                'title' => 'Olefins Plant',
                                                'title_en' => 'Olefins Plant',
                                                'title_id' => 'Pabrik Olefin',
                                                'description_en' => 'Indonesia’s sole naphtha cracker utilizing Lummus technology with world-scale Ethylene and Propylene capacity.',
                                                'description_id' => 'Naphtha Cracker satu-satunya di Indonesia yang menggunakan teknologi dari Lummus dengan kapasitas etilena dan propilena skala dunia.',
                                                'image' => '/images/our-business-v2/fac-olefins.jpg',
                                            ],
                                            [
                                                'title' => 'Polyethylene Plant',
                                                'title_en' => 'Polyethylene Plant',
                                                'title_id' => 'Pabrik Polietilena',
                                                'description_en' => 'High-capacity LLDPE and HDPE trains supporting flexible and rigid packaging applications.',
                                                'description_id' => 'Jalur produksi LLDPE dan HDPE dengan kapasitas tinggi yang mendukung aplikasi kemasan fleksibel dan kaku.',
                                                'image' => '/images/our-business-v2/fac-pe.jpg',
                                            ],
                                            [
                                                'title' => 'Polypropylene Plant',
                                                'title_en' => 'Polypropylene Plant',
                                                'title_id' => 'Pabrik Polipropilena',
                                                'description_en' => 'Three production lines delivering homopolymer, random copolymer, and impact copolymer grades.',
                                                'description_id' => 'Tiga jalur produksi yang menghasilkan homopolimer, kopolimer acak, dan tipe kopolimer tahan benturan.',
                                                'image' => '/images/our-business-v2/fac-pp.jpg',
                                            ],
                                            [
                                                'title' => 'Styrene Monomer Plant',
                                                'title_en' => 'Styrene Monomer Plant',
                                                'title_id' => 'Pabrik Monomer Stirena',
                                                'description_en' => 'Sole domestic producer of Styrene Monomer serving Indonesian manufacturing industries.',
                                                'description_id' => 'Produsen Monomer Stirena domestik satu-satunya yang melayani industri manufaktur Indonesia.',
                                                'image' => '/images/our-business-v2/fac-sm.jpg',
                                            ],
                                            [
                                                'title' => 'Butadiene Plant',
                                                'title_en' => 'Butadiene Plant',
                                                'title_id' => 'Pabrik Butadiena',
                                                'description_en' => 'Extractive distillation plant producing high-purity Butadiene and Raffinate-1.',
                                                'description_id' => 'Pabrik distilasi ekstraktif yang memproduksi Butadiena dengan kemurnian tinggi dan Raffinate-1.',
                                                'image' => '/images/our-business-v2/fac-butadiene.jpg',
                                            ],
                                            [
                                                'title' => 'Supporting Facilities',
                                                'title_en' => 'Supporting Facilities',
                                                'title_id' => 'Fasilitas Pendukung',
                                                'description_en' => 'On-site jetty, tank farm, power generation, water treatment, and firefighting infrastructure.',
                                                'description_id' => 'Infrastruktur on-site jetty, tank farm, pembangkit daya, pengolahan air, dan pemadam kebakaran terintegrasi.',
                                                'image' => '/images/our-business-v2/fac-supporting.jpg',
                                            ],
                                            [
                                                'title' => 'MTBE & B1 Plants',
                                                'title_en' => 'MTBE & B1 Plants',
                                                'title_id' => 'Pabrik MTBE & B1',
                                                'description_en' => 'Producing high-purity MTBE and Butene-1 supporting domestic fuel and polymer needs.',
                                                'description_id' => 'Memproduksi MTBE dan Butene-1 dengan kemurnian tinggi untuk mendukung kebutuhan bahan bakar dan polimer domestik.',
                                                'image' => '/images/our-business-v2/fac-mtbe.jpg',
                                            ],
                                            [
                                                'title' => 'Aster Jurong Island',
                                                'title_en' => 'Aster Jurong Island',
                                                'title_id' => 'Aster Jurong Island',
                                                'description_en' => 'Downstream chemical complex producing EO, MEG, Polyols, Propylene Oxide, and Ethoxylates.',
                                                'description_id' => 'Kompleks kimia hilir yang memproduksi EO, MEG, Poliol, Propilena Oksida, dan Etoksilat.',
                                                'image' => '/images/our-business-v2/fac-jurong.jpg',
                                            ],
                                        ],
                                    ],
                                ],
                                [
                                    'id' => 'chem-video',
                                    'type' => 'video_section',
                                    'data' => [
                                        'title_en' => "We are present in your everyday lives.\nWe are your Growth Partner.",
                                        'title_id' => "Kami hadir dalam keseharian Anda.\nKami adalah Growth Partner Anda.",
                                        'youtube_url' => 'https://www.youtube.com/embed/SEvwaaO7gy4',
                                    ],
                                ],
                                [
                                    'id' => 'chem-cta',
                                    'type' => 'cta_banner',
                                    'data' => [
                                        'brand' => 'chandra-asri',
                                        'title_en' => "Let’s Build What’s Next, Together",
                                        'title_id' => 'Mari Bangun Masa Depan Bersama-sama',
                                        'description_en' => 'Explore how Chandra Asri Group’s solutions across Energy & Chemicals, Integrated Infrastructure, and Mobility Solutions can help create new possibilities for your business.',
                                        'description_id' => 'Eksplorasi bagaimana solusi Chandra Asri Group di sektor Daya & Bahan Kimia, Infrastruktur Terintegrasi, dan Solusi Mobilitas dapat membantu menciptakan peluang untuk bisnis Anda.',
                                        'cta_label_en' => 'Contact Us',
                                        'cta_label_id' => 'Hubungi Kami',
                                        'cta_url' => '/contact-us',
                                        'background_image' => '/images/our-business-v2/cta-bg.jpg',
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ];
    }

    private function infrastructureBlocks(): array
    {
        return [
            [
                'id' => 'infra-hero',
                'type' => 'hero_banner',
                'data' => [
                    'title_en' => 'Infrastructure Solutions for Efficient Industrial Growth',
                    'title_id' => 'Solusi Infrastruktur untuk Pertumbuhan Industri yang Efisien',
                    'background_image' => '/images/our-business-v2/infra-hero.jpg',
                    'alt_en' => 'Infrastructure jetty and industrial operations',
                    'alt_id' => 'Dermaga infrastruktur dan operasional industri',
                ],
            ],
            [
                'id' => 'infra-definition',
                'type' => 'two_column_definition',
                'data' => [
                    'title_en' => 'Integrated services to support your business infrastructure',
                    'title_id' => 'Layanan terpadu untuk mendukung infrastruktur bisnis Anda',
                    'paragraphs_en' => [
                        'Our infrastructure businesses are managed by PT Chandra Daya Investasi Tbk (CDI), our listed infrastructure holding company which spans across four pillars: <strong>Power, Water, Ports & Storage,</strong> and <strong>Logistics</strong>. Our presence delivers essential services that support industrial activity and regional connectivity.',
                    ],
                    'paragraphs_id' => [
                        'Infrastruktur bisnis kami dikelola oleh PT Chandra Daya Investasi Tbk (CDI), perusahaan induk infrastruktur kami yang mencakup 4 pilar: <strong>Daya, Air, Pelabuhan & Tempat Penyimpanan,</strong> dan <strong>Logistik</strong>. Kehadiran kami menghadirkan layanan penting yang mendukung aktivitas industri dan konektivitas regional.',
                    ],
                ],
            ],
            [
                'id' => 'infra-pillars',
                'type' => 'zigzag_feature_list',
                'data' => [
                    'title_en' => 'Our Infrastructure Pillars',
                    'title_id' => 'Infrastruktur Pilar Kami',
                    'items' => [
                        [
                            'title_en' => 'Power',
                            'title_id' => 'Daya',
                            'image' => '/images/our-business-v2/infra-power.jpg',
                            'image_position' => 'left',
                            'cta_label_en' => 'View Power detail',
                            'cta_label_id' => 'Lihat Detail Daya',
                            'cta_url' => '/our-business/power-supply',
                            'description_en' => 'Our power business and operations are managed by PT Chandra Daya Investasi Tbk (CDI Group) and run by <strong>PT Krakatau Chandra Energi (KCE)</strong> which was acquired from PT Krakatau Sarana Infrastruktur in 2023.',
                            'description_id' => 'Bisnis daya dan operasional kami dikelola oleh PT Chandra Daya Investasi Tbk (CDI Group) dan dijalankan oleh <strong>PT Krakatau Chandra Energi (KCE)</strong> yang diakuisisi dari PT Krakatau Sarana Infrastruktur pada 2023.',
                        ],
                        [
                            'title_en' => 'Water',
                            'title_id' => 'Air',
                            'image' => '/images/our-business-v2/infra-water.jpg',
                            'image_position' => 'right',
                            'cta_label_en' => 'View Water detail',
                            'cta_label_id' => 'Lihat Detail Air',
                            'cta_url' => '/our-business/industrial-water',
                            'description_en' => 'Our water business and activities are managed by PT Chandra Daya Investasi Tbk (CDI Group) and handled by <strong>PT Krakatau Tirta Industri (KTI)</strong> where we hold a 49% stake.',
                            'description_id' => 'Bisnis dan aktivitas air kami dikelola oleh PT Chandra Daya Investasi Tbk (CDI Group) dan dijalankan oleh <strong>PT Krakatau Tirta Industri (KTI)</strong> di mana kami memegang 49% kepemilikan.',
                        ],
                        [
                            'title_en' => 'Ports & Storage',
                            'title_id' => 'Pelabuhan & Tempat Penyimpanan',
                            'image' => '/images/our-business-v2/infra-ports.jpg',
                            'image_position' => 'left',
                            'cta_label_en' => 'View Ports & Storage detail',
                            'cta_label_id' => 'Lihat Detail Pelabuhan & Tempat Penyimpanan',
                            'cta_url' => '/our-business/ports-and-storage',
                            'description_en' => 'Chandra Asri Group through PT Chandra Daya Investasi Tbk (CDI Group) provides ports and tank services for refined chemical and petroleum products through <strong>PT Chandra Pelabuhan Nusantara (CPN)</strong>, <strong>PT Chandra Samudera Port (CSP)</strong>, and <strong>PT Redeco Petrolin Utama (RPU)</strong>.',
                            'description_id' => 'Chandra Asri Group melalui PT Chandra Daya Investasi Tbk (CDI Group) menyediakan layanan pelabuhan dan tangki untuk produk bahan kimia olahan dan minyak bumi dengan <strong>PT Chandra Pelabuhan Nusantara (CPN)</strong>, <strong>PT Chandra Samudera Port (CSP)</strong>, dan <strong>PT Redeco Petrolin Utama (RPU)</strong>.',
                        ],
                        [
                            'title_en' => 'Logistics',
                            'title_id' => 'Logistik',
                            'image' => '/images/our-business-v2/infra-logistics.jpg',
                            'image_position' => 'right',
                            'cta_label_en' => 'View Logistics detail',
                            'cta_label_id' => 'Lihat Detail Logistik',
                            'cta_url' => '/our-business/logistics',
                            'description_en' => 'Chandra Asri Group through PT Chandra Daya Investasi Tbk (CDI Group) is pioneering shipping and warehousing logistics through <strong>PT Chandra Shipping International (CSI)</strong>, <strong>PT Chandra Cold Chain (CCC)</strong>, and <strong>PT SCG Barito Logistics (SBL)</strong>.',
                            'description_id' => 'Chandra Asri Group melalui PT Chandra Daya Investasi Tbk (CDI Group) sedang merintis bidang pengiriman dan pergudangan dengan <strong>PT Chandra Shipping International (CSI)</strong>, <strong>PT Chandra Cold Chain (CCC)</strong>, dan <strong>PT SCG Barito Logistics (SBL)</strong>.',
                        ],
                    ],
                ],
            ],
            [
                'id' => 'infra-cta',
                'type' => 'cta_banner',
                'data' => [
                    'brand' => 'cdi',
                    'title_en' => "Let’s Build What’s Next, Together",
                    'title_id' => 'Mari Bangun Masa Depan Bersama-sama',
                    'description_en' => 'Explore how Chandra Daya Investasi Group’s solutions across Power, Water, Ports & Storage, and Logistics can help create new possibilities for your business.',
                    'description_id' => 'Eksplorasi solusi Chandra Daya Investasi Group di sektor Daya, Air, Pelabuhan & Tempat Penyimpanan, dan Logistik bisa membantu menciptakan peluang untuk bisnis Anda.',
                    'cta_label_en' => 'Visit Us',
                    'cta_label_id' => 'Kunjungi Kami',
                    'cta_url' => 'https://chandradayainvestasi.com',
                    'background_image' => '/images/our-business-v2/cta-bg.jpg',
                ],
            ],
        ];
    }

    private function mobilityBlocks(): array
    {
        return [
            [
                'id' => 'mobility-hero',
                'type' => 'hero_banner',
                'data' => [
                    'title_en' => 'Driving Connectivity through Effective Mobility Solutions',
                    'title_id' => 'Mendorong Konektivitas melalui Solusi Mobilitas yang Efektif',
                    'background_image' => '/images/our-business-v2/mobility-hero.jpg',
                    'alt_en' => 'Mobility solutions showroom',
                    'alt_id' => 'Showroom solusi mobilitas',
                ],
            ],
            [
                'id' => 'mobility-definition',
                'type' => 'two_column_definition',
                'data' => [
                    'title_en' => 'Integrated services to support your business infrastructure',
                    'title_id' => 'Layanan terintegrasi untuk mendukung infrastruktur bisnis Anda',
                    'paragraphs_en' => [
                        'Our Mobility Solutions is a strategic growth platform that expands our reach across the transportation value chain and brings us closer to consumers. Through our businesses in fuel retail, aviation fuels and infrastructure, and automotive mobility, we are building an integrated mobility platform to capture growth opportunities across Southeast Asia.',
                    ],
                    'paragraphs_id' => [
                        'Solusi Mobilitas kami adalah platform pertumbuhan strategis yang memperluas jangkauan kami sepanjang rantai nilai transportasi kami dan membawa kami lebih dekat dengan konsumen. Melalui bisnis kami di ritel bahan bakar, bahan bakar pesawat dan infrastruktur, serta mobilitas otomotif, kami membangun platform mobilitas terintegrasi untuk mengambil peluang bertumbuh di Asia Tenggara.',
                    ],
                ],
            ],
            [
                'id' => 'mobility-cta',
                'type' => 'cta_banner',
                'data' => [
                    'brand' => 'aster',
                    'title_en' => "Let’s Build What’s Next, Together",
                    'title_id' => 'Mari Bangun Masa Depan Bersama-sama',
                    'description_en' => 'Explore how Chandra Asri Group’s solutions across Energy & Chemicals, Integrated Infrastructure, and Mobility Solutions can help create new possibilities for your business.',
                    'description_id' => 'Eksplorasi bagaimana solusi Chandra Asri Group di sektor Daya & Bahan Kimia, Infrastruktur Terintegrasi, dan Solusi Mobilitas dapat membantu menciptakan peluang untuk bisnis Anda.',
                    'cta_label_en' => 'Contact Us',
                    'cta_label_id' => 'Hubungi Kami',
                    'cta_url' => '/contact-us',
                    'background_image' => '/images/our-business-v2/cta-bg.jpg',
                ],
            ],
        ];
    }

    private function sharedServiceBlocks(): array
    {
        return [
            [
                'id' => 'ss-hero',
                'type' => 'hero_banner',
                'data' => [
                    'title_en' => 'Driving Innovation, Enabling Growth, Supporting the Future',
                    'title_id' => 'Mendorong Inovasi, Menggerakkan Pertumbuhan, Mendukung Masa Depan',
                    'background_image' => '/images/our-business-v2/ss-hero.jpg',
                    'alt_en' => 'Chandra Asri Sentral Solusi team',
                    'alt_id' => 'Tim Chandra Asri Sentral Solusi',
                ],
            ],
            [
                'id' => 'ss-definition',
                'type' => 'two_column_definition',
                'data' => [
                    'title_en' => 'A Shared Service Center Empowering Chandra Asri Group Growth',
                    'title_id' => 'Shared Service Center yang Memberdayakan Pertumbuhan Chandra Asri Group',
                    'paragraphs_en' => [
                        'As a trusted shared services partner, PT Chandra Asri Sentral Solusi (CASS) enhances the operational capabilities of companies across the Chandra Asri Group through structured, proven, and high-standard corporate back-office solutions, strengthening operations, supporting regional expansion, and enabling long-term strategic growth.',
                        'CASS’s services include Finance & Accounting, Contract & Procurement, Customer Operations, Human Resources, and Information Technology, all designed to strengthen the company’s operational foundation in an integrated manner.',
                    ],
                    'paragraphs_id' => [
                        'Sebagai mitra shared service yang tepercaya, PT Chandra Asri Sentral Solusi (CASS) meningkatkan kapabilitas operasional perusahaan di dalam Chandra Asri Group melalui solusi corporate back-office yang terstruktur, terbukti, dan berstandar tinggi, memperkuat operasi dan mendorong ekspansi regional, serta mendukung pertumbuhan strategis jangka panjang.',
                        'Layanan CASS meliputi Finance & Accounting, Contract & Procurement, Customer Operations, Human Resources, dan Information Technology yang dirancang untuk memperkuat fondasi perusahaan secara terintegrasi.',
                    ],
                ],
            ],
            [
                'id' => 'ss-cta',
                'type' => 'cta_banner',
                'data' => [
                    'brand' => 'cass',
                    'title_en' => 'Explore Our Services',
                    'title_id' => 'Jelajahi Layanan Kami',
                    'description_en' => 'Find how Chandra Asri Sentral Solusi as trusted shared services partner, strengthening operations, supporting regional expansion, and enabling Chandra Asri Group’s long-term strategic growth.',
                    'description_id' => 'Temukan bagaimana Chandra Asri Sentral Solusi sebagai mitra shared service tepercaya memperkuat operasional, mendorong ekspansi regional, dan mendukung pertumbuhan strategis jangka panjang Chandra Asri Group.',
                    'cta_label_en' => 'Visit Us',
                    'cta_label_id' => 'Kunjungi Kami',
                    'cta_url' => '/contact-us',
                    'background_image' => '/images/our-business-v2/cta-bg.jpg',
                ],
            ],
        ];
    }
}
