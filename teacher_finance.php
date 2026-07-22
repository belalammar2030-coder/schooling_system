<?php
require_once 'auth_check.php';
require_once 'db.php';
require_once 'lang_ar.php';

if ($_SESSION['role'] !== 'admin') {
    die("عذراً، هذه الصفحة مخصصة لمدير النظام فقط.");
}

$msg = '';

// تسجيل دفعة / راتب جديد للمعلم
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_salary'])) {
    $teacher_id   = (int)$_POST['teacher_id'];
    $type         = trim($_POST['type']);
    $amount       = (float)$_POST['amount'];
    $payment_date = $_POST['payment_date'];
    $notes        = trim($_POST['notes']);

    if ($teacher_id > 0 && $amount > 0) {
        $stmt = $conn->prepare("INSERT INTO teacher_salaries (teacher_id, type, amount, payment_date, notes) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("isdss", $teacher_id, $type, $amount, $payment_date, $notes);
        $stmt->execute();
        $stmt->close();
        $msg = "تم تسجيل العملية المالية للمعلم بنجاح!";
    }
}

// حذف سجل
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM teacher_salaries WHERE id = $id");
    header("Location: teacher_finance.php");
    exit();
}

// فلترة حسب معلم محدد
$selected_teacher = isset($_GET['teacher_id']) ? (int)$_GET['teacher_id'] : 0;
$where_clause = $selected_teacher > 0 ? "WHERE ts.teacher_id = $selected_teacher" : "";

// جلب قائمة المعلمين للنموذج والفلترة
$teachers = $conn->query("SELECT id, username, email FROM users WHERE role = 'teacher' ORDER BY username ASC");

// جلب السجلات المالية للمعلمين
$sql = "SELECT ts.*, u.username as teacher_name 
        FROM teacher_salaries ts 
        JOIN users u ON ts.teacher_id = u.id 
        $where_clause 
        ORDER BY ts.payment_date DESC, ts.id DESC";
$records = $conn->query($sql);

// مجموع المدفوعات للمُفلتر أو الكلي
$total_sql = "SELECT SUM(amount) as total FROM teacher_salaries ts $where_clause";
$total_amount = $conn->query($total_sql)->fetch_assoc()['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>مالية ورواتب المعلمين - <?= $lang['system_name'] ?></title>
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
                <li class="nav-item"><a class="nav-link active fw-bold" href="teacher_finance.php">رواتب المعلمين</a></li>
                <li class="nav-item"><a class="nav-link" href="student_finance.php">مصاريف الطلاب</a></li>
            </ul>
            <a href="logout.php" class="btn btn-outline-light btn-sm"><i class="fa-solid fa-right-from-bracket"></i> خروج</a>
        </div>
    </div>
</nav>

<div class="container">
    <?php if ($msg): ?><div class="alert alert-success text-center py-2"><?= $msg ?></div><?php endif; ?>

    <!-- شريط الفلترة وإجمالي المبلغ -->
    <div class="row mb-4 align-items-center">
        <div class="col-md-7">
            <form method="GET" class="d-flex gap-2">
                <select name="teacher_id" class="form-select" onchange="this.form.submit()">
                    <option value="0">--- عرض جميع المعلمين ---</option>
                    <?php 
                    $teachers->data_seek(0);
                    while ($t = $teachers->fetch_assoc()): 
                    ?>
                        <option value="<?= $t['id'] ?>" <?= $selected_teacher == $t['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($t['username']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
                <?php if ($selected_teacher > 0): ?>
                    <a href="teacher_finance.php" class="btn btn-outline-secondary">إلغاء الفلترة</a>
                <?php endif; ?>
            </form>
        </div>
        <div class="col-md-5 text-md-end mt-3 mt-md-0">
            <div class="p-3 bg-white rounded shadow-sm border border-primary">
                <span class="text-muted fw-bold">إجمالي المبالغ المدفوعة: </span>
                <span class="fs-4 fw-bold text-primary me-2"><?= number_format($total_amount, 2) ?> $</span>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- إضافة عملية صَرف لمعلم -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold"><i class="fa-solid fa-hand-holding-dollar text-primary me-1"></i> تسجيل راتب / صرف للمعلم</div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">اختر المعلم</label>
                            <select name="teacher_id" class="form-select" required>
                                <option value="">-- اختر معلم --</option>
                                <?php 
                                $teachers->data_seek(0);
                                while ($t = $teachers->fetch_assoc()): 
                                ?>
                                    <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['username']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">نوع الدفعة</label>
                            <select name="type" class="form-select" required>
                                <option value="راتب شهري">راتب شهري</option>
                                <option value="مكافأة">مكافأة</option>
                                <option value="سلفة / مصروفات">سلفة / مصروفات</option>
                                <option value="خصم">خصم</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">المبلغ</label>
                            <input type="number" step="0.01" name="amount" class="form-control" placeholder="0.00" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">تاريخ الصرف</label>
                            <input type="date" name="payment_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">ملاحظات / التفاصيل</label>
                            <textarea name="notes" class="form-control" rows="2" placeholder="مثال: راتب شهر 7 / مكافأة تقييم"></textarea>
                        </div>
                        <button type="submit" name="add_salary" class="btn btn-primary w-100 fw-bold">حفظ الدفعة</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- جدول مدفوعات المعلمين -->
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold"><i class="fa-solid fa-list-check text-primary me-1"></i> سجل مالية المعلمين</div>
                <div class="card-body p-0">
                    <table class="table table-hover align-middle text-center mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>التاريخ</th>
                                <th>المعلم</th>
                                <th>النوع</th>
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
                                        <td class="fw-bold"><?= htmlspecialchars($row['teacher_name']) ?></td>
                                        <td>
                                            <?php 
                                            $badge_class = match($row['type']) {
                                                'راتب شهري' => 'bg-success',
                                                'مكافأة' => 'bg-info text-dark',
                                                'خصم' => 'bg-danger',
                                                default => 'bg-warning text-dark'
                                            };
                                            ?>
                                            <span class="badge <?= $badge_class ?>"><?= $row['type'] ?></span>
                                        </td>
                                        <td class="fw-bold text-primary"><?= number_format($row['amount'], 2) ?> $</td>
                                        <td class="text-start"><small><?= htmlspecialchars($row['notes'] ?: '-') ?></small></td>
                                        <td>
                                            <a href="teacher_finance.php?delete=<?= $row['id'] ?>" onclick="return confirm('تأكيد الحذف؟')" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="6" class="text-muted py-3">لا توجد سجلات مالية مسجلة للمعلمين.</td></tr>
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