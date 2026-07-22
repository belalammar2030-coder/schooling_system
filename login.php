<?php
// إظهار الأخطاء لتسهيل التتبع
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once 'db.php';
require_once 'lang_ar.php';

// إذا كان المستخدم مسجلاً دخوله بالفعل، يتم توجيهه مباشرة إلى لوحة التحكم
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

// ------------------------------------------------------------------
// إصلاح تلقائي للحساب: يضمن وجود حساب admin بكلمة مرور 123456
// ------------------------------------------------------------------
$admin_pass_hash = password_hash('123456', PASSWORD_DEFAULT);
$check_admin = $conn->query("SELECT id FROM users WHERE username = 'admin'");

if ($check_admin && $check_admin->num_rows > 0) {
    // تحديث كلمة المرور لضمان تطابق التشفير
    $conn->query("UPDATE users SET password = '$admin_pass_hash' WHERE username = 'admin'");
} else {
    // إنشاء حساب admin تلقائياً إذا لم يكن موجوداً
    $conn->query("INSERT INTO users (username, email, password, role) VALUES ('admin', 'admin@school.com', '$admin_pass_hash', 'admin')");
}
// ------------------------------------------------------------------

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!empty($username) && !empty($password)) {
        // الاستعلام عن المستخدم بواسطة اسم المستخدم أو البريد الإلكتروني
        $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ? OR email = ? LIMIT 1");
        
        if ($stmt) {
            $stmt->bind_param("ss", $username, $username);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($user = $result->fetch_assoc()) {
                // التحقق من كلمة المرور
                if (password_verify($password, $user['password'])) {
                    // تخزين بيانات المستخدم في الجلسة Session
                    $_SESSION['user_id']  = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['role']     = $user['role'];

                    // التوجيه إلى لوحة التحكم الرئيسية
                    header('Location: dashboard.php');
                    exit();
                } else {
                    $error = 'كلمة المرور غير صحيحة!';
                }
            } else {
                $error = 'اسم المستخدم أو البريد الإلكتروني غير موجود!';
            }
            $stmt->close();
        } else {
            $error = 'حدث خطأ في استعلام قاعدة البيانات!';
        }
    } else {
        $error = 'يرجى تعبئة جميع الحقول المطلوبة!';
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - <?= $lang['system_name'] ?? 'نظام إدارة المدرسة' ?></title>
    
    <!-- Bootstrap 5 RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
    <!-- Google Fonts (Cairo) -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Cairo', sans-serif;
            background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        .login-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
            width: 100%;
            max-width: 420px;
        }
        .login-header {
            background-color: #ffffff;
            border-bottom: none;
            border-top-left-radius: 16px;
            border-top-right-radius: 16px;
            padding-top: 2.5rem;
        }
        .brand-icon {
            width: 75px;
            height: 75px;
            background: #e7f1ff;
            color: #0d6efd;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.2rem;
            margin: 0 auto 1.2rem auto;
        }
    </style>
</head>
<body>

<div class="container p-3">
    <div class="card login-card mx-auto">
        <div class="card-header login-header text-center">
            <div class="brand-icon">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>
            <h4 class="fw-bold text-dark mb-1"><?= $lang['system_name'] ?? 'نظام إدارة المدرسة' ?></h4>
            <p class="text-muted fs-7 mb-0">أدخل اسم المستخدم وكلمة المرور لتسجيل الدخول</p>
        </div>
        
        <div class="card-body p-4 pt-3">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show text-center py-2 fs-7 mb-3" role="alert">
                    <i class="fa-solid fa-triangle-exclamation me-1"></i> <?= htmlspecialchars($error) ?>
                    <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <div class="mb-3">
                    <label class="form-label fw-semibold">اسم المستخدم / البريد الإلكتروني</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fa-solid fa-user text-muted"></i></span>
                        <input type="text" name="username" class="form-control" placeholder="أدخل اسم المستخدم" required autofocus>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">كلمة المرور</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fa-solid fa-lock text-muted"></i></span>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                </div>

                <button type="submit" name="login" class="btn btn-primary w-100 py-2 fw-bold shadow-sm">
                    <i class="fa-solid fa-right-to-bracket me-1"></i> تسجيل الدخول
                </button>
            </form>
        </div>

        <div class="card-footer bg-white border-0 text-center pb-4 pt-0">
            <small class="text-muted">جميع الحقوق محفوظة &copy; <?= date('Y') ?></small>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>