<?php
require_once 'auth_check.php';
require_once 'db.php';
require_once 'lang_ar.php';

$message = "";
$date = date('Y-m-d');

// حفظ الحضور والغياب
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_attendance'])) {
    $attendance_data = $_POST['attendance'] ?? [];
    
    foreach ($attendance_data as $student_id => $status) {
        // فحص ما إذا كان يوجد تسجيل سابق لنفس الطالب في هذا اليوم
        $stmt_check = $conn->prepare("SELECT id FROM attendance WHERE student_id = ? AND attendance_date = ?");
        $stmt_check->bind_param("is", $student_id, $date);
        $stmt_check->execute();
        $res = $stmt_check->get_result();

        if ($res->num_rows > 0) {
            // تحديث الحضور
            $stmt = $conn->prepare("UPDATE attendance SET status = ? WHERE student_id = ? AND attendance_date = ?");
            $stmt->bind_param("sis", $status, $student_id, $date);
        } else {
            // إضافة تسجيل جديد
            $stmt = $conn->prepare("INSERT INTO attendance (student_id, attendance_date, status) VALUES (?, ?, ?)");
            $stmt->bind_param("iss", $student_id, $date, $status);
        }
        $stmt->execute();
        $stmt->close();
    }
    $message = '<div class="alert alert-success alert-dismissible fade show">تم حفظ كشف الحضور بنجاح اليوم (' . $date . ')!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
}

// جلب الطلاب وكشوفات حضورهم لهذا اليوم
$students = $conn->query("SELECT s.id, s.first_name, s.last_name, s.grade_level, a.status 
                          FROM students s 
                          LEFT JOIN attendance a ON s.id = a.student_id AND a.attendance_date = '$date'
                          ORDER BY s.id ASC");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>كشف الحضور والغياب - <?= $lang['system_name'] ?></title>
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
                <li class="nav-item"><a class="nav-link" href="index.php"><i class="fa-solid fa-users me-1"></i> إدارة الطلاب</a></li>
                <li class="nav-item"><a class="nav-link active fw-bold" href="attendance.php"><i class="fa-solid fa-calendar-check me-1"></i> كشف الحضور</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container my-4">
    <?= $message ?>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0"><i class="fa-solid fa-calendar-days me-2 text-primary"></i>كشف الحضور اليومي - بتاريخ: <?= $date ?></h5>
        </div>
        <div class="card-body p-0">
            <form method="POST" action="attendance.php">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-center">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>اسم الطالب</th>
                                <th>الصف</th>
                                <th>الحالة</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($students && $students->num_rows > 0): ?>
                                <?php while ($st = $students->fetch_assoc()): ?>
                                    <?php $current_status = $st['status'] ?? 'present'; ?>
                                    <tr>
                                        <td>#<?= $st['id'] ?></td>
                                        <td class="fw-semibold"><?= htmlspecialchars($st['first_name'] . ' ' . $st['last_name']) ?></td>
                                        <td><span class="badge bg-secondary"><?= htmlspecialchars($st['grade_level']) ?></span></td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <input type="radio" class="btn-check" name="attendance[<?= $st['id'] ?>]" id="pres_<?= $st['id'] ?>" value="present" <?= $current_status === 'present' ? 'checked' : '' ?>>
                                                <label class="btn btn-outline-success btn-sm" for="pres_<?= $st['id'] ?>">حاضر</label>

                                                <input type="radio" class="btn-check" name="attendance[<?= $st['id'] ?>]" id="abs_<?= $st['id'] ?>" value="absent" <?= $current_status === 'absent' ? 'checked' : '' ?>>
                                                <label class="btn btn-outline-danger btn-sm" for="abs_<?= $st['id'] ?>">غائب</label>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="4" class="text-muted py-4">لا يوجد طلاب لتسجيل حضورهم.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="p-3 bg-light text-end">
                    <button type="submit" name="save_attendance" class="btn btn-success fw-bold px-4">
                        <i class="fa-solid fa-floppy-disk me-1"></i> حفظ كشف الحضور
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>