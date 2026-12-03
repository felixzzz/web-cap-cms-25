<?php

declare(strict_types=1);

require __DIR__ . '/../../vendor/autoload.php';

use Database\Seeders\OurBusinessV2Seeder;

// Load DB credentials from .env if present
$envPath = __DIR__ . '/../../.env';
$env = [
    'DB_HOST' => 'db',
    'DB_PORT' => '3306',
    'DB_DATABASE' => 'chandra_asri_cms',
    'DB_USERNAME' => 'root',
    'DB_PASSWORD' => 'root',
];
if (is_file($envPath)) {
    foreach (file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        if (strpos(trim($line), '#') === 0 || strpos($line, '=') === false) {
            continue;
        }
        [$k, $v] = explode('=', $line, 2);
        $k = trim($k);
        $v = trim($v, " \t\n\r\0\x0B\"'");
        if (array_key_exists($k, $env) && $v !== '') {
            $env[$k] = $v;
        }
    }
}

$dsn = sprintf(
    'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
    $env['DB_HOST'],
    $env['DB_PORT'],
    $env['DB_DATABASE']
);
$pdo = new PDO($dsn, $env['DB_USERNAME'], $env['DB_PASSWORD'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);

$seeder = new OurBusinessV2Seeder();
$call = static function (string $method) use ($seeder): array {
    $ref = new ReflectionMethod($seeder, $method);
    $ref->setAccessible(true);
    return $ref->invoke($seeder);
};

$pages = [
    [
        'slug' => 'our-business-v2',
        'title' => 'Our Business V2 - Overview',
        'title_en' => 'Our Business V2 - Overview',
        'site_url' => '/our-business-v2',
        'seo' => [
            'meta_title_en' => 'Our Business Solutions | Chandra Asri Group',
            'meta_title_id' => 'Solusi Bisnis Kami | Chandra Asri Group',
            'meta_desc_en' => 'Explore Chandra Asri Group business solutions across Energy & Chemicals, Integrated Infrastructure, Mobility Solutions, and Shared Services.',
            'meta_desc_id' => 'Jelajahi solusi bisnis Chandra Asri Group di bidang Energi & Kimia, Infrastruktur Terintegrasi, Solusi Mobilitas, dan Layanan Bersama.',
        ],
        'blocks' => $call('overviewBlocks'),
    ],
    [
        'slug' => 'our-business-v2-energy-and-chemicals',
        'title' => 'Energy & Chemicals Solutions',
        'title_en' => 'Energy & Chemicals Solutions',
        'site_url' => '/our-business-v2/energy-and-chemicals',
        'seo' => [
            'meta_title_en' => 'Energy & Chemicals Solutions | Chandra Asri Group',
            'meta_title_id' => 'Solusi Energi & Kimia | Chandra Asri Group',
            'meta_desc_en' => 'A world-class integrated energy & chemicals complex across Indonesia and Singapore.',
            'meta_desc_id' => 'Kompleks energi & kimia terintegrasi kelas dunia di Indonesia dan Singapura.',
        ],
        'blocks' => $call('energyAndChemicalsBlocks'),
    ],
    [
        'slug' => 'our-business-v2-infrastructure',
        'title' => 'Integrated Infrastructure',
        'title_en' => 'Integrated Infrastructure',
        'site_url' => '/our-business-v2/infrastructure',
        'seo' => [
            'meta_title_en' => 'Infrastructure Solutions | Chandra Asri Group',
            'meta_title_id' => 'Solusi Infrastruktur | Chandra Asri Group',
            'meta_desc_en' => 'Integrated infrastructure services across Power, Water, Ports & Storage, and Logistics through PT Chandra Daya Investasi Tbk (CDI).',
            'meta_desc_id' => 'Layanan infrastruktur terintegrasi di bidang Daya, Air, Pelabuhan & Penyimpanan, serta Logistik melalui PT Chandra Daya Investasi Tbk (CDI).',
        ],
        'blocks' => $call('infrastructureBlocks'),
    ],
    [
        'slug' => 'our-business-v2-mobility-solutions',
        'title' => 'Mobility Solutions',
        'title_en' => 'Mobility Solutions',
        'site_url' => '/our-business-v2/mobility-solutions',
        'seo' => [
            'meta_title_en' => 'Mobility Solutions | Chandra Asri Group',
            'meta_title_id' => 'Solusi Mobilitas | Chandra Asri Group',
            'meta_desc_en' => 'Driving connectivity through effective mobility solutions across fuel retail, aviation fuels, and automotive mobility.',
            'meta_desc_id' => 'Mendorong konektivitas melalui solusi mobilitas yang efektif di ritel bahan bakar, bahan bakar aviasi, dan mobilitas otomotif.',
        ],
        'blocks' => $call('mobilityBlocks'),
    ],
    [
        'slug' => 'our-business-v2-shared-service',
        'title' => 'Shared Service',
        'title_en' => 'Shared Service',
        'site_url' => '/our-business-v2/shared-service',
        'seo' => [
            'meta_title_en' => 'Shared Service | Chandra Asri Group',
            'meta_title_id' => 'Layanan Bersama | Chandra Asri Group',
            'meta_desc_en' => 'PT Chandra Asri Sentral Solusi (CASS) empowering Chandra Asri Group growth through integrated corporate back-office solutions.',
            'meta_desc_id' => 'PT Chandra Asri Sentral Solusi (CASS) memberdayakan pertumbuhan Chandra Asri Group melalui solusi back-office korporat terintegrasi.',
        ],
        'blocks' => $call('sharedServiceBlocks'),
    ],
];

$now = date('Y-m-d H:i:s');
$defaultUserId = (int) ($pdo->query('SELECT id FROM users ORDER BY id ASC LIMIT 1')->fetchColumn() ?: 1);

// Clean up duplicate rows previously created with auto-generated slugs and null template
$pdo->exec("DELETE FROM posts WHERE type = 'page' AND slug LIKE 'our-business-v2-overview%'");

$findStmt = $pdo->prepare('SELECT id FROM posts WHERE slug = ? AND type = ? LIMIT 1');
$insertPostStmt = $pdo->prepare(
    'INSERT INTO posts (type, title, title_en, slug, slug_en, site_url, template, status, user_id, published_at, created_at, updated_at, deleted_at)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NULL)'
);
$updatePostStmt = $pdo->prepare(
    'UPDATE posts SET title = ?, title_en = ?, slug_en = ?, site_url = ?, template = ?, status = ?, user_id = COALESCE(user_id, ?), published_at = ?, updated_at = ?, deleted_at = NULL WHERE id = ?'
);
$upsertMetaFind = $pdo->prepare('SELECT id FROM post_metas WHERE post_id = ? AND section = ? AND `key` = ? LIMIT 1');
$insertMetaStmt = $pdo->prepare(
    'INSERT INTO post_metas (post_id, section, `key`, type, value, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?)'
);
$updateMetaStmt = $pdo->prepare('UPDATE post_metas SET type = ?, value = ?, updated_at = ? WHERE id = ?');

$findExtraMeta = $pdo->prepare('SELECT id FROM metas WHERE `key` = ? AND model_id = ? LIMIT 1');
$insertExtraMeta = $pdo->prepare('INSERT INTO metas (id, `key`, value, model_type, model_id) VALUES (?, ?, ?, ?, ?)');
$updateExtraMeta = $pdo->prepare('UPDATE metas SET value = ? WHERE id = ?');

$uuidV4 = static function (): string {
    $data = random_bytes(16);
    $data[6] = chr((ord($data[6]) & 0x0f) | 0x40);
    $data[8] = chr((ord($data[8]) & 0x3f) | 0x80);
    return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
};

$upsertExtraMeta = static function (int $postId, string $key, string $value) use (
    $findExtraMeta,
    $insertExtraMeta,
    $updateExtraMeta,
    $uuidV4
): void {
    $findExtraMeta->execute([$key, (string) $postId]);
    $existingId = $findExtraMeta->fetchColumn();
    if ($existingId) {
        $updateExtraMeta->execute([$value, $existingId]);
    } else {
        $insertExtraMeta->execute([$uuidV4(), $key, $value, 'App\\Domains\\Post\\Models\\Post', (string) $postId]);
    }
};

$upsertMeta = static function (int $postId, string $section, string $key, string $type, string $value) use (
    $upsertMetaFind,
    $insertMetaStmt,
    $updateMetaStmt,
    $now
): void {
    $upsertMetaFind->execute([$postId, $section, $key]);
    $existing = $upsertMetaFind->fetchColumn();
    if ($existing) {
        $updateMetaStmt->execute([$type, $value, $now, (int) $existing]);
    } else {
        $insertMetaStmt->execute([$postId, $section, $key, $type, $value, $now, $now]);
    }
};

foreach ($pages as $page) {
    $findStmt->execute([$page['slug'], 'page']);
    $postId = $findStmt->fetchColumn();

    if ($postId) {
        $postId = (int) $postId;
        $updatePostStmt->execute([
            $page['title'],
            $page['title_en'],
            $page['slug'],
            $page['site_url'],
            'component_page',
            'publish',
            $defaultUserId,
            $now,
            $now,
            $postId,
        ]);
    } else {
        $insertPostStmt->execute([
            'page',
            $page['title'],
            $page['title_en'],
            $page['slug'],
            $page['slug'],
            $page['site_url'],
            'component_page',
            'publish',
            $defaultUserId,
            $now,
            $now,
            $now,
        ]);
        $postId = (int) $pdo->lastInsertId();
    }

    $blocksJson = json_encode($page['blocks'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    $upsertMeta($postId, 'page_blocks', 'blocks', 'textarea', $blocksJson);
    $upsertExtraMeta($postId, 'template', 'component_page');

    foreach ($page['seo'] as $seoKey => $seoVal) {
        $upsertMeta($postId, 'seo_meta', $seoKey, 'text', $seoVal);
    }

    echo "Seeded: {$page['slug']} (id={$postId}, template=component_page)\n";
}
