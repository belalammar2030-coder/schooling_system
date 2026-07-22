<?php
require_once 'auth_check.php';
require_once 'db.php';
require_once 'lang_ar.php';

$msg = '';

// تسجيل سداد / رسوم طالب
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_fee'])) {
    $student_id   = (int)$_POST['student_id'];
    $fee_type     = trim($_POST['fee_type']);
    $amount       = (float)$_POST['amount'];
    $payment_date = $_POST['payment_date'];
    $notes        = trim($_POST['notes']);

    if ($student_id > 0 && $amount > 0) {
        $stmt = $conn->prepare("INSERT INTO student_fees (student_id, fee_type, amount, payment_date, notes) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("isdss", $student_id, $fee_type, $amount, $payment_date, $notes);
        $stmt->execute();
        $stmt->close();
        $msg = "تم تسجيل الرسوم/السداد للطالب بنجاح!";
    }
}

// حذف سجل
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM student_fees WHERE id = $id");
    header("Location: student_finance.php");
    exit();
}

// معرفة أسماء الأعمدة الموجودة في جدول الطلاب تلقائياً
$columns_res = $conn->query("SHOW COLUMNS FROM students");
$cols = [];
while ($col = $columns_res->fetch_assoc()) {
    $cols[] = $col['Field'];
}

// تحديد كيفية جلب اسم الطالب بناءً على المتاح في الجدول
if (in_array('student_name', $cols)) {
    $select_student_name = "s.student_name";
    $select_list_name    = "student_name";
} elseif (in_array('name', $cols)) {
    $select_student_name = "s.name";
    $select_list_name    = "name";
} elseif (in_array('first_name', $cols)) {
    $select_student_name = "CONCAT(s.first_name, ' ', COALESCE(s.last_name, ''))";
    $select_list_name    = "CONCAT(first_name, ' ', COALESCE(last_name, ''))";
} else {
    $select_student_name = "s.id";
    $select_list_name    = "id";
}

$has_grade = in_array('grade_level', $cols) ? "grade_level" : "'غير محدد' AS grade_level";
$has_grade_s = in_array('grade_level', $cols) ? "s.grade_level" : "'غير محدد' AS grade_level";

// فلترة حسب طالب محدد
$selected_student = isset($_GET['student_id']) ? (int)$_GET['student_id'] : 0;
$where_clause = $selected_student > 0 ? "WHERE sf.student_id = $selected_student" : "";

// جلب قائمة الطلاب للنموذج
$students = $conn->query("SELECT id, $select_list_name AS student_disp_name, $has_grade FROM students ORDER BY student_disp_name ASC");

// جلب المقبوضات ومصاريف الطلاب
$sql = "SELECT sf.*, $select_student_name AS student_name, $has_grade_s 
        FROM student_fees sf 
        JOIN students s ON sf.student_id = s.id 
        $where_clause 
        ORDER BY sf.payment_date DESC, sf.id DESC";
$records = $conn->query($sql);

// مجموع المقبوضات
$total_sql = "SELECT SUM(amount) as total FROM student_fees sf $where_clause";
$total_amount = $conn->query($total_sql)->fetch_assoc()['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>مصاريف ورسوم الطلاب - <?= $lang['system_name'] ?? 'النظام المدرسي' ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style> body { font-family: 'Cairo', sans-serif; background-color: #f8f9fa; } </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">🎓 <?= $lang['system_name'] ?? 'النظام المدرسي' ?></a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="dashboard.php">لوحة التحكم</a></li>
                <li class="nav-item"><a class="nav-link" href="teacher_finance.php">رواتب المعلمين</a></li>
                <li class="nav-item"><a class="nav-link active fw-bold" href="student_finance.php">مصاريف الطلاب</a></li>
            </ul>
            <a href="logout.php" class="btn btn-outline-light btn-sm"><i class="fa-solid fa-right-from-bracket"></i> خروج</a>
        </div>
    </div>
</nav>

<div class="container">
    <?php if ($msg): ?><div class="alert alert-success text-center py-2"><?= $msg ?></div><?php endif; ?>

    <!-- فلترة الطلاب وإجمالي المبالغ المسددة -->
    <div class="row mb-4 align-items-center">
        <div class="col-md-7">
            <form method="GET" class="d-flex gap-2">
                <select name="student_id" class="form-select" onchange="this.form.submit()">
                    <option value="0">--- عرض جميع الطلاب ---</option>
                    <?php 
                    if ($students && $students->num_rows > 0) {
                        $students->data_seek(0);
                        while ($st = $students->fetch_assoc()): 
                        ?>
                            <option value="<?= $st['id'] ?>" <?= $selected_student == $st['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($st['student_disp_name']) ?> (<?= htmlspecialchars($st['grade_level'] ?? '') ?>)
                            </option>
                        <?php 
                        endwhile;
                    } 
                    ?>
                </select>
                <?php if ($selected_student > 0): ?>
                    <a href="student_finance.php" class="btn btn-outline-secondary">إلغاء الفلترة</a>
                <?php endif; ?>
            </form>
        </div>
        <div class="col-md-5 text-md-end mt-3 mt-md-0">
            <div class="p-3 bg-white rounded shadow-sm border border-success">
                <span class="text-muted fw-bold">إجمالي المقبوضات/السداد: </span>
                <span class="fs-4 fw-bold text-success me-2"><?= number_format($total_amount, 2) ?> $</span>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- نموذج تحصيل رسوم -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold"><i class="fa-solid fa-cash-register text-success me-1"></i> تسجيل تحصيل من طالب</div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">اختر الطالب</label>
                            <select name="student_id" class="form-select" required>
                                <option value="">-- اختر طالب --</option>
                                <?php 
                                if ($students && $students->num_rows > 0) {
                                    $students->data_seek(0);
                                    while ($st = $students->fetch_assoc()): 
                                    ?>
                                        <option value="<?= $st['id'] ?>"><?= htmlspecialchars($st['student_disp_name']) ?></option>
                                    <?php 
                                    endwhile; 
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">نوع الرسوم / البند</label>
                            <select name="fee_type" class="form-select" required>
                                <option value="قسط دراسي">قسط دراسي</option>
                                <option value="رسوم كتب">رسوم كتب</option>
                                <option value="رسوم مواصلات">رسوم مواصلات (باص)</option>
                                <option value="نشاط / أخرى">نشاط / أخرى</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">المبلغ المدفوع</label>
                            <input type="number" step="0.01" name="amount" class="form-control" placeholder="0.00" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">تاريخ الدفع</label>
                            <input type="date" name="payment_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">ملاحظات</label>
                            <textarea name="notes" class="form-control" rows="2" placeholder="مثال: القسط الأول للعام الدراسي"></textarea>
                        </div>
                        <button type="submit" name="add_fee" class="btn btn-success w-100 fw-bold">حفظ السداد</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- جدول سداد الطلاب -->
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold"><i class="fa-solid fa-receipt text-success me-1"></i> سجل تحصيلات رسوم الطلاب</div>
                <div class="card-body p-0">
                    <table class="table table-hover align-middle text-center mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>التاريخ</th>
                                <th>الطالب</th>
                                <th>البند</th>
                                <th>المبلغ</th>
                                <th>ملاحظات</th>
                                <th>حذف</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($records && $records->num_rows > 0): ?>
                                <?php while ($row = $records->fetch_assoc()): ?>
                                    <tr>
                                        <td><small class="text-muted"><?= $row['payment_date'] ?></small></td>
                                        <td class="text-start">
                                            <strong class="d-block"><?= htmlspecialchars($row['student_name']) ?></strong>
                                            <small class="text-muted"><?= htmlspecialchars($row['grade_level'] ?? '') ?></small>
                                        </td>
                                        <td><span class="badge bg-light text-dark border"><?= $row['fee_type'] ?></span></td>
                                        <td class="fw-bold text-success"><?= number_format($row['amount'], 2) ?> $</td>
                                        <td class="text-start"><small><?= htmlspecialchars($row['notes'] ?: '-') ?></small></td>
                                        <td>
                                            <a href="student_finance.php?delete=<?= $row['id'] ?>" onclick="return confirm('تأكيد الحذف؟')" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="6" class="text-muted py-3">لا توجد عمليات سداد مسجلة للطلاب.</td></tr>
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