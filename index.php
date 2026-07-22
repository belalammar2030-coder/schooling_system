<?php
require_once 'auth_check.php';
require_once 'db.php';
require_once 'lang_ar.php';

$message = "";

// إضافة طالب جديد
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_student'])) {
    $first_name  = trim($_POST['first_name'] ?? '');
    $last_name   = trim($_POST['last_name'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $grade_level = trim($_POST['grade_level'] ?? '');

    if (!empty($first_name) && !empty($last_name) && !empty($grade_level)) {
        $stmt = $conn->prepare("INSERT INTO students (first_name, last_name, email, grade_level) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $first_name, $last_name, $email, $grade_level);
        if ($stmt->execute()) {
            $message = '<div class="alert alert-success alert-dismissible fade show">تمت إضافة الطالب بنجاح!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
        } else {
            $message = '<div class="alert alert-danger alert-dismissible fade show">حدث خطأ أثناء الإضافة.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
        }
        $stmt->close();
    }
}

// حذف طالب (للأدمن فقط)
if (isset($_GET['delete'])) {
    checkRole(['admin']);
    $student_id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt->bind_param("i", $student_id);
    if ($stmt->execute()) {
        $message = '<div class="alert alert-success alert-dismissible fade show">تم حذف الطالب بنجاح.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
    $stmt->close();
}

// جلب قائمة الطلاب
$students = $conn->query("SELECT * FROM students ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة الطلاب - <?= $lang['system_name'] ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style> body { font-family: 'Cairo', sans-serif; background-color: #f8f9fa; } </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">🎓 <?= $lang['system_name'] ?></a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="dashboard.php"><i class="fa-solid fa-chart-line me-1"></i> لوحة التحكم</a></li>
                <li class="nav-item"><a class="nav-link active fw-bold" href="index.php"><i class="fa-solid fa-users me-1"></i> إدارة الطلاب</a></li>
                <li class="nav-item"><a class="nav-link" href="attendance.php"><i class="fa-solid fa-calendar-check me-1"></i> كشف الحضور</a></li>
            </ul>
            <div class="d-flex align-items-center text-white gap-3">
                <a href="logout.php" class="btn btn-sm btn-outline-light"><i class="fa-solid fa-right-from-bracket"></i> خروج</a>
            </div>
        </div>
    </div>
</nav>

<div class="container my-4">
    <?= $message ?>

    <div class="row g-4">
        <!-- نموذج إضافة طالب -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="fw-bold mb-0"><i class="fa-solid fa-user-plus me-2"></i>إضافة طالب جديد</h5>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="index.php">
                        <div class="mb-3">
                            <label class="form-label fw-bold">الاسم الأول</label>
                            <input type="text" name="first_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">الاسم الأخير</label>
                            <input type="text" name="last_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">البريد الإلكتروني</label>
                            <input type="email" name="email" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">الصف الدراسي</label>
                            <select name="grade_level" class="form-select" required>
                                <option value="">اختر الصف...</option>
                                <option value="الصف الأول">الصف الأول</option>
                                <option value="الصف الثاني">الصف الثاني</option>
                                <option value="الصف الثالث">الصف الثالث</option>
                            </select>
                        </div>
                        <button type="submit" name="add_student" class="btn btn-primary w-100 fw-bold py-2">
                            <i class="fa-solid fa-check me-1"></i> حفظ الطالب
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- جدول قائمة الطلاب -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0 text-secondary"><i class="fa-solid fa-graduation-cap me-2"></i>قائمة الطلاب</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 text-center">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>اسم الطالب</th>
                                    <th>البريد الإلكتروني</th>
                                    <th>الصف</th>
                                    <?php if ($_SESSION['role'] === 'admin'): ?><th>الإجراءات</th><?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($students && $students->num_rows > 0): ?>
                                    <?php while ($st = $students->fetch_assoc()): ?>
                                        <tr>
                                            <td>#<?= $st['id'] ?></td>
                                            <td class="fw-semibold"><?= htmlspecialchars($st['first_name'] . ' ' . $st['last_name']) ?></td>
                                            <td><?= htmlspecialchars($st['email']) ?></td>
                                            <td><span class="badge bg-info text-dark"><?= htmlspecialchars($st['grade_level']) ?></span></td>
                                            <?php if ($_SESSION['role'] === 'admin'): ?>
                                                <td>
                                                    <a href="index.php?delete=<?= $st['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('هل أنت متأكد؟');">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </a>
                                                </td>
                                            <?php endif; ?>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="5" class="text-muted py-4">لا يوجد طلاب مسجلون حتى الآن.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>