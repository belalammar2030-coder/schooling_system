<?php
require_once 'auth_check.php';
require_once 'db.php';
require_once 'lang_ar.php';

// دالة مساعدة لحساب إجمالي جدول بشرط معين وسلس للخطأ
function getTotal($conn, $query) {
    try {
        $res = $conn->query($query);
        if ($res) {
            $row = $res->fetch_assoc();
            return (float)($row['total'] ?? 0);
        }
    } catch (Exception $e) {
        return 0.0;
    }
    return 0.0;
}

// 1. الدخل المباشر / تحصيلات الطلاب
$total_income = getTotal($conn, "SELECT SUM(amount) AS total FROM student_fees");

// 2. إجمالي المبيعات
$total_sales = getTotal($conn, "SELECT SUM(total_amount) AS total FROM sales") 
            ?: getTotal($conn, "SELECT SUM(amount) AS total FROM sales");

// 3. إجمالي المشتريات
$total_purchases = getTotal($conn, "SELECT SUM(total_amount) AS total FROM purchases") 
                 ?: getTotal($conn, "SELECT SUM(amount) AS total FROM purchases");

// 4. إجمالي الرواتب المدفوعة
$total_salaries = getTotal($conn, "SELECT SUM(amount) AS total FROM teacher_salaries") 
                ?: getTotal($conn, "SELECT SUM(salary) AS total FROM teachers");

// 5. مصاريف الصيانة
$total_maintenance = getTotal($conn, "SELECT SUM(amount) AS total FROM expenses WHERE category LIKE '%صيانة%' OR category LIKE '%maintenance%'")
                   ?: getTotal($conn, "SELECT SUM(amount) AS total FROM maintenance");

// 6. المصروفات العامة الأخرى (كهرباء، ماء، أدوات...)
$total_general_expenses = getTotal($conn, "SELECT SUM(amount) AS total FROM expenses WHERE category NOT LIKE '%صيانة%' AND category NOT LIKE '%maintenance%'");

// إجمالي المصروفات الكلية (المشتريات + الرواتب + الصيانة + المصاريف العامة)
$total_expenses_all = $total_purchases + $total_salaries + $total_maintenance + $total_general_expenses;

// إجمالي الإيرادات الكلية (الدخل + المبيعات)
$total_revenue_all = $total_income + $total_sales;

// حساب المكسب / الخسارة الصافية
$net_profit = $total_revenue_all - $total_expenses_all;
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>التقرير المالي الشامل - <?= $lang['system_name'] ?? 'النظام المدرسي' ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Cairo', sans-serif; background-color: #f4f6f9; }
        .stat-card { border-radius: 12px; border: none; transition: transform 0.2s; }
        .stat-card:hover { transform: translateY(-3px); }
        .icon-box { width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">📊 Ta3leem - المركز المالي</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="dashboard.php">لوحة التحكم</a></li>
                <li class="nav-item"><a class="nav-link" href="student_finance.php">رسوم الطلاب</a></li>
                <li class="nav-item"><a class="nav-link" href="teacher_finance.php">الرواتب</a></li>
                <li class="nav-item"><a class="nav-link active fw-bold" href="financial_report.php">التقرير المالي</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mb-5">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark m-0"><i class="fa-solid fa-chart-line text-primary me-2"></i> الملخص والتقرير المالي العام</h3>
        <button onclick="window.print()" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-print"></i> طباعة التقرير</button>
    </div>

    <!-- بطاقة نتيجة الأرباح والخسائر -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0 bg-white">
                <div class="card-body p-4 text-center">
                    <h5 class="text-muted fw-semibold">صافي النتيجة (المكسب / الخسارة)</h5>
                    <div class="display-5 fw-bold my-2 <?= $net_profit >= 0 ? 'text-success' : 'text-danger' ?>">
                        <?= $net_profit >= 0 ? '+' : '' ?><?= number_format($net_profit, 2) ?> $
                    </div>
                    <span class="badge fs-6 <?= $net_profit >= 0 ? 'bg-success-subtle text-success border border-success' : 'bg-danger-subtle text-danger border border-danger' ?>">
                        <?= $net_profit >= 0 ? '📈 تحقيق أرباح صافية' : '📉 وجود عجز / خسارة' ?>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- الإيرادات والمصروفات الكلية -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card stat-card shadow-sm bg-white p-3 border-start border-success border-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted d-block small fw-bold">إجمالي الإيرادات والدخل</span>
                        <h3 class="fw-bold text-success mb-0"><?= number_format($total_revenue_all, 2) ?> $</h3>
                    </div>
                    <div class="icon-box bg-success-subtle text-success"><i class="fa-solid fa-arrow-down-left"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card stat-card shadow-sm bg-white p-3 border-start border-danger border-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted d-block small fw-bold">إجمالي المصروفات والنفقات</span>
                        <h3 class="fw-bold text-danger mb-0"><?= number_format($total_expenses_all, 2) ?> $</h3>
                    </div>
                    <div class="icon-box bg-danger-subtle text-danger"><i class="fa-solid fa-arrow-up-right"></i></div>
                </div>
            </div>
        </div>
    </div>

    <!-- تفاصيل البنود -->
    <div class="row g-3">
        <!-- الإيرادات والمبيعات -->
        <div class="col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white fw-bold text-success border-0 pt-3">
                    <i class="fa-solid fa-wallet me-1"></i> تفاصيل الإيرادات والدخل
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span><i class="fa-solid fa-user-graduate text-muted me-2"></i> تحصيلات رسوم الطلاب</span>
                            <span class="fw-bold text-dark"><?= number_format($total_income, 2) ?> $</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span><i class="fa-solid fa-basket-shopping text-muted me-2"></i> إجمالي المبيعات (مقصف/كتب)</span>
                            <span class="fw-bold text-dark"><?= number_format($total_sales, 2) ?> $</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- المصروفات والتكاليف -->
        <div class="col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white fw-bold text-danger border-0 pt-3">
                    <i class="fa-solid fa-file-invoice-dollar me-1"></i> تفاصيل المصروفات والتكاليف
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span><i class="fa-solid fa-money-bill-wave text-muted me-2"></i> رواتب المعلمين والموظفين</span>
                            <span class="fw-bold text-dark"><?= number_format($total_salaries, 2) ?> $</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span><i class="fa-solid fa-cart-flatbed text-muted me-2"></i> المشتريات والتوريدات</span>
                            <span class="fw-bold text-dark"><?= number_format($total_purchases, 2) ?> $</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span><i class="fa-solid fa-wrench text-muted me-2"></i> مصاريف الصيانة والأعطال</span>
                            <span class="fw-bold text-dark"><?= number_format($total_maintenance, 2) ?> $</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span><i class="fa-solid fa-receipt text-muted me-2"></i> مصروفات عمومية وتغشيلية</span>
                            <span class="fw-bold text-dark"><?= number_format($total_general_expenses, 2) ?> $</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

</div>

</body>
</html>