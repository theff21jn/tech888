<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/seo.php';

$slug = trim($_GET['slug'] ?? '');
if ($slug === '') {
    header('Location: ' . seo_url('/portfolio'));
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM portfolio WHERE slug = :s LIMIT 1");
$stmt->execute([':s' => $slug]);
$item = $stmt->fetch();

if (!$item) {
    http_response_code(404);
    $seo_overrides = ['meta_title' => 'ไม่พบผลงานที่ค้นหา', 'robots' => 'noindex,follow'];
    require_once __DIR__ . '/includes/header.php';
    echo '<section class="py-24 text-center"><h1 class="text-3xl font-bold">ไม่พบผลงานที่ค้นหา</h1>'
        . '<p class="text-slate-500 mt-3">โครงการที่คุณค้นหาอาจถูกนำออกแล้ว</p>'
        . '<a href="' . e(seo_url('/portfolio')) . '" class="mt-6 inline-block bg-brand-600 text-white px-6 py-3 rounded-full">ดูผลงานทั้งหมด</a></section>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$seo_page_key  = 'portfolio';
$seo_overrides = [
    'meta_title'       => $item['meta_title'] ?: $item['title'],
    'meta_description' => $item['meta_description'] ?: mb_substr(strip_tags($item['description'] ?? ''), 0, 160),
    'og_image'         => $item['image_url'] ?: '',
    'canonical_url'    => seo_url('/portfolio/' . $item['slug']),
];

require_once __DIR__ . '/includes/header.php';

// JSON-LD: Breadcrumb + CreativeWork (project)
seo_render_jsonld(seo_breadcrumb_jsonld([
    ['name' => 'หน้าแรก', 'url' => '/'],
    ['name' => 'ผลงาน',   'url' => '/portfolio'],
    ['name' => $item['title'], 'url' => '/portfolio/' . $item['slug']],
]));
seo_render_jsonld([
    '@context'    => 'https://schema.org',
    '@type'       => 'CreativeWork',
    'name'        => $item['title'],
    'description' => $item['description'],
    'image'       => $item['image_url'],
    'locationCreated' => ['@type' => 'Place', 'name' => $item['location']],
    'creator'     => ['@type' => 'Organization', 'name' => seo_g('site_name')],
]);
?>

<nav class="sticky top-0 z-40 bg-white/75 backdrop-blur-xl border-b border-slate-200/60">
    <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
        <a href="<?= e(seo_url('/')) ?>" class="flex items-center gap-2.5">
            <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-brand-400 to-brand-600 flex items-center justify-center text-white shadow-glow">
                <i data-lucide="sun" class="w-5 h-5"></i>
            </div>
            <span class="text-lg font-bold text-slate-900"><?= e(SITE_NAME) ?></span>
        </a>
        <a href="<?= e(seo_url('/#quote')) ?>" class="bg-slate-900 hover:bg-brand-600 text-white text-sm font-semibold px-5 py-2.5 rounded-full transition">
            ขอใบเสนอราคา
        </a>
    </div>
</nav>

<article class="py-12 md:py-16">
    <div class="max-w-5xl mx-auto px-6">
        <nav class="text-sm text-slate-500 mb-4" aria-label="Breadcrumb">
            <a href="<?= e(seo_url('/')) ?>" class="hover:text-brand-600">หน้าแรก</a>
            <span class="mx-2">/</span>
            <a href="<?= e(seo_url('/portfolio')) ?>" class="hover:text-brand-600">ผลงาน</a>
            <span class="mx-2">/</span>
            <span class="text-slate-700"><?= e($item['title']) ?></span>
        </nav>

        <header class="mb-8">
            <span class="inline-flex items-center gap-1.5 bg-brand-50 text-brand-700 text-xs font-semibold px-2.5 py-1 rounded-full">
                <i data-lucide="zap" class="w-3 h-3"></i>
                <?= number_format((float)$item['capacity_kw'], 2) ?> kW
            </span>
            <h1 class="mt-3 text-3xl md:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight">
                <?= e($item['title']) ?>
            </h1>
            <p class="mt-3 text-slate-500 flex items-center gap-2">
                <i data-lucide="map-pin" class="w-4 h-4"></i>
                <?= e($item['location']) ?>
            </p>
        </header>

        <?php if ($item['image_url']): ?>
        <figure class="rounded-3xl overflow-hidden shadow-xl mb-8">
            <img src="<?= e($item['image_url']) ?>" alt="<?= e($item['image_alt'] ?: $item['title']) ?>"
                 class="w-full h-auto object-cover">
        </figure>
        <?php endif; ?>

        <div class="prose prose-slate max-w-none text-slate-700 leading-relaxed">
            <?= nl2br(e($item['description'])) ?>
        </div>

        <div class="mt-12 p-6 md:p-8 bg-gradient-to-br from-brand-50 to-emerald-50 border border-brand-200 rounded-3xl flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-slate-900">สนใจติดตั้งระบบแบบนี้?</h2>
                <p class="text-slate-600 mt-1">ขอใบเสนอราคาฟรี ทีมงานติดต่อกลับใน 24 ชม.</p>
            </div>
            <a href="<?= e(seo_url('/#quote')) ?>" class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-700 text-white font-semibold px-6 py-3 rounded-full transition">
                ขอใบเสนอราคา
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>
    </div>
</article>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
