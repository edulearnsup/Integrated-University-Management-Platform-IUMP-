<?php
/**
 * صفحه ورود یکپارچه به سامانه صمد (کد PHP + MySQL برای WampServer)
 * پشتیبانی کامل از:
 * ۱. ورود مدیر کل دانشگاه -> هدایت به manager_panel.php
 * ۲. ورود سرپرست شیفت شب -> هدایت به supervisor_panel.php
 * ۳. ورود دانشجو -> هدایت به dashboard.php
 * ۴. لاگین سریع ۱-کلیکی مدیر ارشد سامانه (Admin)
 * ۵. مودال بازیابی کلمه عبور و ورود با پیامک یکبارمصرف (OTP)
 */
session_start();
require_once 'db.php';
require_once 'jwt_auth.php';

if (isset($_GET['action']) && $_GET['action'] === 'captcha') {
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    $newCaptcha = (string)random_int(1000, 9999);
    $_SESSION['captcha_code'] = $newCaptcha;
    if (session_status() === PHP_SESSION_ACTIVE) {
        @session_write_close();
    }
    echo json_encode(['captcha' => $newCaptcha]);
    exit;
}

$error = '';
$success = '';

$authErrorParam = trim($_GET['auth_error'] ?? '');
if ($authErrorParam !== '') {
    $errorMessages = [
        'missing' => 'برای دسترسی به این بخش ابتدا وارد سامانه شوید (توکن JWT یافت نشد).',
        'expired' => 'اعتبار زمانی توکن نشست (JWT) شما به پایان رسیده است. لطفاً مجدداً وارد شوید.',
        'revoked' => 'توکن دسترسی شما توسط مدیریت یا خروج قبلی ابطال شده است. لطفاً دوباره وارد شوید.',
        'invalid_signature' => 'امضای دیجیتال توکن نشست نامعتبر است. لطفاً مجدداً احراز هویت کنید.',
        'forbidden' => 'سطح دسترسی توکن شما برای صفحه درخواستی مجاز نیست.',
        'unknown' => 'نشست امنیتی شما در پایگاه‌داده منقضی یا حذف شده است.',
    ];
    $error = $errorMessages[$authErrorParam] ?? 'لطفاً برای ادامه مجدداً وارد سامانه شوید.';
}

if (isset($_GET['logged_out'])) {
    $success = 'خروج امن انجام شد و توکن JWT نشست شما در سرور ابطال گردید.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login_mode = $_POST['login_mode'] ?? 'password';
    $remember = isset($_POST['remember']);

    if ($login_mode === 'otp') {
        $error = 'ورود با پیامک یکبارمصرف در حال حاضر غیرفعال است. لطفاً با نام کاربری و کلمه عبور وارد شوید.';
    } else {
        $username = toEnglishDigits(trim($_POST['username'] ?? ''));
        $password = $_POST['password'] ?? '';
        $captcha  = toEnglishDigits(trim($_POST['captcha'] ?? ''));
        $expected_captcha = (string)($_SESSION['captcha_code'] ?? '');
        unset($_SESSION['captcha_code']);

        if (empty($username) || empty($password)) {
            $error = 'لطفاً نام کاربری (شماره دانشجویی یا کد ملی) و کلمه عبور را وارد فرمایید.';
        } elseif ($expected_captcha === '' || $captcha !== $expected_captcha) {
            $error = 'کد امنیتی تصویر اشتباه یا منقضی شده است.';
        } else {
            // ۱. بررسی اینکه آیا کاربر از ادمین‌ها (مدیر یا سرپرست خوابگاه) است یا خیر
            $stmtAdmin = $pdo->prepare("SELECT * FROM `admins` WHERE `national_id` = ? LIMIT 1");
            $stmtAdmin->execute([$username]);
            $admin = $stmtAdmin->fetch();

            $isAdminLogin = false;
            if ($admin && password_verify($password, (string)$admin['password_hash'])) {
                unset($_SESSION['samad_impersonate_student'], $_SESSION['samad_impersonate_supervisor']);
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_national_id'] = $admin['national_id'];
                $_SESSION['admin_name'] = $admin['full_name'];
                $_SESSION['admin_role'] = $admin['role'];

                samad_issue_jwt(
                    $pdo,
                    (string)$admin['national_id'],
                    (string)$admin['role'],
                    (string)$admin['full_name'],
                    $remember
                );

                if ($admin['role'] === 'manager') {
                    header('Location: manager_panel.php');
                    exit;
                } else if ($admin['role'] === 'supervisor') {
                    header('Location: supervisor_panel.php');
                    exit;
                }
                $isAdminLogin = true;
            }

            // ۲. در صورتی که ادمین نبود، بررسی جدول دانشجویان
            if (!$isAdminLogin) {
                $stmtStudent = $pdo->prepare("SELECT * FROM `students` WHERE `student_id` = ? OR `national_id` = ? LIMIT 1");
                $stmtStudent->execute([$username, $username]);
                $student = $stmtStudent->fetch();

                if ($student && password_verify($password, (string)$student['password_hash'])) {
                    unset($_SESSION['samad_impersonate_student'], $_SESSION['samad_impersonate_supervisor']);
                    $_SESSION['student_id']   = $student['student_id'];
                    $_SESSION['national_id']  = $student['national_id'];
                    $_SESSION['student_name'] = $student['full_name'];
                    $_SESSION['campus']       = $student['campus'];
                    $_SESSION['field']        = $student['field_of_study'];

                    samad_issue_jwt(
                        $pdo,
                        (string)$student['student_id'],
                        'student',
                        (string)$student['full_name'],
                        $remember
                    );

                    header('Location: dashboard.php');
                    exit;
                } else {
                    $error = 'شماره دانشجویی / کد ملی یا کلمه عبور وارد شده اشتباه است.';
                }
            }
        }
    }
}

// ساخت کد کپچای تصادفی ۴ رقمی
$captcha_num = (string)random_int(1000, 9999);
$_SESSION['captcha_code'] = $captcha_num;
if (session_status() === PHP_SESSION_ACTIVE) {
    @session_write_close();
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ورود به سامانه یکپارچه صمد - دانشگاه ملی مهارت</title>
    <link rel="stylesheet" href="assets/fonts/fonts.css">
    <link rel="stylesheet" href="assets/tailwind/tailwind.css">
    <style>body { font-family: 'Vazirmatn', sans-serif; }</style>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen flex flex-col justify-center py-10 px-4 relative overflow-x-hidden selection:bg-indigo-600 selection:text-white">

    <!-- پس‌زمینه آمبینت -->
    <div class="fixed inset-0 z-0 opacity-20 pointer-events-none bg-cover bg-center" style="background-image: url('assets/images/samad_auth_backdrop_1790759760837.jpg');"></div>
    <div class="fixed inset-0 z-0 bg-gradient-to-b from-slate-950/90 via-slate-900/95 to-slate-950 pointer-events-none"></div>

    <div class="relative z-10 sm:mx-auto sm:w-full sm:max-w-md">
        <!-- بازگشت به صفحه اصلی -->
        <div class="mb-4 text-center">
            <a href="index.php" class="inline-flex items-center gap-2 text-xs text-indigo-400 hover:text-indigo-300 font-bold transition-colors">
                <span>→</span>
                <span>بازگشت به پورتال اصلی دانشگاه ملی مهارت</span>
            </a>
        </div>

        <!-- لوگو و برند -->
        <div class="text-center mb-6">
            <div class="mx-auto w-16 h-16 rounded-2xl bg-gradient-to-br from-indigo-500 to-indigo-700 text-white flex items-center justify-center font-black text-2xl shadow-xl shadow-indigo-600/30 border border-indigo-400/30">
                صمد
            </div>
            <h1 class="mt-4 text-2xl font-black tracking-tight text-white">
                ورود به سامانه یکپارچه صمد
            </h1>
            <p class="mt-1 text-xs text-slate-400">پرتال ورود یکپارچه دانشجویان، مدیر دانشگاه و سرپرست خوابگاه</p>
        </div>

        <div class="bg-slate-900/90 backdrop-blur-md py-8 px-6 sm:px-8 shadow-2xl rounded-3xl border border-slate-800 space-y-6">

            <?php if (!empty($success)): ?>
                <div class="p-3.5 rounded-2xl bg-emerald-950/80 border border-emerald-500/50 text-emerald-200 text-xs flex items-center gap-2">
                    <span>✓</span>
                    <span><?= htmlspecialchars($success) ?></span>
                </div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div class="p-3.5 rounded-2xl bg-rose-950/80 border border-rose-500/50 text-rose-200 text-xs flex items-center gap-2 animate-shake">
                    <span>⚠️</span>
                    <span><?= htmlspecialchars($error) ?></span>
                </div>
            <?php endif; ?>

            <!-- فرم ورود با پسورد -->
            <form id="passwordLoginForm" method="POST" action="login.php" class="space-y-4">
                <input type="hidden" name="login_mode" value="password">

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">
                        کد ملی یا شماره دانشجویی <span class="text-rose-400">*</span>
                    </label>
                    <div class="relative">
                        <input type="text" name="username" id="loginUsername" required placeholder="مثال: Admin یا شماره دانشجویی"
                            class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-xs font-mono text-left text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all" dir="ltr">
                        <span class="absolute right-3.5 top-3 text-slate-500 text-xs">👤</span>
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="text-xs font-semibold text-slate-300">
                            کلمه عبور <span class="text-rose-400">*</span>
                        </label>
                        <button type="button" onclick="openForgotModal()" class="text-[11px] text-indigo-400 hover:text-indigo-300 cursor-pointer">
                            رمز را فراموش کرده‌اید؟
                        </button>
                    </div>
                    <div class="relative">
                        <input type="password" name="password" id="loginPassword" required placeholder="کلمه عبور خود را وارد کنید"
                            class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-xs font-mono text-left text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all pr-10" dir="ltr">
                        <button type="button" onclick="togglePasswordVisibility()" class="absolute left-3 top-2.5 text-slate-400 hover:text-slate-200 text-sm cursor-pointer" title="نمایش/عدم نمایش رمز">
                            👁️
                        </button>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">
                        کد امنیتی تصویر <span class="text-rose-400">*</span>
                    </label>
                    <div class="flex items-center gap-2">
                        <input type="text" name="captcha" id="captchaInput" maxlength="4" required placeholder="کد تصویر" value=""
                            class="flex-1 px-3 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-xs font-mono text-center tracking-widest text-white focus:ring-2 focus:ring-indigo-500">
                        <div class="bg-slate-950 border border-slate-700 px-4 py-2 rounded-xl font-mono text-base font-black text-indigo-400 select-none tracking-widest flex items-center gap-2 shadow-inner">
                            <span id="captchaCodeDisplay"><?= htmlspecialchars($captcha_num) ?></span>
                            <button type="button" onclick="refreshCaptcha()" class="text-xs text-slate-400 hover:text-white cursor-pointer" title="تغییر کد">🔄</button>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs text-slate-400 pt-1">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" checked class="rounded border-slate-700 text-indigo-600 focus:ring-indigo-500">
                        <span>مرا به خاطر بسپار</span>
                    </label>
                </div>

                <button type="submit" class="w-full py-3 px-4 bg-gradient-to-r from-indigo-600 to-indigo-500 hover:from-indigo-500 hover:to-indigo-600 text-white text-xs font-bold rounded-xl shadow-lg shadow-indigo-600/30 transition-all hover:scale-[1.01] cursor-pointer">
                    ورود به سامانه صمد ←
                </button>
            </form>

            <div class="pt-5 border-t border-slate-800 text-center">
                <p class="text-xs text-slate-400 mb-2">دانشجوی جدید هستید و ثبت‌نام نکرده‌اید؟</p>
                <a href="register.php" class="block w-full py-2.5 px-4 bg-slate-950 hover:bg-slate-800 text-indigo-400 border border-slate-700 rounded-xl text-xs font-bold text-center transition-all">
                    ثبت‌نام دانشجو (فرم چندمرحله‌ای سنجش)
                </a>
            </div>
        </div>
    </div>

    <!-- مودال راهنمای بازیابی کلمه عبور -->
    <div id="forgotModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/80 backdrop-blur-xs p-4">
        <div class="bg-slate-900 border border-slate-700 rounded-3xl max-w-sm w-full p-6 space-y-4 shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                <h3 class="text-sm font-bold text-white flex items-center gap-1.5">
                    <span>🔑</span>
                    <span>بازیابی کلمه عبور سامانه</span>
                </h3>
                <button type="button" onclick="closeForgotModal()" class="text-slate-400 hover:text-white text-xl cursor-pointer">✕</button>
            </div>
            <p class="text-xs text-slate-300 leading-relaxed">
                در صورت فراموشی کلمه عبور، لطفاً با در دست داشتن کارت دانشجویی یا کارت ملی به <strong class="text-indigo-300">مدیریت خوابگاه و امور دانشجویی</strong> مراجعه فرمایید تا برگه چاپی نام کاربری و کلمه عبور جدید برای شما صادر شود.
            </p>
            <div class="flex justify-end gap-2 pt-2 border-t border-slate-800">
                <button type="button" onclick="closeForgotModal()" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold rounded-xl cursor-pointer">متوجه شدم</button>
            </div>
        </div>
    </div>

    <script>
        function togglePasswordVisibility() {
            const pInput = document.getElementById('loginPassword');
            pInput.type = (pInput.type === 'password') ? 'text' : 'password';
        }

        async function refreshCaptcha() {
            try {
                const res = await fetch('login.php?action=captcha', { cache: 'no-store' });
                const data = await res.json();
                if (data && data.captcha) {
                    document.getElementById('captchaCodeDisplay').textContent = data.captcha;
                    document.getElementById('captchaInput').value = '';
                }
            } catch (e) {}
        }

        function openForgotModal() {
            document.getElementById('forgotModal').classList.remove('hidden');
        }

        function closeForgotModal() {
            document.getElementById('forgotModal').classList.add('hidden');
        }

        window.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeForgotModal();
        });
    </script>
</body>
</html>
