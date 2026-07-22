<?php
require_once 'auth_check.php';
require_once 'db.php';
require_once 'lang_ar.php';

if ($_SESSION['role'] !== 'admin') {
    die("عذراً، هذه الصفحة مخصصة لمدير النظام فقط.");
}

$msg = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_admin'])) {
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = 'admin';

    $stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $username, $email, $password, $role);
    if ($stmt->execute()) {
        $msg = "تمت إضافة المشرف بنجاح!";
    } else {
        $error = "اسم المستخدم أو البريد موجود بالفعل!";
    }
    $stmt->close();
}

$admins = $conn->query("SELECT * FROM users WHERE role = 'admin' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة المشرفين - <?= $lang['system_name'] ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style> body { font-family: 'Cairo', sans-serif; background-color: #f8f9fa; } </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">🎓 <?= $lang['system_name'] ?></a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="dashboard.php">لوحة التحكم</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php">الطلاب</a></li>
                <li class="nav-item"><a class="nav-link" href="add_teacher.php">المعلمون</a></li>
                <li class="nav-item"><a class="nav-link active fw-bold" href="admin.php">المشرفون</a></li>
            </ul>
            <a href="logout.php" class="btn btn-outline-light btn-sm"><i class="fa-solid fa-right-from-bracket"></i> خروج</a>
        </div>
    </div>
</nav>

<div class="container">
    <?php if ($msg): ?><div class="alert alert-success text-center py-2"><?= $msg ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-danger text-center py-2"><?= $error ?></div><?php endif; ?>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold"><i class="fa-solid fa-user-shield text-primary me-1"></i> إضافة مشرف جديد</div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">اسم المشرف</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">البريد الإلكتروني</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">كلمة المرور</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" name="add_admin" class="btn btn-primary w-100 fw-bold">حفظ المشرف</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold"><i class="fa-solid fa-users-gear text-primary me-1"></i> مشرفو النظام الحالية</div>
                <div class="card-body p-0">
                    <table class="table table-hover align-middle text-center mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>اسم المشرف</th>
                                <th>البريد</th>
                                <th>الصلاحية</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($admins && $admins->num_rows > 0): ?>
                                <?php while ($a = $admins->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= $a['id'] ?></td>
                                        <td class="fw-bold"><?= htmlspecialchars($a['username']) ?></td>
                                        <td><?= htmlspecialchars($a['email']) ?></td>
                                        <td><span class="badge bg-danger">مدير نظام (Admin)</span></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>