<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/seo.php';
require_once __DIR__ . '/includes/customer_auth.php';

$seo_page_key = 'home';

// Top 4 bestsellers (highlight section)
$bestsellers = $pdo->query(
    "SELECT * FROM products WHERE is_active = 1
     ORDER BY is_featured DESC, sold_count DESC, sort_order ASC
     LIMIT 4"
)->fetchAll();

// All active products grouped by platform
$all_products = $pdo->query(
    "SELECT * FROM products WHERE is_active = 1
     ORDER BY platform ASC, is_featured DESC, sort_order ASC, sold_count DESC, id ASC"
)->fetchAll();

// Group by platform (preserve order: facebook → instagram → tiktok → youtube → twitter → other)
$platform_order = ['facebook','instagram','tiktok','youtube','twitter','other'];
$by_platform = [];
foreach ($all_products as $p) {
    $by_platform[$p['platform']][] = $p;
}
// Sort groups by predefined order
$grouped = [];
foreach ($platform_order as $pf) {
    if (!empty($by_platform[$pf])) {
        $grouped[$pf] = $by_platform[$pf];
        unset($by_platform[$pf]);
    }
}
foreach ($by_platform as $pf => $list) $grouped[$pf] = $list;

// Platform list for filter pills
$platforms = array_map(fn($pf, $items) => ['platform' => $pf, 'n' => count($items)],
                       array_keys($grouped), $grouped);

// Reviews and FAQs (best-effort)
$reviews = []; $faqs = [];
try { $reviews = $pdo->query("SELECT * FROM reviews WHERE is_published = 1 ORDER BY is_featured DESC, sort_order ASC LIMIT 8")->fetchAll(); } catch (Throwable $e) {}
try { $faqs    = $pdo->query("SELECT * FROM faqs    WHERE is_published = 1 ORDER BY sort_order ASC LIMIT 12")->fetchAll(); } catch (Throwable $e) {}

require_once __DIR__ . '/includes/header.php';

seo_render_jsonld([
    '@context' => 'https://schema.org',
    '@type'    => 'WebSite',
    'name'     => seo_g('site_name', 'SMM Boost'),
    'url'      => seo_url('/'),
    'inLanguage' => 'th-TH',
]);

if ($faqs) {
    seo_render_jsonld([
        '@context' => 'https://schema.org',
        '@type'    => 'FAQPage',
        'mainEntity' => array_map(fn($f) => [
            '@type' => 'Question', 'name' => $f['question'],
            'acceptedAnswer' => ['@type'=>'Answer','text'=>$f['answer']],
        ], $faqs),
    ]);
}
?>

<!-- ============ NAVBAR ============ -->
<nav class="sticky top-0 z-40 glass border-b border-glass">
    <div class="max-w-7xl mx-auto px-3 sm:px-6 h-16 flex items-center justify-between gap-2">
        <a href="#home" class="flex items-center gap-2 min-w-0">
            <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-2xl bg-grad-brand flex items-center justify-center text-white shadow-glow ring-1 ring-white/20 flex-shrink-0">
                <i data-lucide="rocket" class="w-4 h-4 sm:w-5 sm:h-5"></i>
            </div>
            <span class="text-base sm:text-lg font-display font-bold text-grad-brand truncate"><?= e(seo_g('site_name', 'SMM Boost')) ?></span>
        </a>
        <div class="hidden md:flex items-center gap-1 text-sm font-medium text-ink-600">
            <a href="#products"      class="px-3 py-2 rounded-xl hover:text-brand-600 hover:bg-white/60 transition">สินค้า</a>
            <a href="#how-it-works"  class="px-3 py-2 rounded-xl hover:text-cyanish-600 hover:bg-white/60 transition">ขั้นตอน</a>
            <a href="#reviews"       class="px-3 py-2 rounded-xl hover:text-emeraldish-600 hover:bg-white/60 transition">รีวิว</a>
            <a href="#faq"           class="px-3 py-2 rounded-xl hover:text-brand-600 hover:bg-white/60 transition">FAQ</a>
        </div>
        <div class="flex items-center gap-1.5 sm:gap-2 flex-shrink-0">
            <?php if (customer_logged_in()): ?>
            <a href="customer/account.php" class="hidden sm:inline-flex items-center gap-1.5 text-sm font-semibold text-ink-700 bg-white/70 backdrop-blur border border-ink-200/70 hover:border-brand-300 px-3 sm:px-4 py-2 rounded-full transition">
                <i data-lucide="wallet" class="w-4 h-4 text-brand-600"></i>
                ฿<?= number_format(customer_balance()) ?>
            </a>
            <a href="customer/account.php" class="btn-grad px-3 sm:px-4 py-2 text-sm rounded-full">
                <i data-lucide="user" class="w-4 h-4"></i>
                <span class="hidden sm:inline"><?= e($_SESSION['customer_name'] ?? 'บัญชี') ?></span>
            </a>
            <?php else: ?>
            <a href="customer/login.php" class="hidden sm:inline-flex items-center text-sm font-semibold text-ink-600 hover:text-brand-600 px-3 py-2 transition">เข้าสู่ระบบ</a>
            <a href="customer/register.php" class="btn-grad px-4 sm:px-5 py-2 sm:py-2.5 text-xs sm:text-sm rounded-full">
                สมัครฟรี <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- ============ HERO ============ -->
<section id="home" class="relative overflow-hidden">
    <div class="blob blob-brand   w-[640px] h-[640px] -top-44 -left-40 opacity-45"></div>
    <div class="blob blob-cyan    w-[540px] h-[540px] top-20 -right-32 opacity-40"></div>
    <div class="blob blob-emerald w-[380px] h-[380px] bottom-0 left-1/3 opacity-25"></div>

    <div class="relative max-w-7xl mx-auto px-6 py-20 md:py-28 grid lg:grid-cols-12 gap-12 items-center">
        <div class="lg:col-span-7" data-reveal>
            <span class="section-eyebrow">
                <i data-lucide="sparkles" class="w-3 h-3"></i> Modern SMM Platform
            </span>
            <h1 class="font-display text-4xl md:text-5xl lg:text-6xl font-extrabold text-ink-900 leading-[1.05] tracking-tight mt-5">
                ปั้น Social Media<br>
                <span class="text-grad-brand">โตแบบก้าวกระโดด</span>
            </h1>
            <p class="mt-6 text-lg text-ink-600 leading-relaxed max-w-xl">
                บริการ SMM ครบวงจรสำหรับ Facebook, Instagram, TikTok, YouTube — Followers จริง, Likes ปลอดภัย, Views ส่งทันที ราคาดีที่สุด รับประกัน 30 วัน
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="#products" class="btn-grad group px-7 py-3.5 text-sm rounded-full">
                    ดูสินค้าทั้งหมด <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition"></i>
                </a>
                <a href="customer/register.php" class="btn-glass px-7 py-3.5 text-sm rounded-full">
                    <i data-lucide="gift" class="w-4 h-4 text-emeraldish-600"></i> สมัครรับเครดิตฟรี
                </a>
            </div>
            <!-- Stats strip -->
            <div class="mt-12 grid grid-cols-3 gap-3 md:gap-5 max-w-xl">
                <?php
                $hero_stats = [
                    ['50000', '+', 'ออเดอร์สำเร็จ', 'trending-up',    'text-brand-600',     'from-brand-50'],
                    ['98',    '%', 'ลูกค้าพึงพอใจ',  'heart',           'text-cyanish-600',   'from-cyan-50'],
                    ['24',    '/7','บริการตลอด',     'headphones',      'text-emeraldish-600','from-emerald-50'],
                ];
                foreach ($hero_stats as [$num, $suf, $lbl, $ic, $cl, $bg]):
                ?>
                <div class="glass-card p-4 md:p-5 relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br <?= $bg ?> to-transparent opacity-60 pointer-events-none"></div>
                    <div class="relative">
                        <i data-lucide="<?= $ic ?>" class="w-4 h-4 <?= $cl ?> mb-1.5"></i>
                        <div class="font-display text-2xl md:text-3xl font-extrabold text-ink-900 tracking-tight">
                            <span data-count="<?= $num ?>">0</span><span class="<?= $cl ?>"><?= $suf ?></span>
                        </div>
                        <div class="text-[11px] text-ink-500 mt-0.5"><?= e($lbl) ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Live activity feed — glass card with floating mockup -->
        <div class="lg:col-span-5 relative anim-fade-up" style="animation-delay:.15s">
            <div class="absolute -inset-6 bg-grad-brand rounded-[3rem] opacity-20 blur-3xl -rotate-2"></div>
            <div class="relative glass-strong rounded-4xl p-6 anim-float">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <div class="text-[10px] text-ink-500 font-bold uppercase tracking-[0.14em]">Live Activity</div>
                        <div class="font-display text-base text-ink-900 font-bold">ออเดอร์ล่าสุด</div>
                    </div>
                    <span class="inline-flex items-center gap-1.5 text-[11px] text-emerald-700 font-bold bg-emerald-50 border border-emerald-200 px-2.5 py-1 rounded-full">
                        <span class="relative flex w-1.5 h-1.5">
                            <span class="absolute inset-0 rounded-full bg-emerald-400 animate-ping opacity-60"></span>
                            <span class="relative rounded-full w-1.5 h-1.5 bg-emerald-500"></span>
                        </span>
                        LIVE
                    </span>
                </div>
                <div class="space-y-2.5" id="live-feed">
                    <?php
                    $recent = $pdo->query("SELECT name, sold_count, platform FROM products WHERE is_active=1 ORDER BY updated_at DESC LIMIT 4")->fetchAll();
                    foreach ($recent as $p):
                        $pm = platform_meta($p['platform']);
                    ?>
                    <div class="flex items-center gap-3 p-3 bg-white/70 backdrop-blur border border-ink-100 rounded-2xl hover:border-brand-200 transition">
                        <div class="w-10 h-10 rounded-2xl bg-gradient-to-br <?= $pm[2] ?> flex items-center justify-center text-white flex-shrink-0 ring-1 ring-white/30 shadow-sm">
                            <i data-lucide="<?= $pm[1] ?>" class="w-4 h-4"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="text-sm font-semibold text-ink-900 truncate"><?= e($p['name']) ?></div>
                            <div class="text-xs text-ink-500"><?= number_format($p['sold_count']) ?> ขายแล้ว</div>
                        </div>
                        <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-500 flex-shrink-0"></i>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============ TRUST BAR ============ -->
<section class="relative">
    <div class="max-w-7xl mx-auto px-6">
        <div class="glass rounded-3xl py-5 px-6">
            <div class="flex flex-wrap justify-center items-center gap-x-8 gap-y-3 text-ink-600 text-sm font-semibold">
                <?php
                $trusts = [
                    ['shield-check','text-brand-600',     'ปลอดภัย ไม่โดนแบน'],
                    ['zap',         'text-cyanish-600',   'ส่งเร็วทันใจ'],
                    ['refresh-cw',  'text-emeraldish-600','รับประกัน 30 วัน'],
                    ['headphones',  'text-brand-600',     'Support 24/7'],
                    ['qr-code',     'text-cyanish-600',   'พร้อมเพย์'],
                ];
                foreach ($trusts as [$ic,$cl,$tx]):
                ?>
                <span class="flex items-center gap-2"><i data-lucide="<?= $ic ?>" class="w-4 h-4 <?= $cl ?>"></i> <?= e($tx) ?></span>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<?php
// ===== Render single product card (reusable) =====
$render_product = function ($p, $i = 0) {
    $pm = platform_meta($p['platform']);
    $stock_pct = $p['stock'] > 0 ? min(100, max(5, $p['stock'] / max(1, $p['stock'] + $p['sold_count']) * 100)) : 0;
    $low_stock = $p['stock'] <= 5000 && $p['stock'] > 0;
    $out = $p['stock'] <= 0;
    $href = customer_logged_in() ? 'product.php?slug=' . urlencode($p['slug']) : 'customer/login.php?redirect=product&slug=' . urlencode($p['slug']);
    ?>
    <article class="product-card neo-card overflow-hidden group flex flex-col"
             data-platform="<?= e($p['platform']) ?>">
        <a href="<?= e($href) ?>" class="block flex flex-col flex-1">
            <div class="aspect-[4/3] relative bg-gradient-to-br <?= $pm[2] ?> overflow-hidden">
                <?php if ($p['image_url']): ?>
                <img src="<?= e($p['image_url']) ?>" alt="<?= e($p['name']) ?>" loading="lazy"
                     class="w-full h-full object-cover opacity-95 group-hover:scale-110 transition-transform duration-700">
                <?php else: ?>
                <div class="absolute inset-0 flex items-center justify-center text-white/40">
                    <i data-lucide="<?= $pm[1] ?>" class="w-20 h-20"></i>
                </div>
                <?php endif; ?>
                <!-- Glass platform pill -->
                <div class="absolute top-3 left-3 flex items-center gap-2">
                    <span class="inline-flex items-center gap-1 bg-white/90 backdrop-blur text-xs font-bold px-2.5 py-1 rounded-full shadow-sm text-ink-800">
                        <i data-lucide="<?= $pm[1] ?>" class="w-3 h-3"></i>
                        <?= e($pm[0]) ?>
                    </span>
                    <?php if ($p['original_price'] && $p['original_price'] > $p['price']): ?>
                    <span class="bg-rose-500 text-white text-[10px] font-bold px-2 py-1 rounded-full shadow">
                        -<?= round((1 - $p['price']/$p['original_price']) * 100) ?>%
                    </span>
                    <?php endif; ?>
                </div>
                <?php if ($p['is_featured']): ?>
                <div class="absolute top-3 right-3 bg-amber-400 text-amber-900 text-[10px] font-bold px-2 py-1 rounded-full inline-flex items-center gap-1 shadow">
                    <i data-lucide="star" class="w-3 h-3 fill-amber-900"></i> ขายดี
                </div>
                <?php endif; ?>
                <!-- Bottom fade gradient -->
                <div class="absolute inset-x-0 bottom-0 h-12 bg-gradient-to-t from-black/15 to-transparent"></div>
            </div>
            <div class="p-5 flex flex-col flex-1">
                <div class="text-[10px] font-bold uppercase tracking-[0.14em] <?= $pm[3] ?> px-2 py-0.5 rounded inline-block mb-2 self-start">
                    <?= e(service_label($p['service_type'])) ?>
                </div>
                <h3 class="font-display font-bold text-ink-900 leading-tight mb-1 line-clamp-2"><?= e($p['name']) ?></h3>
                <p class="text-xs text-ink-500 mb-3"><?= e($p['unit_label']) ?></p>
                <div class="flex items-baseline gap-2 mb-4">
                    <span class="font-display text-2xl font-extrabold text-grad-brand">฿<?= number_format($p['price']) ?></span>
                    <?php if ($p['original_price'] && $p['original_price'] > $p['price']): ?>
                    <span class="text-xs text-ink-400 line-through">฿<?= number_format($p['original_price']) ?></span>
                    <?php endif; ?>
                </div>
                <div class="space-y-2 mb-3">
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-ink-500 flex items-center gap-1"><i data-lucide="trending-up" class="w-3 h-3"></i> ขายแล้ว</span>
                        <span class="font-bold text-ink-800"><?= number_format($p['sold_count']) ?></span>
                    </div>
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-ink-500 flex items-center gap-1"><i data-lucide="package" class="w-3 h-3"></i> คงเหลือ</span>
                        <span class="font-bold <?= $out ? 'text-rose-600' : ($low_stock ? 'text-amber-600' : 'text-emerald-600') ?>">
                            <?= $out ? 'หมด' : number_format($p['stock']) ?>
                        </span>
                    </div>
                    <?php if (!$out): ?>
                    <div class="h-1 bg-ink-100 rounded-full overflow-hidden">
                        <div class="h-full <?= $low_stock ? 'bg-amber-400' : 'bg-grad-brand' ?> rounded-full" style="width: <?= $stock_pct ?>%"></div>
                    </div>
                    <?php endif; ?>
                </div>
                <?php if ($p['delivery_time']): ?>
                <div class="text-xs text-ink-500 flex items-center gap-1.5 mb-3">
                    <i data-lucide="zap" class="w-3 h-3 text-cyanish-600"></i> ส่งภายใน <?= e($p['delivery_time']) ?>
                </div>
                <?php endif; ?>
                <div class="mt-auto">
                <?php if ($out): ?>
                <button disabled class="w-full bg-ink-100 text-ink-400 font-semibold py-2.5 rounded-xl cursor-not-allowed">สินค้าหมด</button>
                <?php else: ?>
                <span class="block w-full text-center bg-ink-900 group-hover:bg-grad-brand text-white font-semibold py-2.5 rounded-xl transition-all flex items-center justify-center gap-1.5">
                    สั่งซื้อทันที <i data-lucide="arrow-right" class="w-3.5 h-3.5 opacity-0 group-hover:opacity-100 group-hover:translate-x-1 transition-all"></i>
                </span>
                <?php endif; ?>
                </div>
            </div>
        </a>
    </article>
    <?php
};
?>

<!-- ============ BESTSELLERS (Top 4) ============ -->
<?php if ($bestsellers): ?>
<section id="bestsellers" class="py-20 relative">
    <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-brand-300/40 to-transparent"></div>
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center max-w-2xl mx-auto mb-10" data-reveal>
            <span class="section-eyebrow">
                <i data-lucide="flame" class="w-3 h-3 text-rose-500"></i>
                Top sellers
            </span>
            <h2 class="font-display text-3xl md:text-4xl font-extrabold text-ink-900 mt-3 tracking-tight">บูสต์ Social Media ของคุณ</h2>
            <p class="text-ink-500 mt-2">ที่ลูกค้าเลือกใช้มากที่สุด · ส่งเร็ว · รับประกัน</p>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <?php foreach ($bestsellers as $p) $render_product($p); ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ============ ALL PRODUCTS (grouped by platform) ============ -->
<?php
// แสดงสูงสุด N รายการต่อ platform แล้วซ่อนที่เหลือไว้ ให้กดเปิด
$preview_per_platform = 4;
$total_products = array_sum(array_map('count', $grouped));
?>
<section id="products" class="py-20 relative">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center max-w-2xl mx-auto mb-8" data-reveal>
            <span class="section-eyebrow"><i data-lucide="layout-grid" class="w-3 h-3"></i> Catalog</span>
            <h2 class="font-display text-3xl md:text-4xl font-extrabold text-ink-900 mt-3 tracking-tight">เลือกตามแพลตฟอร์มที่คุณใช้</h2>
            <p class="text-ink-500 mt-2"><?= number_format($total_products) ?> รายการ · กรองได้ตามต้องการ</p>
        </div>

        <!-- Platform jump nav (sticky pill bar) -->
        <div class="sticky top-16 z-30 py-3 mb-8 glass rounded-2xl">
            <div class="flex gap-2 sm:flex-wrap sm:justify-center overflow-x-auto px-3 sm:px-4 pf-scroll">
                <a href="#products" class="pf-btn is-active inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-semibold transition whitespace-nowrap flex-shrink-0">
                    <i data-lucide="grid-2x2" class="w-3.5 h-3.5"></i> ทั้งหมด
                    <span class="opacity-70">(<?= number_format($total_products) ?>)</span>
                </a>
                <?php foreach ($grouped as $pf => $items): $pm = platform_meta($pf); ?>
                <a href="#group-<?= e($pf) ?>" class="pf-btn inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-semibold transition whitespace-nowrap flex-shrink-0">
                    <span class="w-4 h-4 rounded-full bg-gradient-to-br <?= $pm[2] ?> text-white flex items-center justify-center">
                        <i data-lucide="<?= $pm[1] ?>" class="w-2.5 h-2.5"></i>
                    </span>
                    <?= e($pm[0]) ?>
                    <span class="opacity-70">(<?= count($items) ?>)</span>
                </a>
                <?php endforeach; ?>
            </div>
        </div>

        <?php foreach ($grouped as $pf => $items):
            $pm = platform_meta($pf);
            $total = count($items);
            $preview = array_slice($items, 0, $preview_per_platform);
            $more    = array_slice($items, $preview_per_platform);
            $has_more = count($more) > 0;
        ?>
        <div id="group-<?= e($pf) ?>" class="mb-14 scroll-mt-32 platform-group" data-platform="<?= e($pf) ?>">
            <!-- Platform header card -->
            <div class="relative neo-card p-5 md:p-6 mb-6 overflow-hidden" data-reveal>
                <div class="absolute inset-0 bg-gradient-to-r <?= $pm[2] ?> opacity-[0.06] pointer-events-none"></div>
                <div class="relative flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br <?= $pm[2] ?> flex items-center justify-center text-white shadow-lift ring-1 ring-white/30 flex-shrink-0">
                        <i data-lucide="<?= $pm[1] ?>" class="w-6 h-6"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 class="font-display text-2xl font-extrabold text-ink-900 tracking-tight"><?= e($pm[0]) ?></h3>
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-sm text-ink-500 mt-0.5">
                            <span class="inline-flex items-center gap-1"><i data-lucide="package" class="w-3.5 h-3.5"></i> <?= $total ?> บริการ</span>
                            <?php
                            $sold_total = array_sum(array_column($items, 'sold_count'));
                            $min_price  = min(array_column($items, 'price'));
                            ?>
                            <?php if ($sold_total): ?>
                            <span class="hidden sm:inline text-ink-300">·</span>
                            <span class="hidden sm:inline-flex items-center gap-1"><i data-lucide="trending-up" class="w-3.5 h-3.5"></i> <?= number_format($sold_total) ?> ขายแล้ว</span>
                            <?php endif; ?>
                            <span class="hidden sm:inline text-ink-300">·</span>
                            <span class="hidden sm:inline-flex items-center gap-1">เริ่มต้น <span class="font-bold text-grad-brand">฿<?= number_format($min_price) ?></span></span>
                        </div>
                    </div>
                    <?php if ($has_more): ?>
                    <button type="button" class="js-toggle-group btn-glass hidden sm:inline-flex px-4 py-2 text-xs rounded-full flex-shrink-0"
                            data-target="#group-<?= e($pf) ?>" data-more-count="<?= count($more) ?>">
                        ดูทั้งหมด (<?= $total ?>)
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform js-chevron"></i>
                    </button>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Preview grid -->
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <?php foreach ($preview as $p) $render_product($p); ?>
            </div>

            <?php if ($has_more): ?>
            <!-- Hidden extras — toggled by button -->
            <div class="js-more-items mt-5 grid sm:grid-cols-2 lg:grid-cols-4 gap-5 hidden">
                <?php foreach ($more as $p) $render_product($p); ?>
            </div>

            <!-- Mobile/secondary CTA -->
            <div class="mt-6 flex justify-center">
                <button type="button" class="js-toggle-group btn-glass sm:hidden inline-flex px-6 py-3 text-sm rounded-full"
                        data-target="#group-<?= e($pf) ?>" data-more-count="<?= count($more) ?>">
                    <span class="js-toggle-text">ดูเพิ่มอีก <?= count($more) ?> รายการ</span>
                    <i data-lucide="chevron-down" class="w-4 h-4 transition-transform js-chevron"></i>
                </button>
            </div>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>

        <?php if (empty($grouped)): ?>
        <div class="neo-card p-16 text-center text-ink-400">
            <div class="w-16 h-16 rounded-2xl bg-grad-brand-soft flex items-center justify-center mx-auto mb-3">
                <i data-lucide="package" class="w-8 h-8 text-brand-400"></i>
            </div>
            <p>ยังไม่มีสินค้าในระบบ</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- ============ HOW IT WORKS ============ -->
<section id="how-it-works" class="py-20 relative overflow-hidden">
    <div class="blob blob-brand   w-[420px] h-[420px] -top-32 -left-32 opacity-25"></div>
    <div class="blob blob-emerald w-[360px] h-[360px] bottom-0 -right-20 opacity-25"></div>
    <div class="relative max-w-5xl mx-auto px-6">
        <div class="text-center max-w-2xl mx-auto mb-12" data-reveal>
            <span class="section-eyebrow"><i data-lucide="zap" class="w-3 h-3"></i> Easy to use</span>
            <h2 class="font-display text-3xl md:text-4xl font-extrabold text-ink-900 mt-3 tracking-tight">3 ขั้นตอน เริ่มใช้ทันที</h2>
        </div>

        <div class="grid md:grid-cols-3 gap-5 relative">
            <!-- Connecting line (decorative) -->
            <div class="hidden md:block absolute top-12 left-[16%] right-[16%] h-px bg-gradient-to-r from-brand-300 via-cyanish-500 to-emerald-400 opacity-50"></div>
            <?php
            $steps = [
                ['user-plus', '1. สมัครสมาชิก', 'สมัครฟรี — อีเมล/username/password ใช้เวลาไม่ถึง 30 วินาที', 'from-brand-500 to-brand-600', 'shadow-glow'],
                ['qr-code',   '2. เติมเครดิต',  'โอนผ่านพร้อมเพย์ + อัปโหลดสลิป — ระบบอนุมัติเร็ว ภายใน 1-15 นาที', 'from-cyan-500 to-cyan-600', 'shadow-glow-cyan'],
                ['rocket',    '3. สั่งซื้อ',     'เลือกสินค้า → ใส่ลิงก์โพสต์/โปรไฟล์ → ระบบส่งงานทันที!', 'from-emerald-500 to-emerald-600', 'shadow-glow-emerald'],
            ];
            foreach ($steps as $i => [$icon, $title, $desc, $grad, $glow]): ?>
            <div class="glass-card p-6 relative" data-reveal data-reveal-delay="<?= $i * 100 ?>">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br <?= $grad ?> flex items-center justify-center text-white <?= $glow ?> mb-4 ring-1 ring-white/30">
                    <i data-lucide="<?= $icon ?>" class="w-6 h-6"></i>
                </div>
                <h3 class="font-display font-bold text-lg text-ink-900 mb-2"><?= e($title) ?></h3>
                <p class="text-sm text-ink-600 leading-relaxed"><?= e($desc) ?></p>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="mt-10 text-center">
            <a href="customer/register.php" class="btn-grad px-8 py-4 text-sm rounded-full">
                เริ่มต้นฟรีวันนี้ <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>
    </div>
</section>

<!-- ============ REVIEWS ============ -->
<?php if ($reviews): ?>
<section id="reviews" class="py-20 relative">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center max-w-2xl mx-auto mb-10" data-reveal>
            <span class="section-eyebrow"><i data-lucide="message-circle" class="w-3 h-3"></i> Testimonials</span>
            <h2 class="font-display text-3xl md:text-4xl font-extrabold text-ink-900 mt-3 tracking-tight">ลูกค้าจริง รีวิวจริง</h2>
        </div>
        <div class="reviews-track relative">
            <button type="button" class="reviews-nav reviews-prev" aria-label="ก่อนหน้า"><i data-lucide="chevron-left" class="w-5 h-5"></i></button>
            <div class="reviews-scroll" id="reviews-scroll">
                <?php foreach ($reviews as $r): ?>
                <article class="review-card glass-card p-6">
                    <div class="flex items-center gap-1 mb-3">
                        <?php for ($s=1; $s<=5; $s++): ?>
                        <i data-lucide="star" class="w-4 h-4 <?= $s <= (int)$r['rating'] ? 'fill-amber-400 text-amber-400' : 'text-ink-200' ?>"></i>
                        <?php endfor; ?>
                    </div>
                    <p class="text-ink-700 leading-relaxed text-[15px] mb-5 italic">"<?= e($r['content']) ?>"</p>
                    <div class="flex items-center gap-3 pt-4 border-t border-ink-100">
                        <div class="w-10 h-10 rounded-full bg-grad-brand text-white flex items-center justify-center font-bold shadow-glow ring-1 ring-white/20">
                            <?= e(mb_substr($r['customer_name'], 0, 1)) ?>
                        </div>
                        <div class="min-w-0">
                            <div class="font-display font-semibold text-ink-900 truncate"><?= e($r['customer_name']) ?></div>
                            <div class="text-xs text-ink-500 truncate"><?= e($r['customer_role'] ?: 'ลูกค้า') ?></div>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
            <button type="button" class="reviews-nav reviews-next" aria-label="ถัดไป"><i data-lucide="chevron-right" class="w-5 h-5"></i></button>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ============ FAQ ============ -->
<?php if ($faqs): ?>
<section id="faq" class="py-20 relative overflow-hidden">
    <div class="blob blob-cyan w-[400px] h-[400px] top-20 -right-32 opacity-25"></div>
    <div class="relative max-w-3xl mx-auto px-6">
        <div class="text-center max-w-2xl mx-auto mb-10" data-reveal>
            <span class="section-eyebrow"><i data-lucide="help-circle" class="w-3 h-3"></i> FAQ</span>
            <h2 class="font-display text-3xl md:text-4xl font-extrabold text-ink-900 mt-3 tracking-tight">คำถามที่พบบ่อย</h2>
        </div>
        <div class="space-y-3">
            <?php foreach ($faqs as $f): ?>
            <details class="faq-item group glass-card overflow-hidden">
                <summary class="faq-q cursor-pointer flex items-center gap-4 p-5 list-none">
                    <div class="w-10 h-10 rounded-2xl bg-brand-50 group-open:bg-grad-brand text-brand-700 group-open:text-white flex items-center justify-center flex-shrink-0 transition-all ring-1 ring-brand-100">
                        <i data-lucide="help-circle" class="w-4 h-4 group-open:hidden"></i>
                        <i data-lucide="check" class="w-4 h-4 hidden group-open:block"></i>
                    </div>
                    <h3 class="flex-1 font-display font-semibold text-ink-900 text-[15px]"><?= e($f['question']) ?></h3>
                    <i data-lucide="chevron-down" class="w-5 h-5 text-ink-400 group-open:rotate-180 group-open:text-brand-600 transition-all"></i>
                </summary>
                <div class="px-5 pb-5 pl-[4.25rem] text-ink-600 leading-relaxed text-[15px]"><?= nl2br(e($f['answer'])) ?></div>
            </details>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ============ FINAL CTA ============ -->
<section class="py-20 relative overflow-hidden">
    <div class="absolute inset-0 bg-grad-brand"></div>
    <div class="absolute -top-40 -left-40 w-[600px] h-[600px] bg-white/15 rounded-full blur-3xl"></div>
    <div class="absolute -bottom-40 -right-40 w-[500px] h-[500px] bg-cyan-300/30 rounded-full blur-3xl"></div>
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_30%_20%,rgba(255,255,255,0.18),transparent_50%)]"></div>

    <div class="relative max-w-4xl mx-auto px-6 text-center text-white">
        <span class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-[0.15em] bg-white/15 backdrop-blur px-3 py-1 rounded-full border border-white/20">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-300 animate-pulse"></span> Ready to go
        </span>
        <h2 class="font-display text-3xl md:text-5xl font-extrabold tracking-tight mt-4 mb-4">พร้อมบูสต์ social ของคุณยัง?</h2>
        <p class="text-white/85 text-lg mb-8 max-w-2xl mx-auto">สมัครฟรี + เติมเครดิตเริ่ม ฿50 · เริ่มสั่งงานได้ภายใน 5 นาที</p>
        <div class="flex flex-wrap justify-center gap-3">
            <?php if (customer_logged_in()): ?>
            <a href="customer/account.php" class="inline-flex items-center gap-2 bg-white text-brand-700 hover:bg-ink-50 font-bold px-8 py-4 rounded-full shadow-lift transition hover:-translate-y-0.5">
                <i data-lucide="layout-dashboard" class="w-4 h-4"></i> ไปยังหน้าบัญชี
            </a>
            <?php else: ?>
            <a href="customer/register.php" class="inline-flex items-center gap-2 bg-white text-brand-700 hover:bg-ink-50 font-bold px-8 py-4 rounded-full shadow-lift transition hover:-translate-y-0.5">
                <i data-lucide="rocket" class="w-4 h-4"></i> สมัครฟรี
            </a>
            <a href="customer/login.php" class="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 backdrop-blur border border-white/30 font-semibold px-8 py-4 rounded-full transition">
                เข้าสู่ระบบ <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<style>
  /* Platform pill nav */
  .pf-btn {
    background: rgba(255, 255, 255, 0.7);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(148, 163, 184, 0.18);
    color: #475569;
  }
  .pf-btn:hover {
    background: rgba(255, 255, 255, 0.95);
    border-color: rgba(99, 102, 241, 0.4);
    color: #4f46e5;
  }
  .pf-btn.is-active {
    background-image: linear-gradient(135deg, #4f46e5 0%, #06b6d4 55%, #10b981 100%);
    color: #fff;
    border-color: transparent;
    box-shadow: 0 12px 28px -8px rgba(79, 70, 229, 0.45);
  }
  .pf-btn.is-active span { color: #fff; }
  .product-card.is-hidden { display: none; }
  .js-toggle-group.is-open .js-chevron { transform: rotate(180deg); }
  .pf-scroll { scrollbar-width: none; -ms-overflow-style: none; }
  .pf-scroll::-webkit-scrollbar { display: none; }
</style>

<script>
// Platform jump nav — smooth scroll + highlight active on scroll
(() => {
  const navBtns = document.querySelectorAll('.pf-btn');
  const groups  = Array.from(document.querySelectorAll('[id^="group-"]'));

  navBtns.forEach(btn => btn.addEventListener('click', (e) => {
    const href = btn.getAttribute('href') || '';
    if (!href.startsWith('#')) return;
    e.preventDefault();
    const el = href === '#products' ? document.getElementById('products') : document.querySelector(href);
    if (el) {
      const top = el.getBoundingClientRect().top + window.pageYOffset - 130;
      window.scrollTo({ top, behavior: 'smooth' });
    }
  }));

  const setActive = (hash) => {
    navBtns.forEach(b => b.classList.toggle('is-active', b.getAttribute('href') === hash));
  };
  if ('IntersectionObserver' in window && groups.length) {
    const io = new IntersectionObserver((entries) => {
      entries.forEach(e => { if (e.isIntersecting) setActive('#' + e.target.id); });
    }, { rootMargin: '-30% 0px -60% 0px' });
    groups.forEach(g => io.observe(g));
  }
})();

// "ดูทั้งหมด / ดูเพิ่ม" toggle for each platform group
(() => {
  document.querySelectorAll('.js-toggle-group').forEach(btn => {
    btn.addEventListener('click', () => {
      const group = document.querySelector(btn.dataset.target);
      if (!group) return;
      const more = group.querySelector('.js-more-items');
      if (!more) return;

      const opening = more.classList.contains('hidden');
      more.classList.toggle('hidden', !opening);

      // Sync ALL buttons that target this group (sm/lg variants)
      const moreCount = btn.dataset.moreCount;
      group.querySelectorAll('.js-toggle-group').forEach(b => {
        b.classList.toggle('is-open', opening);
        const lbl = b.querySelector('.js-toggle-text');
        if (lbl) lbl.textContent = opening ? 'ย่อรายการ' : ('ดูเพิ่มอีก ' + moreCount + ' รายการ');
      });
    });
  });
})();
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
