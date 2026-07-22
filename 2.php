<?php
session_start();
require_once 'db.php';
require_once 'lang_ar.php';
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $lang['system_name'] ?? 'النظام المدرسي الذكي' ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Cairo', sans-serif; background-color: #f8f9fa; }
        .hero-section { background: linear-gradient(135deg, #0d6efd, #0b5ed7); color: white; padding: 60px 0; border-bottom-left-radius: 30px; border-bottom-right-radius: 30px; }
        .quick-card { border: none; border-radius: 12px; transition: transform 0.2s; }
        .quick-card:hover { transform: translateY(-4px); }
    </style>
</head>
<body>

<!-- شريط التنقل العلوي -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">🎓 <?= $lang['system_name'] ?? 'النظام المدرسي' ?></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link active" href="index.php">الرئيسية</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item"><a class="nav-link" href="dashboard.php">لوحة التحكم</a></li>
                    <li class="nav-item"><a class="nav-link" href="student_finance.php">رسوم الطلاب</a></li>
                    <li class="nav-item"><a class="nav-link" href="financial_report.php">التقرير المالي</a></li>
                <?php endif; ?>
            </ul>
            <div>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="dashboard.php" class="btn btn-light btn-sm fw-bold me-2"><i class="fa-solid fa-gauge me-1"></i> لوحة التحكم</a>
                    <a href="logout.php" class="btn btn-outline-light btn-sm"><i class="fa-solid fa-right-from-bracket me-1"></i> خروج</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-light btn-sm fw-bold"><i class="fa-solid fa-right-to-bracket me-1"></i> دخول النظام</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<!-- القسم الترحيبي الرئيسي -->
<div class="hero-section text-center mb-5">
    <div class="container">
        <h1 class="fw-bold mb-3">مرحباً بك في منصة إدارة المدرسة والمالية</h1>
        <p class="lead opacity-75">نظام إلكتروني شامل لإدارة الطلاب والرواتب والمصروفات والتقارير المالية للربح والخسارة.</p>
        <?php if (!isset($_SESSION['user_id'])): ?>
            <a href="login.php" class="btn btn-warning btn-lg fw-bold mt-2 shadow-sm"><i class="fa-solid fa-key me-1"></i> تسجيل الدخول للنظام</a>
        <?php else: ?>
            <a href="financial_report.php" class="btn btn-warning btn-lg fw-bold mt-2 shadow-sm"><i class="fa-solid fa-chart-line me-1"></i> عرض التقرير المالي الشامل</a>
        <?php endif; ?>
    </div>
</div>

<div class="container mb-5">
    <h4 class="fw-bold text-center mb-4">الوصول السريع للخدمات</h4>

    <div class="row g-4">
        <!-- مصاريف ورسوم الطلاب -->
        <div class="col-md-4">
            <div class="card quick-card shadow-sm p-3 h-100 border-top border-primary border-4 text-center">
                <div class="card-body">
                    <div class="display-6 text-primary mb-3"><i class="fa-solid fa-cash-register"></i></div>
                    <h5 class="fw-bold">رسوم ومصروفات الطلاب</h5>
                    <p class="text-muted small">تحصيل الأقساط والرسوم الدراسية وتتبع المدفوعات.</p>
                    <a href="student_finance.php" class="btn btn-outline-primary btn-sm w-100">الانتقال لرسوم الطلاب</a>
                </div>
            </div>
        </div>

        <!-- رواتب المعلمين -->
        <div class="col-md-4">
            <div class="card quick-card shadow-sm p-3 h-100 border-top border-success border-4 text-center">
                <div class="card-body">
                    <div class="display-6 text-success mb-3"><i class="fa-solid fa-hand-holding-dollar"></i></div>
                    <h5 class="fw-bold">رواتب المعلمين</h5>
                    <p class="text-muted small">تسجيل وصرف المستحقات والرواتب للكادر التعليمي.</p>
                    <a href="teacher_finance.php" class="btn btn-outline-success btn-sm w-100">الانتقال للرواتب</a>
                </div>
            </div>
        </div>

        <!-- التقرير المالي الشامل -->
        <div class="col-md-4">
            <div class="card quick-card shadow-sm p-3 h-100 border-top border-warning border-4 text-center">
                <div class="card-body">
                    <div class="display-6 text-warning mb-3"><i class="fa-solid fa-chart-pie"></i></div>
                    <h5 class="fw-bold">التقرير المالي (المكسب/الخسارة)</h5>
                    <p class="text-muted small">حساب كافة الإيرادات والمصروفات ومعرفة صافي الربح.</p>
                    <a href="financial_report.php" class="btn btn-outline-warning text-dark btn-sm w-100 fw-bold">الانتقال للتقرير المالي</a>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="bg-dark text-light text-center py-3 mt-auto">
    <div class="container">
        <small>© <?= date('Y') ?> جميع الحقوق محفوظة - نظام إدارة المدرسة</small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>