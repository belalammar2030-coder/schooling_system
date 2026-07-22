<?php
require_once 'auth_check.php';
require_once 'db.php';
require_once 'lang_ar.php';

// التأكد من أن المستخدم الحالي لديه صلاحية الأدمن
checkRole(['admin']);

$message = "";

// ==========================================
// 1. إضافة أدمن/مدير جديد (CREATE)
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_admin'])) {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role     = 'admin';

    if (!empty($username) && !empty($email) && !empty($password)) {
        // تشفير كلمة المرور بأسلوب آمن
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        try {
            $stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $username, $email, $hashed_password, $role);

            if ($stmt->execute()) {
                $message = '<div class="alert alert-success alert-dismissible fade show">تمت إضافة المشرف (الأدمن) بنجاح!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
            }
            $stmt->close();
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() === 1062) {
                $message = '<div class="alert alert-danger alert-dismissible fade show">خطأ: اسم المستخدم أو البريد الإلكتروني مستخدم بالفعل!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
            } else {
                $message = '<div class="alert alert-danger alert-dismissible fade show">حدث خطأ أثناء الإضافة: ' . htmlspecialchars($e->getMessage()) . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
            }
        }
    } else {
        $message = '<div class="alert alert-warning alert-dismissible fade show">يرجى تعبئة جميع الحقول المطلوبة.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
}

// ==========================================
// 2. حذف أدمن/مشرف (DELETE)
// ==========================================
if (isset($_GET['delete'])) {
    $admin_id = (int)$_GET['delete'];
    
    // منع المستخدم من حذف حسابه الشخصي الحالي
    if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $admin_id) {
        $message = '<div class="alert alert-danger alert-dismissible fade show">لا يمكنك حذف حسابك الحالي الذي تسجل الدخول به!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    } else {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND role = 'admin'");
        $stmt->bind_param("i", $admin_id);
        if ($stmt->execute()) {
            $message = '<div class="alert alert-success alert-dismissible fade show">تم حذف المشرف بنجاح.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
        }
        $stmt->close();
    }
}

// ==========================================
// 3. جلب قائمة المشرفين/الأدمن (READ)
// ==========================================
$admins_result = $conn->query("SELECT * FROM users WHERE role = 'admin' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة المشرفين - <?= $lang['system_name'] ?? 'نظام إدارة المدرسة' ?></title>

    <!-- Bootstrap 5 RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
    <!-- Google Font (Cairo) -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body { font-family: 'Cairo', sans-serif; background-color: #f8f9fa; }
    </style>
</head>
<body>

<!-- شريط الملاحة Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">🎓 <?= $lang['system_name'] ?? 'نظام المدرسة' ?></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="dashboard.php"><i class="fa-solid fa-chart-line me-1"></i> لوحة التحكم</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php"><i class="fa-solid fa-users me-1"></i> إدارة الطلاب</a></li>
                <li class="nav-item"><a class="nav-link" href="attendance.php"><i class="fa-solid fa-calendar-check me-1"></i> كشف الحضور</a></li>
                <li class="nav-item"><a class="nav-link" href="add_teacher.php"><i class="fa-solid fa-chalkboard-user me-1"></i> المعلمون</a></li>
                <li class="nav-item"><a class="nav-link active fw-bold text-warning" href="admin.php"><i class="fa-solid fa-user-shield me-1"></i> إدارة الأدمن</a></li>
            </ul>
            <div class="d-flex align-items-center text-white gap-3">
                <span>مرحباً، <strong><?= htmlspecialchars($_SESSION['username'] ?? 'مدير') ?></strong></span>
                <a href="logout.php" class="btn btn-sm btn-outline-light"><i class="fa-solid fa-right-from-bracket"></i> خروج</a>
            </div>
        </div>
    </div>
</nav>

<div class="container my-4">

    <?= $message ?>

    <div class="row g-4">
        <!-- نموذج إضافة أدمن جديد -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-dark text-white py-3">
                    <h5 class="fw-bold mb-0"><i class="fa-solid fa-user-shield me-2 text-warning"></i>إضافة مشرف جديد</h5>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="admin.php">
                        <div class="mb-3">
                            <label class="form-label fw-bold">اسم المستخدم (Username)</label>
                            <input type="text" name="username" class="form-control" placeholder="أدخل اسم المستخدم" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">البريد الإلكتروني</label>
                            <input type="email" name="email" class="form-control" placeholder="admin@example.com" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">كلمة المرور</label>
                            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                        </div>

                        <button type="submit" name="add_admin" class="btn btn-dark w-100 fw-bold py-2 mt-2">
                            <i class="fa-solid fa-plus-circle me-1 text-warning"></i> إضافة مشرف
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- جدول قائمة الأدمن الحاليين -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0 text-secondary"><i class="fa-solid fa-users-gear me-2"></i>قائمة المشرفين (Admins)</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 text-center">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>اسم المستخدم</th>
                                    <th>البريد الإلكتروني</th>
                                    <th>الصلاحية</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($admins_result && $admins_result->num_rows > 0): ?>
                                    <?php while ($admin = $admins_result->fetch_assoc()): ?>
                                        <tr>
                                            <td>#<?= $admin['id'] ?></td>
                                            <td class="fw-semibold text-dark"><?= htmlspecialchars($admin['username']) ?></td>
                                            <td><?= htmlspecialchars($admin['email']) ?></td>
                                            <td><span class="badge bg-warning text-dark"><i class="fa-solid fa-shield me-1"></i>مدير نظام</span></td>
                                            <td>
                                                <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] != $admin['id']): ?>
                                                    <a href="admin.php?delete=<?= $admin['id'] ?>" 
                                                       class="btn btn-sm btn-outline-danger" 
                                                       onclick="return confirm('هل أنت متأكد من رغبتك في حذف هذا المشرف؟');">
                                                        <i class="fa-solid fa-trash me-1"></i> حذف
                                                    </a>
                                                <?php else: ?>
                                                    <span class="badge bg-light text-muted border">الحساب الحالي</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">لا يوجد مشرفون مسجلون.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>