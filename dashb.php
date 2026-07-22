<?php
require_once 'auth_check.php';
require_once 'db.php';
require_once 'lang_ar.php';
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - <?= $lang['system_name'] ?? 'النظام المدرسي' ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Cairo', sans-serif; background-color: #f8f9fa; }
        .dash-card { transition: all 0.3s ease; border: none; border-radius: 12px; }
        .dash-card:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0,0,0,0.1) !important; }
        .icon-circle { width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }
    </style>
</head>
<body>

<!-- شريط التنقل العلوي -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">🎓 <?= $lang['system_name'] ?? 'النظام المدرسي' ?></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link active" href="dashboard.php">لوحة التحكم</a></li>
                <li class="nav-item"><a class="nav-link" href="student_finance.php">رسوم الطلاب</a></li>
                <li class="nav-item"><a class="nav-link" href="teacher_finance.php">رواتب المعلمين</a></li>
                <li class="nav-item"><a class="nav-link" href="financial_report.php">التقرير المالي</a></li>
            </ul>
            <a href="logout.php" class="btn btn-outline-light btn-sm"><i class="fa-solid fa-right-from-bracket me-1"></i> تسجيل الخروج</a>
        </div>
    </div>
</nav>

<div class="container mb-5">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold m-0">لوحة التحكم الرئيسية</h3>
            <p class="text-muted small">مرحباً بك في نظام إدارة المدرسة والمكتب المالي</p>
        </div>
        <a href="index.php" class="btn btn-outline-primary btn-sm"><i class="fa-solid fa-globe me-1"></i> الصفحة الرئيسية</a>
    </div>

    <!-- قسم الإدارة المالية والمالية الشاملة -->
    <h5 class="fw-bold mb-3 text-secondary"><i class="fa-solid fa-coins me-2"></i> النظام والإدارة المالية</h5>
    <div class="row g-4 mb-5">
        
        <!-- التقرير المالي الشامل (المكسب والخسارة) -->
        <div class="col-md-6 col-lg-3">
            <a href="financial_report.php" class="text-decoration-none">
                <div class="card dash-card shadow-sm h-100 bg-white p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted d-block small fw-bold">التقرير المالي</span>
                            <h6 class="fw-bold text-primary mt-1 mb-0">الأرباح والخسائر</h6>
                        </div>
                        <div class="icon-circle bg-primary-subtle text-primary">
                            <i class="fa-solid fa-chart-pie"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- رسوم ومصاريف الطلاب -->
        <div class="col-md-6 col-lg-3">
            <a href="student_finance.php" class="text-decoration-none">
                <div class="card dash-card shadow-sm h-100 bg-white p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted d-block small fw-bold">الإيرادات والتحصيل</span>
                            <h6 class="fw-bold text-success mt-1 mb-0">رسوم الطلاب</h6>
                        </div>
                        <div class="icon-circle bg-success-subtle text-success">
                            <i class="fa-solid fa-cash-register"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- رواتب المعلمين والموظفين -->
        <div class="col-md-6 col-lg-3">
            <a href="teacher_finance.php" class="text-decoration-none">
                <div class="card dash-card shadow-sm h-100 bg-white p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted d-block small fw-bold">المصروفات النقدية</span>
                            <h6 class="fw-bold text-warning mt-1 mb-0">رواتب المعلمين</h6>
                        </div>
                        <div class="icon-circle bg-warning-subtle text-warning">
                            <i class="fa-solid fa-hand-holding-dollar"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- المصروفات والصيانة -->
        <div class="col-md-6 col-lg-3">
            <a href="expenses.php" class="text-decoration-none">
                <div class="card dash-card shadow-sm h-100 bg-white p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted d-block small fw-bold">التكاليف التشغيلية</span>
                            <h6 class="fw-bold text-danger mt-1 mb-0">المصاريف والصيانة</h6>
                        </div>
                        <div class="icon-circle bg-danger-subtle text-danger">
                            <i class="fa-solid fa-wrench"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>

    </div>

    <!-- قسم الإدارة الأكاديمية -->
    <h5 class="fw-bold mb-3 text-secondary"><i class="fa-solid fa-graduation-cap me-2"></i> الشؤون الأكاديمية</h5>
    <div class="row g-4">
        
        <div class="col-md-6 col-lg-4">
            <a href="students.php" class="text-decoration-none">
                <div class="card dash-card shadow-sm h-100 bg-white p-3">
                    <div class="d-flex align-items-center">
                        <div class="icon-circle bg-info-subtle text-info me-3">
                            <i class="fa-solid fa-user-graduate"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-1">إدارة الطلاب</h6>
                            <span class="text-muted small">تسجيل وتعديل بيانات الطلاب</span>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-lg-4">
            <a href="teachers.php" class="text-decoration-none">
                <div class="card dash-card shadow-sm h-100 bg-white p-3">
                    <div class="d-flex align-items-center">
                        <div class="icon-circle bg-secondary-subtle text-secondary me-3">
                            <i class="fa-solid fa-chalkboard-user"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-1">إدارة المعلمين</h6>
                            <span class="text-muted small">بيانات وتخصصات المعلمين</span>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-lg-4">
            <a href="classes.php" class="text-decoration-none">
                <div class="card dash-card shadow-sm h-100 bg-white p-3">
                    <div class="d-flex align-items-center">
                        <div class="icon-circle bg-dark-subtle text-dark me-3">
                            <i class="fa-solid fa-school"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-1">الفصول والحصص</h6>
                            <span class="text-muted small">توزيع الطلاب والجداول</span>
                        </div>
                    </div>
                </div>
            </a>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>