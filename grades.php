<?php
require_once 'auth_check.php';
require_once 'db.php';
require_once 'lang_ar.php';

$msg = '';

// إضافة درجة جديدة
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_grade'])) {
    $student_id   = (int)$_POST['student_id'];
    $subject_name = trim($_POST['subject_name']);
    $score        = (float)$_POST['score'];
    $max_grade    = (float)($_POST['max_grade'] ?? 100);
    $term         = trim($_POST['term']);

    if ($student_id > 0 && !empty($subject_name)) {
        $stmt = $conn->prepare("INSERT INTO grades (student_id, subject_name, score, max_grade, term) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("isdds", $student_id, $subject_name, $score, $max_grade, $term);
        $stmt->execute();
        $stmt->close();
        $msg = "تمت إضافة الدرجة بنجاح!";
    }
}

// حذف درجة
if (isset($_GET['delete'])) {
    $grade_id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM grades WHERE id = ?");
    $stmt->bind_param("i", $grade_id);
    $stmt->execute();
    $stmt->close();
    header("Location: grades.php");
    exit();
}

// جلب جميع الطلاب للاختيار منهم
$students = $conn->query("SELECT id, first_name, last_name, grade_level FROM students ORDER BY first_name ASC");

// جلب الدرجات مع أسماء الطلاب
$grades = $conn->query("
    SELECT g.*, s.first_name, s.last_name, s.grade_level 
    FROM grades g 
    JOIN students s ON g.student_id = s.id 
    ORDER BY g.id DESC
");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة الدرجات - <?= $lang['system_name'] ?></title>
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
                <li class="nav-item"><a class="nav-link" href="attendance.php">كشف الحضور</a></li>
                <li class="nav-item"><a class="nav-link active fw-bold" href="grades.php">إدارة الدرجات</a></li>
            </ul>
            <a href="logout.php" class="btn btn-outline-light btn-sm"><i class="fa-solid fa-right-from-bracket"></i> خروج</a>
        </div>
    </div>
</nav>

<div class="container">
    <?php if (!empty($msg)): ?>
        <div class="alert alert-success text-center py-2"><?= $msg ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- نموذج إدخال الدرجة -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold"><i class="fa-solid fa-pen-to-square text-primary me-1"></i> رصد درجة طالب</div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">اختر الطالب</label>
                            <select name="student_id" class="form-select" required>
                                <option value="">-- اختر من القائمة --</option>
                                <?php if ($students): ?>
                                    <?php while ($st = $students->fetch_assoc()): ?>
                                        <option value="<?= $st['id'] ?>">
                                            <?= htmlspecialchars($st['first_name'] . ' ' . $st['last_name'] . ' (' . $st['grade_level'] . ')') ?>
                                        </option>
                                    <?php endwhile; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">اسم المادة</label>
                            <input type="text" name="subject_name" class="form-control" placeholder="مثال: الرياضيات" required>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label fw-semibold">الدرجة المحصلة</label>
                                <input type="number" step="0.5" name="score" class="form-control" placeholder="مثال: 85" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold">الدرجة العظمى</label>
                                <input type="number" step="0.5" name="max_grade" class="form-control" value="100" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">الفصل الدراسي</label>
                            <select name="term" class="form-select">
                                <option value="الفصل الدراسي الأول">الفصل الدراسي الأول</option>
                                <option value="الفصل الدراسي الثاني">الفصل الدراسي الثاني</option>
                            </select>
                        </div>
                        <button type="submit" name="add_grade" class="btn btn-primary w-100 fw-bold">
                            <i class="fa-solid fa-floppy-disk me-1"></i> حفظ الدرجة
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- جدول الدرجات المسجلة -->
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
                    <span><i class="fa-solid fa-graduation-cap text-primary me-1"></i> سجل الدرجات الرواصد</span>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover align-middle mb-0 text-center">
                        <thead class="table-light">
                            <tr>
                                <th>الطالب</th>
                                <th>المادة</th>
                                <th>الدرجة</th>
                                <th>الفصل</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($grades && $grades->num_rows > 0): ?>
                                <?php while ($g = $grades->fetch_assoc()): ?>
                                    <tr>
                                        <td>
                                            <strong class="d-block"><?= htmlspecialchars($g['first_name'] . ' ' . $g['last_name']) ?></strong>
                                            <small class="text-muted"><?= htmlspecialchars($g['grade_level']) ?></small>
                                        </td>
                                        <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($g['subject_name']) ?></span></td>
                                        <td>
                                            <span class="fw-bold <?= ($g['score'] >= ($g['max_grade']/2)) ? 'text-success' : 'text-danger' ?>">
                                                <?= $g['score'] ?> / <?= $g['max_grade'] ?>
                                            </span>
                                        </td>
                                        <td><small><?= htmlspecialchars($g['term']) ?></small></td>
                                        <td>
                                            <a href="report_card.php?student_id=<?= $g['student_id'] ?>" class="btn btn-sm btn-outline-primary me-1" title="عرض الشهادة">
                                                <i class="fa-solid fa-award"></i> الشهادة
                                            </a>
                                            <a href="grades.php?delete=<?= $g['id'] ?>" onclick="return confirm('هل تأكيد حذف هذه الدرجة؟')" class="btn btn-sm btn-outline-danger">
                                                <i class="fa-solid fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="text-muted py-3">لا يوجد درجات مسجلة حتى الآن.</td></tr>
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