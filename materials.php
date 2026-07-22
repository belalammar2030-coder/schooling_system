<?php
require_once 'auth_check.php';
require_once 'db.php';
require_once 'lang_ar.php';

$msg = '';
$upload_dir = 'uploads/materials/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// إضافة كتاب أو محاضرة
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_material'])) {
    $title        = trim($_POST['title']);
    $type         = trim($_POST['type']);
    $grade_level  = trim($_POST['grade_level']);
    $subject_name = trim($_POST['subject_name']);
    $file_or_link = '';

    // إما رابط محاضرة خارجية أو رفع ملف كتاب PDF
    if (!empty($_POST['link'])) {
        $file_or_link = trim($_POST['link']);
    } elseif (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
        $file_name = time() . '_' . basename($_FILES['file']['name']);
        $target_file = $upload_dir . $file_name;
        if (move_uploaded_file($_FILES['file']['tmp_name'], $target_file)) {
            $file_or_link = $target_file;
        }
    }

    if (!empty($title) && !empty($file_or_link)) {
        $stmt = $conn->prepare("INSERT INTO materials (title, type, grade_level, subject_name, file_or_link) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $title, $type, $grade_level, $subject_name, $file_or_link);
        $stmt->execute();
        $stmt->close();
        $msg = "تمت إضافة المحتوى التعليمي بنجاح!";
    }
}

// حذف عنصر
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $res = $conn->query("SELECT file_or_link FROM materials WHERE id = $id")->fetch_assoc();
    if ($res && file_exists($res['file_or_link'])) {
        unlink($res['file_or_link']);
    }
    $conn->query("DELETE FROM materials WHERE id = $id");
    header("Location: materials.php");
    exit();
}

$materials = $conn->query("SELECT * FROM materials ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>الكتب والمحاضرات - <?= $lang['system_name'] ?></title>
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
                <li class="nav-item"><a class="nav-link" href="expenses.php">الحسابات والمصروفات</a></li>
                <li class="nav-item"><a class="nav-link active fw-bold" href="materials.php">الكتب والمحاضرات</a></li>
            </ul>
            <a href="logout.php" class="btn btn-outline-light btn-sm"><i class="fa-solid fa-right-from-bracket"></i> خروج</a>
        </div>
    </div>
</nav>

<div class="container">
    <?php if ($msg): ?><div class="alert alert-success text-center py-2"><?= $msg ?></div><?php endif; ?>

    <div class="row g-4">
        <!-- إضافة محتوى -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold"><i class="fa-solid fa-book-medical text-primary me-1"></i> إضافة كتاب أو محاضرة</div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">العنوان</label>
                            <input type="text" name="title" class="form-control" placeholder="مثال: كتاب الفيزياء / محاضرة 1" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">نوع المحتوى</label>
                            <select name="type" class="form-select" required>
                                <option value="كتاب دراسي">كتاب دراسي</option>
                                <option value="محاضرة مرئية">محاضرة مرئية (رابط)</option>
                                <option value="ملخص/ملف">ملخص / ملف PDF</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">المادة الدراسية</label>
                            <input type="text" name="subject_name" class="form-control" placeholder="مثال: الكيمياء" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">الصف الدراسي Target</label>
                            <input type="text" name="grade_level" class="form-control" placeholder="مثال: الثاني الثانوي" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">رفع ملف (PDF/صورة)</label>
                            <input type="file" name="file" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">أو ضع رابط محاضرة (YouTube/Drive)</label>
                            <input type="url" name="link" class="form-control" placeholder="https://...">
                        </div>
                        <button type="submit" name="add_material" class="btn btn-primary w-100 fw-bold">حفظ المحتوى</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- مكتبة المحتوى -->
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold"><i class="fa-solid fa-book-open text-primary me-1"></i> المكتبة والمحاضرات المتاحة</div>
                <div class="card-body p-0">
                    <table class="table table-hover align-middle text-center mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>العنوان</th>
                                <th>النوع</th>
                                <th>المادة / الصف</th>
                                <th>الرابط / الملف</th>
                                <th>حذف</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($materials && $materials->num_rows > 0): ?>
                                <?php while ($row = $materials->fetch_assoc()): ?>
                                    <tr>
                                        <td class="fw-bold text-start"><?= htmlspecialchars($row['title']) ?></td>
                                        <td><span class="badge bg-info text-dark"><?= $row['type'] ?></span></td>
                                        <td>
                                            <span class="d-block text-primary fw-semibold"><?= htmlspecialchars($row['subject_name']) ?></span>
                                            <small class="text-muted"><?= htmlspecialchars($row['grade_level']) ?></small>
                                        </td>
                                        <td>
                                            <?php if (filter_var($row['file_or_link'], FILTER_VALIDATE_URL)): ?>
                                                <a href="<?= $row['file_or_link'] ?>" target="_blank" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-video"></i> مشاهدة</a>
                                            <?php else: ?>
                                                <a href="<?= $row['file_or_link'] ?>" download class="btn btn-sm btn-outline-success"><i class="fa-solid fa-download"></i> تحميل</a>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="materials.php?delete=<?= $row['id'] ?>" onclick="return confirm('تأكيد الحذف؟')" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="text-muted py-3">لا توجد كتب أو محاضرات مرفوعة.</td></tr>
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