<?php
require_once 'auth_check.php';
require_once 'db.php';
require_once 'lang_ar.php';

$student_id = (int)($_GET['id'] ?? 0);

if ($student_id <= 0) {
    header("Location: index.php");
    exit();
}

// جلب بيانات الطالب
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$student) {
    die("الطالب غير موجود!");
}

// جلب سجل حضور الطالب
$stmt_att = $conn->prepare("SELECT * FROM attendance WHERE student_id = ? ORDER BY attendance_date DESC");
$stmt_att->bind_param("i", $student_id);
$stmt_att->execute();
$attendance_logs = $stmt_att->get_result();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تقرير الطالب - <?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Cairo', sans-serif; background-color: #fff; }
        @media print {
            .no-print { display: none !important; }
            body { background-color: #fff; }
        }
    </style>
</head>
<body>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <a href="index.php" class="btn btn-secondary"><i class="fa-solid fa-arrow-right me-1"></i> العودة للطلاب</a>
        <button onclick="window.print()" class="btn btn-primary fw-bold"><i class="fa-solid fa-print me-1"></i> طباعة التقرير</button>
    </div>

    <!-- رأس التقرير -->
    <div class="card border-2 border-primary p-4 mb-4">
        <div class="row align-items-center">
            <div class="col-8">
                <h3 class="fw-bold text-primary mb-1">🎓 <?= $lang['system_name'] ?></h3>
                <h5 class="text-muted">تقرير متابعة الطالب</h5>
            </div>
            <div class="col-4 text-end">
                <p class="mb-0 text-muted">التاريخ: <?= date('Y-m-d') ?></p>
            </div>
        </div>
        <hr>
        <div class="row fs-5">
            <div class="col-md-6 mb-2"><strong>اسم الطالب:</strong> <?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></div>
            <div class="col-md-6 mb-2"><strong>الصف الدراسي:</strong> <?= htmlspecialchars($student['grade_level']) ?></div>
            <div class="col-md-6"><strong>البريد الإلكتروني:</strong> <?= htmlspecialchars($student['email'] ?: 'غير محدد') ?></div>
            <div class="col-md-6"><strong>رقم الطالب:</strong> #<?= $student['id'] ?></div>
        </div>
    </div>

    <!-- سجل الحضور والغياب -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-dark text-white fw-bold">
            <i class="fa-solid fa-calendar-check me-2"></i> سجل الحضور والغياب التفصيلي
        </div>
        <div class="card-body p-0">
            <table class="table table-bordered align-middle text-center mb-0">
                <thead class="table-light">
                    <tr>
                        <th>التاريخ</th>
                        <th>الحالة</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($attendance_logs && $attendance_logs->num_rows > 0): ?>
                        <?php while ($log = $attendance_logs->fetch_assoc()): ?>
                            <tr>
                                <td><?= $log['attendance_date'] ?></td>
                                <td>
                                    <?php if ($log['status'] === 'present'): ?>
                                        <span class="badge bg-success fs-6">حاضر</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger fs-6">غائب</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="2" class="text-muted py-3">لا توجد سجلات حضور مسجلة لهذا الطالب حتى الآن.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>