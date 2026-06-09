<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/seo.php';
require_once __DIR__ . '/includes/customer_auth.php';

$slug = trim($_GET['slug'] ?? '');
if ($slug === '') { header('Location: index.php#products'); exit; }

$st = $pdo->prepare("SELECT * FROM products WHERE slug = ? AND is_active = 1");
$st->execute([$slug]);
$p = $st->fetch();
if (!$p) { header('Location: index.php#products'); exit; }

$pm = platform_meta($p['platform']);
$out = $p['stock'] <= 0;

$page_title = $p['name'];
$seo_overrides = [
    'meta_title'       => $p['name'],
    'meta_description' => mb_substr(strip_tags($p['description'] ?: $p['name']), 0, 160),
    'og_image'         => $p['image_url'] ?: '',
];
require_once __DIR__ . '/includes/header.php';
?>

<nav class="sticky top-0 z-40 bg-white/80 backdrop-blur-xl border-b border-slate-200/60">
    <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
        <a href="index.php" class="flex items-center gap-2.5">
            <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-violet-500 via-fuchsia-500 to-pink-500 flex items-center justify-center text-white shadow-lg shadow-violet-500/40">
                <i data-lucide="rocket" class="w-5 h-5"></i>
            </div>
            <span class="text-lg font-bold bg-gradient-to-r from-violet-600 to-fuchsia-600 bg-clip-text text-transparent"><?= e(seo_g('site_name','SMM Boost')) ?></span>
        </a>
        <?php if (customer_logged_in()): ?>
        <a href="customer/account.php" class="inline-flex items-center gap-2 bg-slate-100 hover:bg-violet-100 text-slate-700 text-sm font-semibold px-4 py-2 rounded-full transition">
            <i data-lucide="wallet" class="w-4 h-4 text-violet-600"></i> ฿<?= number_format(customer_balance()) ?>
        </a>
        <?php endif; ?>
    </div>
</nav>

<section class="py-12 bg-gradient-to-br from-violet-50/40 via-white to-pink-50/40 min-h-[80vh]">
    <div class="max-w-5xl mx-auto px-6">
        <nav class="text-sm text-slate-500 mb-5">
            <a href="index.php" class="hover:text-violet-600">หน้าแรก</a>
            <span class="mx-2">/</span>
            <a href="index.php#products" class="hover:text-violet-600">สินค้า</a>
            <span class="mx-2">/</span>
            <span class="text-slate-700"><?= e($p['name']) ?></span>
        </nav>

        <div class="grid md:grid-cols-2 gap-8">
            <!-- Image -->
            <div>
                <div class="relative aspect-square rounded-3xl overflow-hidden bg-gradient-to-br <?= $pm[2] ?> shadow-xl">
                    <?php if ($p['image_url']): ?>
                    <img src="<?= e($p['image_url']) ?>" alt="<?= e($p['name']) ?>" class="w-full h-full object-cover">
                    <?php endif; ?>
                    <div class="absolute top-4 left-4 flex items-center gap-2">
                        <span class="inline-flex items-center gap-1 bg-white/95 backdrop-blur text-xs font-bold px-2.5 py-1 rounded-full">
                            <i data-lucide="<?= $pm[1] ?>" class="w-3 h-3"></i> <?= e($pm[0]) ?>
                        </span>
                        <?php if ($p['original_price'] && $p['original_price'] > $p['price']): ?>
                        <span class="bg-rose-500 text-white text-[10px] font-bold px-2 py-1 rounded-full">
                            -<?= round((1 - $p['price']/$p['original_price']) * 100) ?>%
                        </span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Info / Order form -->
            <div>
                <div class="text-[10px] font-bold uppercase tracking-wider <?= $pm[3] ?> px-2 py-0.5 rounded inline-block mb-2">
                    <?= e(service_label($p['service_type'])) ?>
                </div>
                <h1 class="text-3xl font-extrabold text-slate-900 leading-tight"><?= e($p['name']) ?></h1>
                <p class="text-slate-500 mt-1"><?= e($p['unit_label']) ?></p>

                <div class="flex items-baseline gap-3 mt-4">
                    <span class="text-4xl font-extrabold bg-gradient-to-r from-violet-600 to-fuchsia-600 bg-clip-text text-transparent">฿<?= number_format($p['price']) ?></span>
                    <?php if ($p['original_price'] && $p['original_price'] > $p['price']): ?>
                    <span class="text-lg text-slate-400 line-through">฿<?= number_format($p['original_price']) ?></span>
                    <?php endif; ?>
                </div>

                <?php if ($p['description']): ?>
                <p class="mt-4 text-slate-600 leading-relaxed"><?= nl2br(e($p['description'])) ?></p>
                <?php endif; ?>

                <div class="mt-5 grid grid-cols-3 gap-2">
                    <div class="bg-white border border-slate-100 rounded-xl p-3 text-center">
                        <div class="text-[10px] text-slate-500 uppercase tracking-wider">ขายแล้ว</div>
                        <div class="font-bold text-slate-900 mt-0.5"><?= number_format($p['sold_count']) ?></div>
                    </div>
                    <div class="bg-white border border-slate-100 rounded-xl p-3 text-center">
                        <div class="text-[10px] text-slate-500 uppercase tracking-wider">คงเหลือ</div>
                        <div class="font-bold <?= $out ? 'text-rose-600' : 'text-emerald-600' ?> mt-0.5"><?= $out ? 'หมด' : number_format($p['stock']) ?></div>
                    </div>
                    <div class="bg-white border border-slate-100 rounded-xl p-3 text-center">
                        <div class="text-[10px] text-slate-500 uppercase tracking-wider">ส่งภายใน</div>
                        <div class="font-bold text-violet-700 mt-0.5"><?= e($p['delivery_time'] ?: '24 ชม.') ?></div>
                    </div>
                </div>

                <?php if (!customer_logged_in()): ?>
                <div class="mt-6 bg-violet-50 border border-violet-200 rounded-2xl p-5 text-center">
                    <i data-lucide="lock" class="w-6 h-6 text-violet-600 mx-auto mb-2"></i>
                    <p class="text-sm text-slate-700 mb-3">เข้าสู่ระบบเพื่อสั่งซื้อ</p>
                    <div class="flex gap-2 justify-center">
                        <a href="customer/login.php?redirect=product&slug=<?= urlencode($p['slug']) ?>" class="bg-violet-600 hover:bg-violet-700 text-white font-semibold px-5 py-2.5 rounded-full text-sm">เข้าสู่ระบบ</a>
                        <a href="customer/register.php" class="bg-white border border-violet-300 hover:bg-violet-50 text-violet-700 font-semibold px-5 py-2.5 rounded-full text-sm">สมัครฟรี</a>
                    </div>
                </div>
                <?php elseif ($out): ?>
                <div class="mt-6 bg-rose-50 border border-rose-200 rounded-2xl p-5 text-center text-rose-700">
                    <i data-lucide="package-x" class="w-6 h-6 mx-auto mb-2"></i>
                    <p class="text-sm">สินค้าหมด stock</p>
                </div>
                <?php else: ?>
                <form method="POST" action="actions/order.php" class="mt-6 bg-white border border-slate-100 rounded-2xl p-5 shadow-sm">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
                    <input type="hidden" name="slug" value="<?= e($p['slug']) ?>">

                    <div>
                        <label class="text-xs font-semibold text-slate-700 flex items-center gap-1.5">
                            <i data-lucide="link" class="w-3.5 h-3.5 text-violet-600"></i> ลิงก์เป้าหมาย <span class="text-rose-500">*</span>
                        </label>
                        <input type="url" name="target_link" required placeholder="https://www.facebook.com/your-post"
                               class="w-full mt-1.5 border border-slate-200 bg-slate-50 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-violet-500 focus:bg-white outline-none">
                        <p class="text-xs text-slate-400 mt-1">ใส่ URL โพสต์/โปรไฟล์/วิดีโอที่ต้องการเพิ่ม</p>
                    </div>

                    <div class="mt-3">
                        <label class="text-xs font-semibold text-slate-700">จำนวน <span class="text-rose-500">*</span></label>
                        <input type="number" name="quantity" id="qty-input" required
                               min="<?= (int)$p['min_quantity'] ?>" max="<?= min((int)$p['max_quantity'], (int)$p['stock']) ?>"
                               step="<?= (int)$p['min_quantity'] ?>" value="<?= (int)$p['min_quantity'] ?>"
                               class="w-full mt-1.5 border border-slate-200 bg-slate-50 rounded-xl px-3.5 py-2.5 text-base font-bold focus:ring-2 focus:ring-violet-500 focus:bg-white outline-none">
                        <p class="text-xs text-slate-400 mt-1">ขั้นต่ำ <?= number_format($p['min_quantity']) ?> · สูงสุด <?= number_format(min($p['max_quantity'], $p['stock'])) ?></p>
                    </div>

                    <div class="mt-3">
                        <label class="text-xs font-semibold text-slate-700">หมายเหตุ (ถ้ามี)</label>
                        <textarea name="notes" rows="2" placeholder="เช่น ข้อความ comment ที่ต้องการ"
                                  class="w-full mt-1.5 border border-slate-200 bg-slate-50 rounded-xl px-3.5 py-2 text-sm focus:ring-2 focus:ring-violet-500 focus:bg-white outline-none resize-none"></textarea>
                    </div>

                    <!-- Order summary -->
                    <div class="mt-5 pt-4 border-t border-slate-100">
                        <div class="flex items-center justify-between text-sm mb-2">
                            <span class="text-slate-500">ราคาต่อหน่วย</span>
                            <span class="font-semibold text-slate-900">฿<?= number_format($p['price']) ?></span>
                        </div>
                        <div class="flex items-center justify-between text-sm mb-3">
                            <span class="text-slate-500">เครดิตของคุณ</span>
                            <span class="font-semibold text-violet-700">฿<?= number_format(customer_balance()) ?></span>
                        </div>
                        <div class="flex items-center justify-between text-base bg-violet-50 -mx-5 -mb-5 px-5 py-4">
                            <span class="font-bold text-slate-700">รวมที่ต้องจ่าย</span>
                            <span class="text-2xl font-extrabold bg-gradient-to-r from-violet-600 to-fuchsia-600 bg-clip-text text-transparent">
                                ฿<span id="total-display"><?= number_format($p['price'] * $p['min_quantity'] / 1000, 2) ?></span>
                            </span>
                        </div>
                    </div>

                    <button type="submit" class="mt-5 w-full bg-gradient-to-r from-violet-600 to-fuchsia-600 hover:from-violet-700 hover:to-fuchsia-700 text-white font-bold py-3.5 rounded-xl shadow-lg shadow-violet-500/40 transition flex items-center justify-center gap-2">
                        <i data-lucide="rocket" class="w-4 h-4"></i> สั่งซื้อทันที
                    </button>
                    <?php if (customer_balance() < $p['price']): ?>
                    <p class="mt-2 text-xs text-amber-700 text-center">
                        เครดิตอาจไม่พอ — <a href="customer/topup.php" class="underline font-bold">เติมเครดิต</a>
                    </p>
                    <?php endif; ?>
                </form>

                <script>
                (() => {
                  const qty = document.getElementById('qty-input');
                  const out = document.getElementById('total-display');
                  const pricePer1k = <?= json_encode((float)$p['price']) ?>;
                  function recalc() {
                    const q = parseInt(qty.value) || 0;
                    // ราคาเป็น "ต่อ 1,000" → total = q / 1000 * price
                    const total = q / 1000 * pricePer1k;
                    out.textContent = total.toLocaleString('th-TH', { maximumFractionDigits: 2 });
                  }
                  qty?.addEventListener('input', recalc);
                  recalc();
                })();
                </script>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
