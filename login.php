<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    header('Location: admin/dashboard.php');
    exit;
}

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $error = 'เซสชันหมดอายุ กรุณาลองอีกครั้ง';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $password === '') {
            $error = 'กรุณากรอกชื่อผู้ใช้และรหัสผ่าน';
        } else {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :u LIMIT 1");
            $stmt->execute([':u' => $username]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                login_user($user);
                $pdo->prepare("UPDATE users SET last_login_at = NOW() WHERE id = ?")
                    ->execute([(int)$user['id']]);
                require_once __DIR__ . '/includes/activity.php';
                activity_log('login', 'user', (int)$user['id'], 'เข้าสู่ระบบ');
                header('Location: admin/dashboard.php');
                exit;
            }
            $error = 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง';
        }
    }
}

$page_title = 'เข้าสู่ระบบ';
require_once __DIR__ . '/includes/header.php';
?>

<div class="min-h-screen relative overflow-hidden bg-slate-950 flex items-center justify-center px-6 py-12">
    <div class="blob bg-brand-600/40 w-[600px] h-[600px] -top-40 -left-40"></div>
    <div class="blob bg-sun-500/20 w-[500px] h-[500px] -bottom-40 -right-40"></div>

    <div class="relative w-full max-w-md">
        <a href="index.php" class="flex items-center justify-center gap-2.5 mb-8 text-white">
            <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-brand-400 to-brand-600 flex items-center justify-center shadow-glow">
                <i data-lucide="sun" class="w-5 h-5"></i>
            </div>
            <span class="text-xl font-bold"><?= e(SITE_NAME) ?></span>
        </a>

        <div class="bg-white/95 backdrop-blur-xl rounded-3xl shadow-2xl p-8 border border-white/20">
            <div class="w-12 h-12 rounded-2xl bg-brand-50 flex items-center justify-center text-brand-700 mb-5">
                <i data-lucide="shield-check" class="w-6 h-6"></i>
            </div>
            <h1 class="text-2xl font-bold text-slate-900 mb-1 tracking-tight">เข้าสู่ระบบผู้ดูแล</h1>
            <p class="text-slate-500 text-sm mb-6">กรุณากรอกข้อมูลเพื่อเข้าจัดการระบบ</p>

            <?php if ($error): ?>
                <div role="alert" class="mb-4 bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl p-3.5 flex items-center gap-2.5">
                    <i data-lucide="alert-circle" class="w-4 h-4 flex-shrink-0"></i>
                    <span><?= e($error) ?></span>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-4">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-2">ชื่อผู้ใช้</label>
                    <div class="relative">
                        <i data-lucide="user" class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400"></i>
                        <input type="text" name="username" required autofocus autocomplete="username"
                               class="w-full border border-slate-200 bg-slate-50 rounded-xl pl-10 pr-4 py-3 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 focus:bg-white outline-none transition">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-2">รหัสผ่าน</label>
                    <div class="relative">
                        <i data-lucide="lock" class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400"></i>
                        <input id="passwordInput" type="password" name="password" required autocomplete="current-password"
                               class="w-full border border-slate-200 bg-slate-50 rounded-xl pl-10 pr-11 py-3 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 focus:bg-white outline-none transition">
                        <button type="button" id="togglePw" aria-label="แสดง/ซ่อนรหัสผ่าน"
                                class="absolute right-3 top-1/2 -translate-y-1/2 w-7 h-7 flex items-center justify-center text-slate-400 hover:text-brand-600 transition">
                            <i data-lucide="eye" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>
                <button type="submit"
                        class="group w-full inline-flex items-center justify-center gap-2 bg-brand-600 hover:bg-brand-700 text-white font-bold py-3 rounded-xl shadow-glow transition">
                    เข้าสู่ระบบ
                    <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition"></i>
                </button>
            </form>

            <a href="index.php" class="mt-6 inline-flex items-center justify-center gap-1.5 w-full text-sm text-slate-500 hover:text-brand-600 transition">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                กลับสู่หน้าแรก
            </a>
        </div>
    </div>
</div>

<script>
  if (window.lucide) lucide.createIcons();
  const toggle = document.getElementById('togglePw');
  const pw = document.getElementById('passwordInput');
  if (toggle && pw) {
    toggle.addEventListener('click', () => {
      const isPw = pw.type === 'password';
      pw.type = isPw ? 'text' : 'password';
      toggle.innerHTML = '';
      const icon = document.createElement('i');
      icon.setAttribute('data-lucide', isPw ? 'eye-off' : 'eye');
      icon.className = 'w-4 h-4';
      toggle.appendChild(icon);
      lucide.createIcons();
    });
  }
</script>
</body>
</html>
