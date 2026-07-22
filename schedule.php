<?php
require_once 'auth_check.php';
require_once 'db.php';
require_once 'lang_ar.php';

$msg = '';

// إضافة حصة جديدة
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_schedule'])) {
    $grade_level  = trim($_POST['grade_level']);
    $day_of_week  = trim($_POST['day_of_week']);
    $subject_name = trim($_POST['subject_name']);
    $start_time   = $_POST['start_time'];
    $end_time     = $_POST['end_time'];
    $classroom    = trim($_POST['classroom']);

    $stmt = $conn->prepare("INSERT INTO schedules (grade_level, day_of_week, subject_name, start_time, end_time, classroom) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $grade_level, $day_of_week, $subject_name, $start_time, $end_time, $classroom);
    $stmt->execute();
    $stmt->close();
    $msg = "تمت إضافة الحصة إلى الجدول بنجاح!";
}

// حذف حصة
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM schedules WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: schedule.php");
    exit();
}

// جلب الجدول المدرسي
$schedules = $conn->query("SELECT * FROM schedules ORDER BY FIELD(day_of_week, 'الأحد', 'الإثنين', 'الثلاثاء', 'الأربعاء', 'الخميس'), start_time ASC");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>جدول الحصص والمواد - <?= $lang['system_name'] ?></title>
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
                <li class="nav-item"><a class="nav-link active fw-bold" href="schedule.php">جدول الحصص</a></li>
                <li class="nav-item"><a class="nav-link" href="assignments.php">الواجبات والملفات</a></li>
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
        <!-- إضافة حصة -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold"><i class="fa-solid fa-calendar-plus text-primary me-1"></i> إضافة حصة للجدول</div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">الصف الدراسي</label>
                            <input type="text" name="grade_level" class="form-control" placeholder="مثال: الأول الثانوي" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">اليوم</label>
                            <select name="day_of_week" class="form-select" required>
                                <option value="الأحد">الأحد</option>
                                <option value="الإثنين">الإثنين</option>
                                <option value="الثلاثاء">الثلاثاء</option>
                                <option value="الأربعاء">الأربعاء</option>
                                <option value="الخميس">الخميس</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">اسم المادة</label>
                            <input type="text" name="subject_name" class="form-control" placeholder="مثال: الفيزياء" required>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label fw-semibold">وقت البدء</label>
                                <input type="time" name="start_time" class="form-control" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold">وقت الانتهاء</label>
                                <input type="time" name="end_time" class="form-control" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">القاعة / الفصل</label>
                            <input type="text" name="classroom" class="form-control" value="القاعة 1" required>
                        </div>
                        <button type="submit" name="add_schedule" class="btn btn-primary w-100 fw-bold">حفظ الحصة</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- عرض الجدول -->
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold"><i class="fa-solid fa-table-list text-primary me-1"></i> الجدول الأسبوعي للمواد</div>
                <div class="card-body p-0">
                    <table class="table table-hover text-center align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>اليوم</th>
                                <th>الصف</th>
                                <th>المادة</th>
                                <th>التوقيت</th>
                                <th>القاعة</th>
                                <th>حذف</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($schedules && $schedules->num_rows > 0): ?>
                                <?php while ($row = $schedules->fetch_assoc()): ?>
                                    <tr>
                                        <td><span class="badge bg-primary fs-7"><?= htmlspecialchars($row['day_of_week']) ?></span></td>
                                        <td><?= htmlspecialchars($row['grade_level']) ?></td>
                                        <td class="fw-bold"><?= htmlspecialchars($row['subject_name']) ?></td>
                                        <td><small><?= date('g:i A', strtotime($row['start_time'])) ?> - <?= date('g:i A', strtotime($row['end_time'])) ?></small></td>
                                        <td><small class="text-muted"><?= htmlspecialchars($row['classroom']) ?></small></td>
                                        <td>
                                            <a href="schedule.php?delete=<?= $row['id'] ?>" onclick="return confirm('تأكيد الحذف؟')" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="6" class="text-muted py-3">لا توجد حصص مجدولة حالياً.</td></tr>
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