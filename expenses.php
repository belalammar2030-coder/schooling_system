<?php
require_once 'auth_check.php';
require_once 'db.php';
require_once 'lang_ar.php';

$msg = '';

// تسجيل مصروف / شراء جديد
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_expense'])) {
    $title        = trim($_POST['title']);
    $category     = trim($_POST['category']);
    $amount       = (float)$_POST['amount'];
    $expense_date = $_POST['expense_date'];
    $notes        = trim($_POST['notes']);

    if (!empty($title) && $amount > 0) {
        $stmt = $conn->prepare("INSERT INTO expenses (title, category, amount, expense_date, notes) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdss", $title, $category, $amount, $expense_date, $notes);
        $stmt->execute();
        $stmt->close();
        $msg = "تم تسجيل العملية المالية بنجاح!";
    }
}

// حذف سجل
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM expenses WHERE id = $id");
    header("Location: expenses.php");
    exit();
}

// حساب المجموع الكلي للمصروفات
$total_expenses = $conn->query("SELECT SUM(amount) as total FROM expenses")->fetch_assoc()['total'] ?? 0;

// جلب السجلات
$expenses = $conn->query("SELECT * FROM expenses ORDER BY expense_date DESC, id DESC");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>الحسابات والمصروفات - <?= $lang['system_name'] ?></title>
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
                <li class="nav-item"><a class="nav-link active fw-bold" href="expenses.php">الحسابات والمصروفات</a></li>
                <li class="nav-item"><a class="nav-link" href="materials.php">الكتب والمحاضرات</a></li>
            </ul>
            <a href="logout.php" class="btn btn-outline-light btn-sm"><i class="fa-solid fa-right-from-bracket"></i> خروج</a>
        </div>
    </div>
</nav>

<div class="container">
    <?php if ($msg): ?><div class="alert alert-success text-center py-2"><?= $msg ?></div><?php endif; ?>

    <!-- إجمالي المصروفات -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card bg-primary text-white shadow-sm border-0">
                <div class="card-body d-flex justify-content-between align-items-center py-3">
                    <div>
                        <h5 class="mb-1">إجمالي المصروفات والمشتريات المسجلة</h5>
                        <small class="opacity-75">مجموع لكافة العمليات المالية اليومية</small>
                    </div>
                    <h2 class="fw-bold mb-0"><?= number_format($total_expenses, 2) ?> $</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- إضافة عملية جديدة -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold"><i class="fa-solid fa-file-invoice-dollar text-primary me-1"></i> تسجيل عملية جديدة</div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">بيان العملية / المشتريات</label>
                            <input type="text" name="title" class="form-control" placeholder="مثال: شراء أوراق ومستلزمات" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">التصنيف</label>
                            <select name="category" class="form-select" required>
                                <option value="مشتريات">مشتريات</option>
                                <option value="صيانة">صيانة</option>
                                <option value="رواتب">رواتب</option>
                                <option value="مصاريف تشغيلية">مصاريف تشغيلية</option>
                                <option value="أخرى">أخرى</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">المبلغ</label>
                            <input type="number" step="0.01" name="amount" class="form-control" placeholder="0.00" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">التاريخ</label>
                            <input type="date" name="expense_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">ملاحظات / التفاصيل</label>
                            <textarea name="notes" class="form-control" rows="2"></textarea>
                        </div>
                        <button type="submit" name="add_expense" class="btn btn-primary w-100 fw-bold">حفظ العملية</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- سجل اليومية والمصروفات -->
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold"><i class="fa-solid fa-receipt text-primary me-1"></i> دفتر اليومية والمشتريات</div>
                <div class="card-body p-0">
                    <table class="table table-hover align-middle text-center mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>التاريخ</th>
                                <th>البيان</th>
                                <th>التصنيف</th>
                                <th>المبلغ</th>
                                <th>حذف</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($expenses && $expenses->num_rows > 0): ?>
                                <?php while ($row = $expenses->fetch_assoc()): ?>
                                    <tr>
                                        <td><small class="text-muted"><?= $row['expense_date'] ?></small></td>
                                        <td class="text-start">
                                            <strong class="d-block"><?= htmlspecialchars($row['title']) ?></strong>
                                            <small class="text-muted"><?= htmlspecialchars($row['notes'] ?: 'بدون ملاحظات') ?></small>
                                        </td>
                                        <td><span class="badge bg-light text-dark border"><?= $row['category'] ?></span></td>
                                        <td class="fw-bold text-danger"><?= number_format($row['amount'], 2) ?> $</td>
                                        <td>
                                            <a href="expenses.php?delete=<?= $row['id'] ?>" onclick="return confirm('تأكيد الحذف؟')" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="text-muted py-3">لا توجد عمليات مالية مسجلة.</td></tr>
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