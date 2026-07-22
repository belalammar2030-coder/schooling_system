<?php
require_once 'auth_check.php';
require_once 'db.php';
require_once 'lang_ar.php';

$student_id = (int)($_GET['student_id'] ?? 0);

if ($student_id <= 0) {
    die("طالب غير محدد!");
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

// جلب درجات الطالب
$stmt = $conn->prepare("SELECT * FROM grades WHERE student_id = ? ORDER BY id ASC");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$grades = $stmt->get_result();
$stmt->close();

$total_score = 0;
$total_max = 0;
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>شهادة نتيجة - <?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Cairo', sans-serif; background-color: #f4f6f9; }
        .certificate-card {
            border: 8px double #0d6efd;
            border-radius: 12px;
            background: #ffffff;
            padding: 2.5rem;
            max-width: 800px;
            margin: 2rem auto;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        @media print {
            .no-print { display: none !important; }
            body { background-color: #ffffff; }
            .certificate-card { box-shadow: none; border-color: #000; margin: 0 auto; width: 100%; }
        }
    </style>
</head>
<body>

<div class="container text-center mt-3 no-print">
    <a href="grades.php" class="btn btn-secondary me-2"><i class="fa-solid fa-arrow-right"></i> عودة لجدول الدرجات</a>
    <button onclick="window.print()" class="btn btn-success fw-bold"><i class="fa-solid fa-print"></i> طباعة الشهادة</button>
</div>

<div class="certificate-card">
    <!-- ترويسة الشهادة -->
    <div class="row align-items-center border-bottom pb-3 mb-4">
        <div class="col-3 text-start">
            <i class="fa-solid fa-graduation-cap display-4 text-primary"></i>
        </div>
        <div class="col-6 text-center">
            <h3 class="fw-bold text-primary mb-1"><?= $lang['system_name'] ?></h3>
            <h5 class="text-dark fw-bold mb-0">كشف درجات ونتيجة طالب</h5>
        </div>
        <div class="col-3 text-end text-muted fs-7">
            التاريخ: <?= date('Y/m/d') ?>
        </div>
    </div>

    <!-- بيانات الطالب -->
    <div class="row bg-light rounded p-3 mb-4 text-start">
        <div class="col-md-6 mb-2">
            <strong>اسم الطالب:</strong> <?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?>
        </div>
        <div class="col-md-6 mb-2">
            <strong>الصف الدراسي:</strong> <?= htmlspecialchars($student['grade_level']) ?>
        </div>
        <div class="col-md-6">
            <strong>الرقم التعريفي:</strong> #<?= $student['id'] ?>
        </div>
        <div class="col-md-6">
            <strong>البريد الإلكتروني:</strong> <?= htmlspecialchars($student['email'] ?: 'غير محدد') ?>
        </div>
    </div>

    <!-- جدول المواد والدرجات -->
    <table class="table table-bordered text-center align-middle mb-4">
        <thead class="table-primary">
            <tr>
                <th>المادة الدراسية</th>
                <th>الفصل الدراسي</th>
                <th>الدرجة العظمى</th>
                <th>الدرجة المحصلة</th>
                <th>التقدير</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($grades && $grades->num_rows > 0): ?>
                <?php while ($row = $grades->fetch_assoc()): 
                    $total_score += $row['score'];
                    $total_max   += $row['max_grade'];
                    $percentage   = ($row['max_grade'] > 0) ? ($row['score'] / $row['max_grade']) * 100 : 0;
                    
                    // تحديد التقدير
                    if ($percentage >= 90)     { $grade_txt = 'ممتاز'; $color = 'text-success'; }
                    elseif ($percentage >= 80) { $grade_txt = 'جيد جداً'; $color = 'text-primary'; }
                    elseif ($percentage >= 65) { $grade_txt = 'جيد'; $color = 'text-info'; }
                    elseif ($percentage >= 50) { $grade_txt = 'مقبول'; $color = 'text-warning'; }
                    else                      { $grade_txt = 'راسب'; $color = 'text-danger'; }
                ?>
                    <tr>
                        <td class="fw-bold"><?= htmlspecialchars($row['subject_name']) ?></td>
                        <td><?= htmlspecialchars($row['term']) ?></td>
                        <td><?= $row['max_grade'] ?></td>
                        <td class="fw-bold"><?= $row['score'] ?></td>
                        <td class="fw-bold <?= $color ?>"><?= $grade_txt ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5" class="text-muted py-3">لا توجد درجات مرصودة لهذا الطالب بعد.</td></tr>
            <?php endif; ?>
        </tbody>
        <?php if ($total_max > 0): 
            $final_percentage = round(($total_score / $total_max) * 100, 2);
        ?>
        <tfoot class="table-light fw-bold">
            <tr>
                <td colspan="2" class="text-end">المجموع الكلي:</td>
                <td><?= $total_max ?></td>
                <td><?= $total_score ?></td>
                <td>
                    <span class="badge bg-primary fs-6"><?= $final_percentage ?>%</span>
                </td>
            </tr>
        </tfoot>
        <?php endif; ?>
    </table>

    <!-- التوقيعات -->
    <div class="row text-center mt-5 pt-3">
        <div class="col-6">
            <p class="fw-bold mb-4">مربّي الصف / المعلم</p>
            <p class="text-muted">...........................</p>
        </div>
        <div class="col-6">
            <p class="fw-bold mb-4">ختم إدارة المدرسة وتوقيع المدير</p>
            <p class="text-muted">...........................</p>
        </div>
    </div>
</div>

</body>
</html>