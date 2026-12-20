<?php

namespace App\Http\Controllers\Api;

use App\Domains\Document\Models\Document;
use App\Domains\Post\Models\Package;
use App\Domains\Post\Models\Post;
use App\Domains\Post\Models\PostMeta;
use App\Domains\PostCategory\Models\Category;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Domains\Post\Services\PostService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Log;

class PagesController extends Controller
{
    protected $postService;

    public function __construct(PostService $postService)
    {
        $this->postService = $postService;
    }
    public function index(Request $request)
    {
        $request->validate([
            'limit' => ['nullable', 'numeric'],
            'search' => ['nullable', 'string'],
            'dynamic' => ['nullable'],
            'meta' => ['nullable'],
            'sort' => ['nullable'],
            'order' => ['nullable'],
            'parent_slug' => ['nullable'],
            'select' => ['nullable', 'string']
        ]);

        $query = Post::where('status', 'publish')
            ->where('type', Post::TYPE_PAGE);
        if ($request->has('select') && $request->select != '') {
            $columns = explode(',', $request->select);
            $query->select($columns);
        } else {
            $query->select('*')->with('meta');
        }
        if ($request->has('search') && $request->search != '') {
            $query->whereRaw('LOWER(title) LIKE ?', ["%{$request->search}%"]);
        }
        if ($request->has('dynamic') && $request->dynamic != '') {
            $query->where('pages_dynamic', $request->dynamic);
        }
        if ($request->has('is_parent') && $request->is_parent != '') {
            if ($request->is_parent == 'true') {
                $query->where('template', 'business_solusions_dynamic')->where(function ($query) {
                    $query->where('parent', '')
                        ->orWhereNull('parent');
                });
            }
        }
        if ($request->has('parent_slug') && $request->parent_slug != '') {
            $query->whereHas('parent', function ($query) use ($request) {
                $query->where('slug', $request->parent_slug);
            });
        }

        if ($request->has('sort') && $request->sort != '' && $request->has('order') && $request->order != '') {
            $query->orderBy($request->sort, $request->order);
        }

        $posts = $query->paginate($request->limit ?? 10);

        if ($request->has('select') && $request->select != '') {
            return response()->json(['message' => 'Data Successfully Fetched', 'data' => $posts], 200);
        }

        $posts->getCollection()->transform(function ($value) {
            $valueMeta = [];

            if ($value->meta) {
                $meta = $value->meta->groupBy('section');

                foreach ($meta as $keyName => $fields) {
                    $data = new \stdClass();
                    foreach ($fields as $key => $val) {
                        $data->{$val->key} = $this->is_json($val->value) ? json_decode($val->value, true) : $val->value;
                    }
                    $valueMeta[$keyName] = $data;
                }
            }

            return [
                'id' => $value->id,
                'title' => $value->title,
                'template' => $value->template,
                'parent' => $value->parent,
                'dynamic' => $value->pages_dynamic,
                'slug' => $value->slug,
                'slug_en' => $value->slug_en,
                'site_url' => $value->site_url,
                'type' => $value->type,
                'excerpt' => $value->excerpt,
                'image' => $value->featured_image(),
                'alt_image' => $value->alt_image,
                'alt_image_en' => $value->alt_image_en,
                'featured' => $value->featured,
                'created_at' => $value->created_at,
                'updated_at' => $value->updated_at,
                'published_at' => $value->published_at,
                'status' => $value->status,
                'parent_data' => $value->parent ? [
                    'parent_id' => $value->parent,
                    'parent_slug' => $value->parent_data->slug ?? ''
                ] : null,
                'meta_data' => [
                    'meta_title' => $value->meta_title,
                    'meta_description' => $value->meta_description,
                    'meta_keyword' => $value->meta_keyword
                ],
                'meta' => $valueMeta,
                'storage_url' => config('filesystems.default') == 's3' ? config('filesystems.disks.s3.url') : config('app.url') . '/storage'
            ];
        });
        return response()->json(['message' => 'Data Successfully Fetched', 'data' => $posts], 200);
    }
    public function pageDynamic(Request $request)
    {
        // Fetch posts with children
        $posts = Post::with('children')
            ->where('status', 'publish')
            ->where('type', Post::TYPE_PAGE)
            ->where('pages_dynamic', 'yes')
            ->whereDoesntHave('parent_data', function ($q) {
                $q->where('slug', 'sustainability');
            })
            ->where('template', 'business_solusions_dynamic')->where(function ($query) {
                $query->where('parent', '')
                    ->orWhereNull('parent');
            })
            ->orderBy('sort')
            ->get();

        // Transform the posts collection
        $transformedPosts = $posts->transform(function ($post) {
            return [
                'id' => $post->id,
                'title' => $post->title,
                'title_en' => $post->title_en,
                'template' => $post->template,
                'parent' => $post->parent,
                'dynamic' => $post->pages_dynamic,
                'published_at' => $post->published_at,
                'slug' => $post->slug,
                'slug_en' => $post->slug_en,
                'site_url' => $post->site_url,
                'children' => $post->children->map(function ($child) {
                    return [
                        'id' => $child->id,
                        'title' => $child->title,
                        'template' => $child->template,
                        'parent' => $child->parent,
                        'dynamic' => $child->pages_dynamic,
                        'slug' => $child->slug,
                        'site_url' => $child->site_url,
                    ];
                }),
            ];
        });

        // Return response
        return response()->json(['message' => 'Data Successfully Fetched', 'data' => $transformedPosts], 200);
    }
    public function pageSlugs(Request $request)
    {
        $posts = Post::select('id', 'slug', 'template', 'pages_dynamic', 'title', 'status')
            ->where('type', Post::TYPE_PAGE)
            ->where('status', 'publish')
            ->get();

        if (!count($posts)) {
            return response()->json(['message' => 'not found'], 404);
        }

        return response()->json(['data' => $posts], 200);

    }
    public function getDetailbySlug(Request $request, $slug)
    {
        Log::info("DEBUG: getDetailbySlug called with $slug");
        $post = Post::where('type', Post::TYPE_PAGE)
            ->where('status', 'publish')
            ->where('slug', $slug)
            ->whereNull('deleted_at')
            ->first();

        if (!$post) {
            return response()->json(['message' => 'not found'], 404);
        }
        $valueMeta = [];
        if ($post) {
            $meta = $post->meta->groupBy('section');

            foreach ($meta as $keyName => $fields) {
                // Return status for each section to see where it stops
                // return response()->json(['message' => 'DEBUG ALIVE INSIDE LOOP', 'key' => $keyName], 200); 
                // We know it entered 'banner'.

                $data = new \stdClass();
                file_put_contents('/tmp/debug.log', "Processing Section: $keyName\n", FILE_APPEND);
                foreach ($fields as $key => $val) {
                    if ($keyName === 'technology_items') {
                        file_put_contents('/tmp/debug.log', "  Processing Field: {$val->key}\n", FILE_APPEND);
                    }
                    $data->{$val->key} = $this->is_json($val->value) ? json_decode($val->value, true) : $val->value;
                    if ($keyName === 'banner' && $val->key === 'logo_en') {
                        $data->{$val->key} = $fields->firstWhere('key', 'logo_id')->value ?? null;
                    }
                }
                $valueMeta[$keyName] = $data;
            }
        }

        $data = [
            'id' => $post->id,
            'template' => $post->template,
            'title' => $post->title,
            'title_en' => $post->title_en,
            'slug' => $post->slug,
            'slug_en' => $post->slug_en,
            'site_url' => $post->site_url,
            'excerpt' => $post->excerpt,
            'content' => $post->content,
            'published_at' => $post->published_at,
            'meta_seo_title' => $post->meta_seo_title,
            'meta_seo_description' => $post->meta_seo_description,
            'meta_keyword' => $post->meta_keyword,
            'meta' => $valueMeta,
            'storage_url' => config('filesystems.default') == 's3' ? config('filesystems.disks.s3.url') : config('app.url') . '/storage'
        ];

        // Add active banners for home page
        if ($post->site_url === '/') {
            $lang = $request->input('lang', 'id');
            $data['active_banners'] = $this->getHomeBanners($post, $lang);
        }

        return response()->json(['data' => $data], 200);

    }
    public function getDatabySection($template, $section)
    {
        $post = Post::select('id', 'type', 'slug')
            ->where('status', 'publish')
            ->where('type', Post::TYPE_PAGE)
            ->where('template', $template)
            ->first();

        if (!$post) {
            return response()->json(['message' => 'not found'], 404);
        }

        $valueMeta = [];
        if ($post) {
            $post->meta->transform(function ($meta) use ($post) {
                if ($meta->type == 'repeater') {
                    $meta->value = collect(json_decode($meta->value, true))->map(function ($item) use ($meta) {
                        return collect($item)->map(function ($value, $key) use ($meta) {
                            if (str_contains($key, 'custom_post_')) {
                                $type = explode("_", $key);
                                $custom_post = Post::select('id', 'title', 'slug')
                                    ->with([
                                            'meta' => function ($query) {
                                                $query->where('section', 'hero_banner');
                                            }
                                        ])
                                    ->where('id', $value)
                                    ->first();

                                return [
                                    'id' => $custom_post->id,
                                    'title' => $custom_post->title,
                                    'slug' => $custom_post->slug,
                                    'meta' => $custom_post->meta->groupBy('section'),
                                ];
                            }
                            return $value;
                        });
                    })->toArray();
                }
                return $meta;
            });
            $meta = $post->meta->where('section', $section)->groupBy('section');

            foreach ($meta as $keyName => $fields) {
                $data = new \stdClass();
                foreach ($fields as $key => $val) {
                    $data->{$val->key} = $this->is_json($val->value) ? json_decode($val->value, true) : $val->value;
                }
                $valueMeta[$keyName] = $data;
            }
        }

        return response()->json(['data' => $valueMeta], 200);

    }
    private const EXCLUDED_PAGE_SLUGS = [
        'social-media',
        'general-site',
    ];

    private const STATIC_PAGE_URL_MAP = [
        'home' => '/',
        'about-us-who-we-are' => '/about/who-we-are',
        'management-and-structure' => '/about/management-and-structure',
        'awards-and-recognition' => '/about/awards-and-recognition',
        'our-business-v2' => '/our-business',
        'our-business-v2-energy-and-chemicals' => '/our-business/energy-and-chemicals',
        'our-business-v2-infrastructure' => '/our-business/infrastructure',
        'our-business-v2-mobility-solutions' => '/our-business/mobility-solutions',
        'our-business-v2-shared-service' => '/our-business/shared-service',
        'petrochemical-solution-overview' => '/our-business/chemical-solutions',
        'sustainability' => '/sustainability',
        'environment-1' => '/sustainability/environment',
        'social' => '/sustainability/social',
        'governance-1' => '/sustainability/governance',
        'reports-and-publications' => '/sustainability/reports-and-publications',
        'product-responsibility' => '/sustainability/product-responsibility',
        'procycle' => '/sustainability/procycle',
        'practices-of-employment' => '/sustainability/practices-of-employment',
        'sustainability-in-action' => '/sustainability/sustainability-in-action',
        'circular-economy-and-partnership' => '/sustainability/circular-economy-and-partnership',
        'investor-overview' => '/investor',
        'stocks-and-bonds' => '/investor/stocks-and-bonds',
        'investor-report' => '/investor/reports',
        'publications-for-investors' => '/investor/publication',
        'governance' => '/governance',
        'whistleblowing' => '/governance/whistleblowing',
        'news' => '/news',
        'contact-us' => '/contact-us',
        'disclaimer' => '/disclaimer',
        'privacy-policy' => '/privacy-policy',
        'terms-condition' => '/terms-condition',
        'cookies-consent' => '/cookies-consent',
        'event' => '/caliber',
    ];

    private const NON_SEARCHABLE_META_KEY_PATTERNS = [
        'image%',
        '%_image%',
        'big_image%',
        'hero_image%',
        'corperate_image%',
        'mision_image%',
        'visson_image%',
        'organization_image%',
        'logo%',
        'icon%',
        'picture%',
        'vide%',
        'video_url%',
        'alt',
        'alt_%',
        '%_alt%',
        'cta_url%',
        'button_url%',
        'url%',
        'document_file%',
        'cv%',
        'seo_schema%',
        'status%',
        'publish%',
        'order%',
        'image_position%',
        'document_type%',
    ];

    private const NON_TEXT_JSON_KEYS = [
        'id',
        'type',
        'variant',
        'layout',
        'style',
        'theme',
        'color',
        'bg_color',
        'background_color',
        'image',
        'images',
        'background_image',
        'desktop_image',
        'mobile_image',
        'hero_image',
        'icon',
        'logo',
        'src',
        'path',
        'url',
        'href',
        'link',
        'cta_url',
        'button_url',
        'video_url',
        'file',
        'document_file',
        'order',
        'sort',
        'status',
        'enabled',
        'visible',
        'target',
        'slug',
    ];

    public function search(Request $request)
    {
        $request->validate([
            'limit' => ['nullable', 'numeric', 'min:1', 'max:50'],
            'search' => ['nullable', 'string'],
            'lang' => ['required', 'string'],
            'type' => ['nullable'],
        ]);

        $lang = strtolower($request->lang) === 'id' ? 'id' : 'en';
        $searchTerm = trim((string) ($request->search ?? ''));
        $perPage = (int) ($request->limit ?? 10);
        $currentPage = Paginator::resolveCurrentPage();

        if ($searchTerm === '' || $searchTerm === 'null') {
            return response()->json([
                'results' => [
                    'data' => [],
                    'current_page' => $currentPage,
                    'from' => null,
                    'last_page' => 1,
                    'per_page' => $perPage,
                    'to' => null,
                    'total' => 0,
                ]
            ], 200);
        }

        $type = is_array($request->type)
            ? array_values(array_filter($request->type, fn($t) => is_string($t) && $t !== ''))
            : [];
        $includeAll = count($type) === 0;

        $allResults = [];

        if ($includeAll || in_array('pages', $type, true)) {
            $pages = $this->searchPages($searchTerm, $lang);
            $products = $this->searchProducts($searchTerm, $lang);
            $allResults = array_merge(
                $allResults,
                $this->normalizeResults($pages, 'pages'),
                $this->normalizeResults($products, 'pages')
            );
        }

        if ($includeAll || in_array('reports', $type, true)) {
            $reports = $this->searchReport($searchTerm, $lang);
            $allResults = array_merge($allResults, $this->normalizeResults($reports, 'reports'));
        }

        if ($includeAll || in_array('publication', $type, true)) {
            $publication = $this->searchPublication($searchTerm, $lang);
            $allResults = array_merge($allResults, $this->normalizeResults($publication, 'publication'));
        }

        if ($includeAll || in_array('article', $type, true)) {
            $articles = $this->searchArticle($searchTerm, $lang);
            $allResults = array_merge($allResults, $this->normalizeResults($articles, 'article'));
        }

        if ($includeAll || in_array('press', $type, true)) {
            $press = $this->searchPress($searchTerm, $lang);
            $allResults = array_merge($allResults, $this->normalizeResults($press, 'press'));
        }

        // Deduplicate by type + url/id and sort by relevance score desc, then published_at desc, then id desc
        $deduped = [];
        foreach ($allResults as $item) {
            $dedupeKey = $item['type'] . '|' . ($item['url'] ?: ('id:' . $item['id']));
            if (!isset($deduped[$dedupeKey]) || ($item['_score'] ?? 0) > ($deduped[$dedupeKey]['_score'] ?? 0)) {
                $deduped[$dedupeKey] = $item;
            }
        }
        $allResults = array_values($deduped);

        usort($allResults, function ($a, $b) {
            $scoreDiff = ($b['_score'] ?? 0) <=> ($a['_score'] ?? 0);
            if ($scoreDiff !== 0) {
                return $scoreDiff;
            }
            $dateDiff = strcmp((string) ($b['published_at'] ?? ''), (string) ($a['published_at'] ?? ''));
            if ($dateDiff !== 0) {
                return $dateDiff;
            }
            return ($b['id'] ?? 0) <=> ($a['id'] ?? 0);
        });

        // Strip internal _score field before returning
        $allResults = array_map(function ($item) {
            unset($item['_score']);
            return $item;
        }, $allResults);

        $collection = collect($allResults);
        $paginatedResults = new LengthAwarePaginator(
            $collection->forPage($currentPage, $perPage)->values(),
            $collection->count(),
            $perPage,
            $currentPage,
            ['path' => Paginator::resolveCurrentPath()]
        );

        return response()->json([
            'results' => [
                'data' => $paginatedResults->items(),
                'current_page' => $paginatedResults->currentPage(),
                'from' => $paginatedResults->firstItem(),
                'last_page' => max(1, $paginatedResults->lastPage()),
                'per_page' => $paginatedResults->perPage(),
                'to' => $paginatedResults->lastItem(),
                'total' => $paginatedResults->total(),
            ]
        ], 200);
    }

    private function applySearchableMetaFilter($metaQuery, string $lang): void
    {
        foreach (self::NON_SEARCHABLE_META_KEY_PATTERNS as $pattern) {
            $metaQuery->where('key', 'NOT LIKE', $pattern);
        }

        if ($lang === 'en') {
            $metaQuery->where('key', 'NOT LIKE', '%_id');
        } else {
            $metaQuery->where('key', 'NOT LIKE', '%_en');
        }
    }

    private function searchPages(string $searchTerm, string $lang): array
    {
        $termLower = mb_strtolower($searchTerm, 'UTF-8');
        $like = "%{$termLower}%";

        $posts = Post::select(
            'posts.id',
            'posts.slug',
            'posts.slug_en',
            'posts.title_en',
            'posts.title',
            'posts.template',
            'posts.type',
            'posts.post_type',
            'posts.site_url',
            'posts.parent',
            'posts.pages_dynamic',
            'posts.excerpt',
            'posts.content',
            'posts.meta_title',
            'posts.meta_description',
            'posts.published_at'
        )
            ->where('posts.type', Post::TYPE_PAGE)
            ->where('posts.status', Post::STATUS_PUBLISH)
            ->whereNotIn('posts.slug', self::EXCLUDED_PAGE_SLUGS)
            ->where(function ($q) use ($like, $lang) {
                $q->whereRaw("LOWER(COALESCE(posts.title, '')) LIKE ?", [$like])
                    ->orWhereRaw("LOWER(COALESCE(posts.title_en, '')) LIKE ?", [$like])
                    ->orWhereRaw("LOWER(COALESCE(posts.meta_title, '')) LIKE ?", [$like])
                    ->orWhereRaw("LOWER(COALESCE(posts.meta_description, '')) LIKE ?", [$like])
                    ->orWhereRaw("LOWER(COALESCE(posts.excerpt, '')) LIKE ?", [$like])
                    ->orWhereRaw("LOWER(COALESCE(posts.content, '')) LIKE ?", [$like])
                    ->orWhereRaw("LOWER(COALESCE(posts.slug, '')) LIKE ?", [$like])
                    ->orWhereHas('meta', function ($mq) use ($like, $lang) {
                        $mq->whereRaw("LOWER(COALESCE(value, '')) LIKE ?", [$like]);
                        $this->applySearchableMetaFilter($mq, $lang);
                    });
            })
            ->with([
                'parent_data:id,slug',
                'meta' => function ($mq) use ($lang) {
                    $this->applySearchableMetaFilter($mq, $lang);
                }
            ])
            ->get();

        $results = [];
        foreach ($posts as $post) {
            $titleId = $this->resolvePostTitle($post, 'id');
            $titleEn = $this->resolvePostTitle($post, 'en');
            $activeTitle = $lang === 'en' ? ($titleEn ?: $titleId) : ($titleId ?: $titleEn);

            $textChunks = $this->collectSearchableChunks($post, $lang);
            $score = $this->computeRelevanceScore($termLower, $activeTitle, $post->slug, $post->meta_title, $textChunks);

            if ($score <= 0) {
                continue;
            }

            $snippet = $this->extractBestSnippet($textChunks, $termLower, $post->meta_description ?: $post->excerpt);
            $url = $this->resolveFrontendPageUrl($post, $lang);

            $results[] = [
                'id' => $post->id,
                'slug' => $post->slug,
                'site_url' => ltrim($url, '/'),
                'url' => $url,
                'title' => $titleId,
                'title_en' => $titleEn,
                'template' => $post->template,
                'type' => $post->type,
                'post_type' => $post->post_type,
                'published_at' => $post->published_at,
                'snippet' => $snippet,
                'meta' => $snippet !== '' ? [['section' => 'search', 'key' => 'snippet', 'value' => $snippet]] : [],
                '_score' => $score,
            ];
        }

        return $results;
    }

    private function searchProducts(string $searchTerm, string $lang): array
    {
        $termLower = mb_strtolower($searchTerm, 'UTF-8');
        $like = "%{$termLower}%";

        $posts = Post::select(
            'posts.id',
            'posts.slug',
            'posts.slug_en',
            'posts.title_en',
            'posts.title',
            'posts.template',
            'posts.type',
            'posts.post_type',
            'posts.excerpt',
            'posts.content',
            'posts.meta_title',
            'posts.meta_description',
            'posts.published_at'
        )
            ->where('posts.type', 'products')
            ->where('posts.status', Post::STATUS_PUBLISH)
            ->where(function ($q) use ($like, $lang) {
                $q->whereRaw("LOWER(COALESCE(posts.title, '')) LIKE ?", [$like])
                    ->orWhereRaw("LOWER(COALESCE(posts.title_en, '')) LIKE ?", [$like])
                    ->orWhereRaw("LOWER(COALESCE(posts.meta_title, '')) LIKE ?", [$like])
                    ->orWhereRaw("LOWER(COALESCE(posts.meta_description, '')) LIKE ?", [$like])
                    ->orWhereRaw("LOWER(COALESCE(posts.excerpt, '')) LIKE ?", [$like])
                    ->orWhereRaw("LOWER(COALESCE(posts.content, '')) LIKE ?", [$like])
                    ->orWhereHas('meta', function ($mq) use ($like, $lang) {
                        $mq->whereRaw("LOWER(COALESCE(value, '')) LIKE ?", [$like]);
                        $this->applySearchableMetaFilter($mq, $lang);
                    });
            })
            ->with([
                'meta' => function ($mq) use ($lang) {
                    $this->applySearchableMetaFilter($mq, $lang);
                }
            ])
            ->get();

        $results = [];
        foreach ($posts as $post) {
            $titleId = $this->resolvePostTitle($post, 'id');
            $titleEn = $this->resolvePostTitle($post, 'en');
            $activeTitle = $lang === 'en' ? ($titleEn ?: $titleId) : ($titleId ?: $titleEn);

            $textChunks = $this->collectSearchableChunks($post, $lang);
            $score = $this->computeRelevanceScore($termLower, $activeTitle, $post->slug, $post->meta_title, $textChunks);

            if ($score <= 0) {
                continue;
            }

            $snippet = $this->extractBestSnippet($textChunks, $termLower, $post->meta_description ?: $post->excerpt);
            $url = '/our-business/chemical-solutions/' . ltrim((string) $post->slug, '/');

            $results[] = [
                'id' => $post->id,
                'slug' => $post->slug,
                'site_url' => ltrim($url, '/'),
                'url' => $url,
                'title' => $titleId,
                'title_en' => $titleEn,
                'template' => $post->template,
                'type' => 'products',
                'post_type' => $post->post_type,
                'published_at' => $post->published_at,
                'snippet' => $snippet,
                'meta' => $snippet !== '' ? [['section' => 'search', 'key' => 'snippet', 'value' => $snippet]] : [],
                '_score' => $score,
            ];
        }

        return $results;
    }

    private function searchPress(string $searchTerm, string $lang): array
    {
        $termLower = mb_strtolower($searchTerm, 'UTF-8');
        $like = "%{$termLower}%";

        $docs = Document::select('*')
            ->where('page', 'news')
            ->where(function ($q) use ($like, $lang) {
                if ($lang === 'id') {
                    $q->whereRaw("LOWER(COALESCE(document_name_id, '')) LIKE ?", [$like])
                        ->orWhere(function ($q2) use ($like) {
                            $q2->whereNull('document_name_id')
                                ->whereRaw("LOWER(COALESCE(document_name_en, '')) LIKE ?", [$like]);
                        });
                } else {
                    $q->whereRaw("LOWER(COALESCE(document_name_en, '')) LIKE ?", [$like])
                        ->orWhere(function ($q2) use ($like) {
                            $q2->whereNull('document_name_en')
                                ->whereRaw("LOWER(COALESCE(document_name_id, '')) LIKE ?", [$like]);
                        });
                }
            })
            ->orderByDesc('published_at')
            ->limit(100)
            ->get()
            ->toArray();

        return $this->scoreDocumentResults($docs, $termLower, $lang);
    }

    private function searchReport(string $searchTerm, string $lang): array
    {
        $termLower = mb_strtolower($searchTerm, 'UTF-8');
        $like = "%{$termLower}%";

        $docs = Document::select('*')
            ->whereIn('page', ['sustainability_reports', 'investor_reports'])
            ->where(function ($q) use ($like, $lang) {
                if ($lang === 'id') {
                    $q->whereRaw("LOWER(COALESCE(document_name_id, '')) LIKE ?", [$like])
                        ->orWhere(function ($q2) use ($like) {
                            $q2->whereNull('document_name_id')
                                ->whereRaw("LOWER(COALESCE(document_name_en, '')) LIKE ?", [$like]);
                        });
                } else {
                    $q->whereRaw("LOWER(COALESCE(document_name_en, '')) LIKE ?", [$like])
                        ->orWhere(function ($q2) use ($like) {
                            $q2->whereNull('document_name_en')
                                ->whereRaw("LOWER(COALESCE(document_name_id, '')) LIKE ?", [$like]);
                        });
                }
            })
            ->orderByDesc('published_at')
            ->limit(100)
            ->get()
            ->toArray();

        return $this->scoreDocumentResults($docs, $termLower, $lang);
    }

    private function searchPublication(string $searchTerm, string $lang): array
    {
        $termLower = mb_strtolower($searchTerm, 'UTF-8');
        $like = "%{$termLower}%";

        $docs = Document::select('*')
            ->where(function ($q) {
                $q->where(function ($q1) {
                    $q1->where('page', 'investor_publicatios')
                        ->where('section', 'document');
                })
                    ->orWhere('page', 'governance')
                    ->orWhere('page', 'about_who_we_are');
            })
            ->where(function ($q) use ($like, $lang) {
                if ($lang === 'id') {
                    $q->whereRaw("LOWER(COALESCE(document_name_id, '')) LIKE ?", [$like])
                        ->orWhere(function ($q2) use ($like) {
                            $q2->whereNull('document_name_id')
                                ->whereRaw("LOWER(COALESCE(document_name_en, '')) LIKE ?", [$like]);
                        });
                } else {
                    $q->whereRaw("LOWER(COALESCE(document_name_en, '')) LIKE ?", [$like])
                        ->orWhere(function ($q2) use ($like) {
                            $q2->whereNull('document_name_en')
                                ->whereRaw("LOWER(COALESCE(document_name_id, '')) LIKE ?", [$like]);
                        });
                }
            })
            ->orderByDesc('published_at')
            ->limit(100)
            ->get()
            ->toArray();

        return $this->scoreDocumentResults($docs, $termLower, $lang);
    }

    private function searchArticle(string $searchTerm, string $lang): array
    {
        $termLower = mb_strtolower($searchTerm, 'UTF-8');
        $like = "%{$termLower}%";

        $query = Post::select(
            'posts.id',
            'posts.slug',
            'posts.slug_en',
            'posts.title_en',
            'posts.title',
            'posts.template',
            'posts.type',
            'posts.post_type',
            'posts.excerpt',
            'posts.content',
            'posts.meta_title',
            'posts.meta_description',
            'posts.published_at',
            'posts.language_availability'
        )
            ->whereIn('posts.type', ['news', 'blog', 'articles-sustainability'])
            ->where('posts.status', Post::STATUS_PUBLISH)
            ->where(function ($q) {
                $q->whereNull('posts.published_at')
                    ->orWhere('posts.published_at', '<=', date('Y-m-d H:i:s'));
            });

        if ($lang === 'en') {
            $query->where(function ($q) {
                $q->where('posts.language_availability', '!=', 'id')
                    ->orWhereNull('posts.language_availability');
            });
        } else {
            $query->where(function ($q) {
                $q->where('posts.language_availability', '!=', 'en')
                    ->orWhereNull('posts.language_availability');
            });
        }

        $posts = $query->where(function ($q) use ($like, $lang) {
            if ($lang === 'id') {
                $q->whereRaw("LOWER(COALESCE(posts.title, '')) LIKE ?", [$like]);
            } else {
                $q->whereRaw("LOWER(COALESCE(posts.title_en, '')) LIKE ?", [$like])
                    ->orWhere(function ($q2) use ($like) {
                        $q2->whereNull('posts.title_en')
                            ->whereRaw("LOWER(COALESCE(posts.title, '')) LIKE ?", [$like]);
                    });
            }
            $q->orWhereRaw("LOWER(COALESCE(posts.excerpt, '')) LIKE ?", [$like])
                ->orWhereRaw("LOWER(COALESCE(posts.content, '')) LIKE ?", [$like])
                ->orWhereHas('meta', function ($mq) use ($like, $lang) {
                    $mq->whereRaw("LOWER(COALESCE(value, '')) LIKE ?", [$like]);
                    $this->applySearchableMetaFilter($mq, $lang);
                });
        })
            ->with([
                'meta' => function ($mq) use ($lang) {
                    $this->applySearchableMetaFilter($mq, $lang);
                }
            ])
            ->orderByDesc('posts.published_at')
            ->limit(100)
            ->get();

        $results = [];
        foreach ($posts as $post) {
            $titleId = $this->cleanPlainText($post->title ?: $post->title_en);
            $titleEn = $this->cleanPlainText($post->title_en ?: $post->title);
            $activeTitle = $lang === 'en' ? $titleEn : $titleId;

            $textChunks = $this->collectSearchableChunks($post, $lang);
            $score = $this->computeRelevanceScore($termLower, $activeTitle, $post->slug, $post->meta_title, $textChunks);

            if ($score <= 0) {
                continue;
            }

            $snippet = $this->extractBestSnippet($textChunks, $termLower, $post->meta_description ?: $post->excerpt);
            $activeSlug = $lang === 'en' ? ($post->slug_en ?: $post->slug) : $post->slug;

            if ($post->type === 'blog') {
                $url = '/blog/' . ltrim((string) $activeSlug, '/');
            } elseif ($post->type === 'articles-sustainability') {
                $url = '/sustainability/sustainability-in-action/' . ltrim((string) $post->slug, '/');
            } else {
                $url = '/news/' . ltrim((string) $activeSlug, '/');
            }

            $results[] = [
                'id' => $post->id,
                'slug' => $activeSlug,
                'site_url' => ltrim($url, '/'),
                'url' => $url,
                'title' => $titleId,
                'title_en' => $titleEn,
                'template' => $post->template,
                'published_at' => $post->published_at,
                'type' => $post->type,
                'post_type' => $post->post_type,
                'snippet' => $snippet,
                'meta' => $snippet !== '' ? [['section' => 'search', 'key' => 'snippet', 'value' => $snippet]] : [],
                '_score' => $score,
            ];
        }

        return $results;
    }

    private function scoreDocumentResults(array $docs, string $termLower, string $lang): array
    {
        return array_map(function ($doc) use ($termLower, $lang) {
            $title = $lang === 'en'
                ? ($doc['document_name_en'] ?: $doc['document_name_id'] ?? '')
                : ($doc['document_name_id'] ?: $doc['document_name_en'] ?? '');
            $doc['_score'] = $this->computeRelevanceScore($termLower, (string) $title, null, null, []);
            if ($doc['_score'] <= 0) {
                $doc['_score'] = 10;
            }
            return $doc;
        }, $docs);
    }

    private function resolveFrontendPageUrl(Post $post, string $lang): string
    {
        $slug = (string) ($post->slug ?? '');
        if ($slug !== '' && isset(self::STATIC_PAGE_URL_MAP[$slug])) {
            return self::STATIC_PAGE_URL_MAP[$slug];
        }

        if ($post->pages_dynamic === 'yes') {
            $parentSlug = $post->parent_data->slug ?? '';
            if ($parentSlug !== '') {
                return '/our-business/' . ltrim($parentSlug, '/') . '/' . ltrim($slug, '/');
            }
            return '/our-business/' . ltrim($slug, '/');
        }

        if (!empty($post->site_url)) {
            $cleanPath = '/' . ltrim((string) $post->site_url, '/');
            return $cleanPath === '/' ? '/' : rtrim($cleanPath, '/');
        }

        $fallbackSlug = $lang === 'en' ? ($post->slug_en ?: $slug) : $slug;
        return '/' . ltrim((string) $fallbackSlug, '/');
    }

    private function resolvePostTitle(Post $post, string $lang): string
    {
        $primary = $lang === 'en' ? $post->title_en : $post->title;
        if (!empty(trim((string) $primary))) {
            return $this->cleanPlainText((string) $primary);
        }

        if ($post->relationLoaded('meta') && $post->meta) {
            $candidateKeys = $lang === 'en'
                ? ['meta_title_en', 'title_en', 'section_title_en']
                : ['meta_title_id', 'title_id', 'section_title_id'];

            foreach ($candidateKeys as $key) {
                $found = $post->meta->firstWhere('key', $key);
                if ($found && !empty($found->value) && !$this->is_json($found->value)) {
                    $cleaned = $this->cleanPlainText((string) $found->value);
                    if ($cleaned !== '') {
                        return $cleaned;
                    }
                }
            }
        }

        $fallback = $lang === 'en' ? $post->title : $post->title_en;
        return $this->cleanPlainText((string) ($fallback ?: $post->slug));
    }

    private function collectSearchableChunks(Post $post, string $lang): array
    {
        $chunks = [];

        foreach ([$post->meta_title, $post->meta_description, $post->excerpt, $post->content] as $field) {
            $cleaned = $this->cleanPlainText((string) $field);
            if ($cleaned !== '') {
                $chunks[] = $cleaned;
            }
        }

        if ($post->relationLoaded('meta') && $post->meta) {
            foreach ($post->meta as $meta) {
                $raw = $meta->value;
                if (empty($raw) || !is_string($raw)) {
                    continue;
                }

                if ($this->is_json($raw)) {
                    $decoded = json_decode($raw, true);
                    if (is_array($decoded)) {
                        $this->extractTextFromJson($decoded, $lang, $chunks);
                    }
                } else {
                    $cleaned = $this->cleanPlainText($raw);
                    if ($cleaned !== '') {
                        $chunks[] = $cleaned;
                    }
                }
            }
        }

        return $chunks;
    }

    private function extractTextFromJson($data, string $lang, array &$chunks): void
    {
        if (!is_array($data)) {
            return;
        }

        $otherSuffix = $lang === 'en' ? '_id' : '_en';

        foreach ($data as $key => $value) {
            if (is_string($key)) {
                $keyLower = strtolower($key);
                if (in_array($keyLower, self::NON_TEXT_JSON_KEYS, true)) {
                    continue;
                }
                if (str_ends_with($keyLower, $otherSuffix)) {
                    continue;
                }
                if (
                    str_contains($keyLower, 'image') ||
                    str_contains($keyLower, 'icon') ||
                    str_contains($keyLower, 'logo') ||
                    str_contains($keyLower, 'url') ||
                    str_contains($keyLower, 'href') ||
                    str_contains($keyLower, 'color')
                ) {
                    continue;
                }
            }

            if (is_array($value)) {
                $this->extractTextFromJson($value, $lang, $chunks);
            } elseif (is_string($value)) {
                $trimmed = trim($value);
                if ($trimmed === '' || str_starts_with($trimmed, 'http://') || str_starts_with($trimmed, 'https://') || str_starts_with($trimmed, '/')) {
                    continue;
                }
                $cleaned = $this->cleanPlainText($trimmed);
                if ($cleaned !== '' && mb_strlen($cleaned, 'UTF-8') >= 2) {
                    $chunks[] = $cleaned;
                }
            }
        }
    }

    private function computeRelevanceScore(string $termLower, ?string $title, ?string $slug, ?string $metaTitle, array $chunks): int
    {
        $score = 0;
        $titleLower = mb_strtolower(trim((string) $title), 'UTF-8');

        if ($titleLower !== '') {
            if ($titleLower === $termLower) {
                $score += 100;
            } elseif (str_starts_with($titleLower, $termLower)) {
                $score += 65;
            } elseif (mb_strpos($titleLower, $termLower, 0, 'UTF-8') !== false) {
                $score += 45;
            }
        }

        $metaTitleLower = mb_strtolower(trim((string) $metaTitle), 'UTF-8');
        if ($metaTitleLower !== '' && mb_strpos($metaTitleLower, $termLower, 0, 'UTF-8') !== false) {
            $score += 25;
        }

        $slugLower = mb_strtolower(trim((string) $slug), 'UTF-8');
        if ($slugLower !== '' && mb_strpos($slugLower, $termLower, 0, 'UTF-8') !== false) {
            $score += 20;
        }

        $chunkMatches = 0;
        foreach ($chunks as $chunk) {
            if (mb_strpos(mb_strtolower($chunk, 'UTF-8'), $termLower, 0, 'UTF-8') !== false) {
                $chunkMatches++;
                if ($chunkMatches >= 5) {
                    break;
                }
            }
        }
        if ($chunkMatches > 0) {
            $score += 10 + ($chunkMatches * 3);
        }

        return $score;
    }

    private function extractBestSnippet(array $chunks, string $termLower, ?string $fallback = null, int $maxLength = 200): string
    {
        foreach ($chunks as $chunk) {
            $pos = mb_strpos(mb_strtolower($chunk, 'UTF-8'), $termLower, 0, 'UTF-8');
            if ($pos !== false) {
                if (mb_strlen($chunk, 'UTF-8') <= $maxLength) {
                    return $chunk;
                }
                $start = max(0, $pos - 60);
                $slice = mb_substr($chunk, $start, $maxLength, 'UTF-8');
                $prefix = $start > 0 ? '...' : '';
                $suffix = ($start + $maxLength) < mb_strlen($chunk, 'UTF-8') ? '...' : '';
                return $prefix . trim($slice) . $suffix;
            }
        }

        $cleanFallback = $this->cleanPlainText((string) $fallback);
        if ($cleanFallback !== '') {
            return mb_strlen($cleanFallback, 'UTF-8') > $maxLength
                ? rtrim(mb_substr($cleanFallback, 0, $maxLength, 'UTF-8')) . '...'
                : $cleanFallback;
        }

        foreach ($chunks as $chunk) {
            if (mb_strlen($chunk, 'UTF-8') >= 20) {
                return mb_strlen($chunk, 'UTF-8') > $maxLength
                    ? rtrim(mb_substr($chunk, 0, $maxLength, 'UTF-8')) . '...'
                    : $chunk;
            }
        }

        return '';
    }

    private function cleanPlainText(?string $raw): string
    {
        if (empty($raw)) {
            return '';
        }
        $decoded = html_entity_decode(strip_tags($raw), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        return trim((string) preg_replace('/\s+/u', ' ', $decoded));
    }

    private function normalizeResults(array $results, string $type): array
    {
        $normalizedResults = [];
        foreach ($results as $item) {
            $normalizedResults[] = [
                'id' => $item['id'] ?? null,
                'type' => $type,
                'subtype' => $item['type'] ?? $type,
                'page_type' => $item['template'] ?? null,
                'title_id' => $item['title'] ?? $item['document_name_id'] ?? $item['document_name_en'] ?? null,
                'title_en' => $item['title_en'] ?? $item['title'] ?? $item['document_name_en'] ?? $item['document_name_id'] ?? null,
                'slug' => $item['slug'] ?? null,
                'site_url' => $item['site_url'] ?? null,
                'url' => $item['url'] ?? null,
                'snippet' => $item['snippet'] ?? null,
                'category' => $item['category'] ?? null,
                'section' => $item['section'] ?? null,
                'published_at' => $item['published_at'] ?? null,
                'author' => $item['author'] ?? null,
                'publisher' => $item['publisher'] ?? null,
                'release_year' => $item['release_year'] ?? null,
                'meta' => $item['meta'] ?? [],
                'meta_result' => $item['meta_result'] ?? [],
                'document_file_id' => $item['document_file_id'] ?? null,
                'document_file_en' => $item['document_file_en'] ?? null,
                'image' => $item['image'] ?? null,
                'alt_image' => $item['alt_image'] ?? null,
                'alt_image_en' => $item['alt_image_en'] ?? null,
                '_score' => $item['_score'] ?? 0,
            ];
        }
        return $normalizedResults;
    }

    function is_json($string)
    {
        return !empty($string) && is_string($string) && is_array(json_decode($string, true)) && json_last_error() == 0;
    }

    /**
     * Get active banners for home page grouped by position
     */
    private function getHomeBanners($post, $lang = 'id')
    {
        $activeBanners = \App\Models\BannerActive::where('post_id', $post->id)
            ->where('language', $lang)
            ->with(['bannerGroup.items'])
            ->get();

        $response = [
            'navbar' => [],
            'journey-growth' => [],
            'financial-reports' => []
        ];

        // Process and group banners by position
        foreach ($activeBanners as $activeBanner) {
            $location = strtolower($activeBanner->location);

            // Validate location key exists in our response structure
            if (array_key_exists($location, $response)) {
                // If a banner group is attached, merge its banners into the location array
                if ($activeBanner->bannerGroup) {
                    if ($activeBanner->bannerGroup->items) {
                        foreach ($activeBanner->bannerGroup->items as $banner) {
                            $response[$location][] = $banner;
                        }
                    }
                }
            }
        }

        return $response;
    }

}
