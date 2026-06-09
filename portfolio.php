<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/seo.php';

$seo_page_key = 'portfolio';
$items = $pdo->query("SELECT * FROM portfolio ORDER BY featured DESC, id DESC")->fetchAll();

require_once __DIR__ . '/includes/header.php';

// Breadcrumb JSON-LD
seo_render_jsonld(seo_breadcrumb_jsonld([
    ['name' => 'หน้าแรก', 'url' => '/'],
    ['name' => 'ผลงาน',   'url' => '/portfolio'],
]));

// ItemList JSON-LD for portfolio
$item_list = [];
foreach ($items as $i => $p) {
    $item_list[] = [
        '@type'    => 'ListItem',
        'position' => $i + 1,
        'url'      => seo_url('/portfolio/' . ($p['slug'] ?: ('project-' . $p['id']))),
        'name'     => $p['title'],
    ];
}
seo_render_jsonld([
    '@context' => 'https://schema.org',
    '@type'    => 'ItemList',
    'itemListElement' => $item_list,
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

<section class="py-16 bg-slate-50">
    <div class="max-w-7xl mx-auto px-6">
        <nav class="text-sm text-slate-500 mb-4" aria-label="Breadcrumb">
            <a href="<?= e(seo_url('/')) ?>" class="hover:text-brand-600">หน้าแรก</a>
            <span class="mx-2">/</span>
            <span class="text-slate-700">ผลงาน</span>
        </nav>
        <h1 class="text-3xl md:text-4xl font-bold text-slate-900 tracking-tight">ผลงานติดตั้งโซลาร์เซลล์ทั้งหมด</h1>
        <p class="text-slate-600 mt-3 max-w-2xl">โครงการติดตั้งระบบโซลาร์เซลล์ที่เราดำเนินการสำเร็จ ครอบคลุมบ้านพักอาศัย เชิงพาณิชย์ และอุตสาหกรรม</p>

        <div class="mt-10 grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            <?php foreach ($items as $p):
                $slug = $p['slug'] ?: ('project-' . $p['id']);
            ?>
                <a href="<?= e(seo_url('/portfolio/' . $slug)) ?>"
                   class="group block bg-white rounded-3xl shadow-soft border border-slate-100 overflow-hidden hover:-translate-y-1 hover:shadow-glow transition-all">
                    <div class="aspect-video bg-slate-100 relative overflow-hidden">
                        <?php if ($p['image_url']): ?>
                            <img src="<?= e($p['image_url']) ?>" alt="<?= e($p['image_alt'] ?: $p['title']) ?>" loading="lazy"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <?php endif; ?>
                    </div>
                    <div class="p-5">
                        <span class="inline-flex items-center gap-1.5 bg-brand-50 text-brand-700 text-xs font-semibold px-2.5 py-1 rounded-full">
                            <i data-lucide="zap" class="w-3 h-3"></i>
                            <?= number_format((float)$p['capacity_kw'], 2) ?> kW
                        </span>
                        <h2 class="mt-3 text-lg font-bold text-slate-900 leading-tight"><?= e($p['title']) ?></h2>
                        <p class="text-sm text-slate-500 mt-1.5 flex items-center gap-1.5">
                            <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                            <?= e($p['location']) ?>
                        </p>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
