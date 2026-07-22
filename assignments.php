<?php
require_once 'auth_check.php';
require_once 'db.php';
require_once 'lang_ar.php';

$msg = '';

// إنشاء مجلد التنزيلات إن لم يكن موجوداً
$upload_dir = 'uploads/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// إضافة واجب جديد مع ملف مرفق
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_assignment'])) {
    $title       = trim($_POST['title']);
    $description = trim($_POST['description']);
    $grade_level = trim($_POST['grade_level']);
    $due_date    = $_POST['due_date'];
    $file_path   = NULL;

    // رفع الملف إن وجد
    if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
        $file_name = time() . '_' . basename($_FILES['file']['name']);
        $target_file = $upload_dir . $file_name;
        if (move_uploaded_file($_FILES['file']['tmp_name'], $target_file)) {
            $file_path = $target_file;
        }
    }

    $stmt = $conn->prepare("INSERT INTO assignments (title, description, grade_level, file_path, due_date) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $title, $description, $grade_level, $file_path, $due_date);
    $stmt->execute();
    $stmt->close();
    $msg = "تم نشر الواجب والملف المرفق بنجاح!";
}

// حذف واجب
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    // حذف الملف المرفق من السيرفر
    $res = $conn->query("SELECT file_path FROM assignments WHERE id = $id")->fetch_assoc();
    if ($res && $res['file_path'] && file_exists($res['file_path'])) {
        unlink($res['file_path']);
    }

    $conn->query("DELETE FROM assignments WHERE id = $id");
    header("Location: assignments.php");
    exit();
}

$assignments = $conn->query("SELECT * FROM assignments ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة الواجبات والملفات - <?= $lang['system_name'] ?></title>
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
                <li class="nav-item"><a class="nav-link" href="grades.php">الدرجات</a></li>
                <li class="nav-item"><a class="nav-link" href="schedule.php">جدول الحصص</a></li>
                <li class="nav-item"><a class="nav-link active fw-bold" href="assignments.php">الواجبات والملفات</a></li>
            </ul>
            <a href="logout.php" class="btn btn-outline-light btn-sm"><i class="fa-solid fa-right-from-bracket"></i> خروج</a>
        </div>
    </div>
</nav>

<div class="container">
    <?php if ($msg): ?>
        <div class="alert alert-success text-center py-2"><?= $msg ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- إضافة واجب -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold"><i class="fa-solid fa-file-arrow-up text-primary me-1"></i> رفع واجب أو ملف تعليمي</div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">عنوان الواجب / الملف</label>
                            <input type="text" name="title" class="form-control" placeholder="مثال: واجب الفصل الأول" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">الصف الدراسي Target</label>
                            <input type="text" name="grade_level" class="form-control" placeholder="مثال: الأول الثانوي" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">آخر موعد لتسليم الواجب</label>
                            <input type="date" name="due_date" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">الوصف / ملاحظات</label>
                            <textarea name="description" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">الملف المرفق (PDF, Word, Image)</label>
                            <input type="file" name="file" class="form-control">
                        </div>
                        <button type="submit" name="add_assignment" class="btn btn-primary w-100 fw-bold">نشر الواجب</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- قائمة الواجبات -->
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold"><i class="fa-solid fa-folder-open text-primary me-1"></i> قائمة الواجبات والملفات المرفوعة</div>
                <div class="card-body p-0">
                    <table class="table table-hover text-center align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>العنوان</th>
                                <th>الصف</th>
                                <th>موعد التسليم</th>
                                <th>الملف</th>
                                <th>حذف</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($assignments && $assignments->num_rows > 0): ?>
                                <?php while ($row = $assignments->fetch_assoc()): ?>
                                    <tr>
                                        <td class="text-start">
                                            <strong class="d-block"><?= htmlspecialchars($row['title']) ?></strong>
                                            <small class="text-muted"><?= htmlspecialchars($row['description'] ?: 'لا يوجد وصف') ?></small>
                                        </td>
                                        <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($row['grade_level']) ?></span></td>
                                        <td><span class="badge bg-warning text-dark"><?= $row['due_date'] ?></span></td>
                                        <td>
                                            <?php if ($row['file_path']): ?>
                                                <a href="<?= $row['file_path'] ?>" download class="btn btn-sm btn-outline-success"><i class="fa-solid fa-download"></i> تحميل</a>
                                            <?php else: ?>
                                                <span class="text-muted fs-7">لا يوجد</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="assignments.php?delete=<?= $row['id'] ?>" onclick="return confirm('تأكيد حذف الملف؟')" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="text-muted py-3">لا توجد واجبات مرفوعة حالياً.</td></tr>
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