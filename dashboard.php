<?php
require_once 'auth_check.php';
require_once 'db.php';
require_once 'lang_ar.php';

// جلب إحصائيات النظام
$total_students    = $conn->query("SELECT COUNT(*) as count FROM students")->fetch_assoc()['count'] ?? 0;
$total_users       = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'] ?? 0;
$total_teachers    = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'teacher'")->fetch_assoc()['count'] ?? 0;
$total_assignments = $conn->query("SELECT COUNT(*) as count FROM assignments")->fetch_assoc()['count'] ?? 0;

// حضور اليوم
$today = date('Y-m-d');
$today_attendance = $conn->query("SELECT COUNT(*) as count FROM attendance WHERE attendance_date = '$today' AND status = 'present'")->fetch_assoc()['count'] ?? 0;
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title><?= $lang['dashboard'] ?> - <?= $lang['system_name'] ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Cairo', sans-serif; background-color: #f8f9fa; }
        .stat-card { border: none; border-radius: 12px; transition: transform 0.2s; }
        .stat-card:hover { transform: translateY(-5px); }
        .icon-shape { width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }
    </style>
</head>
<body>

<!-- القائمة العلوية -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">🎓 <?= $lang['system_name'] ?></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link active fw-bold" href="dashboard.php">لوحة التحكم</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php">الطلاب</a></li>
                <li class="nav-item"><a class="nav-link" href="attendance.php">كشف الحضور</a></li>
                <li class="nav-item"><a class="nav-link" href="grades.php">الدرجات</a></li>
                <li class="nav-item"><a class="nav-link" href="schedule.php">جدول الحصص</a></li>
                <li class="nav-item"><a class="nav-link" href="assignments.php">الواجبات</a></li>
                <li class="nav-item"><a class="nav-link" href="student_finance.php">مصاريف الطلاب </a></li>
                <li class="nav-item"><a class="nav-link" href="teacher_finance.php">رواتب المعلمين </a></li>
                <li class="nav-item"><a class="nav-link" href="financial_report.php">التقرير المالي العام</a></li>
                <li class="nav-item"><a class="nav-link" href="add_data.php">تسجيل بيانات العاملين </a></li>
              
              
              
              
                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <li class="nav-item"><a class="nav-link" href="add_teacher.php">المعلمون</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin.php">المشرفون</a></li>
                <?php endif; ?>
            </ul>
            <div class="d-flex align-items-center text-white me-3">
                <i class="fa-solid fa-circle-user fs-5 me-2"></i>
                <span class="fw-bold me-3"><?= htmlspecialchars($_SESSION['username']) ?> (<?= $_SESSION['role'] ?>)</span>
                <a href="logout.php" class="btn btn-outline-light btn-sm"><i class="fa-solid fa-right-from-bracket"></i> خروج</a>
            </div>
        </div>
    </div>
</nav>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-dark mb-0"><i class="fa-solid fa-gauge-high text-primary me-2"></i> ملخص لوحة التحكم</h4>
        <span class="text-muted"><i class="fa-regular fa-calendar me-1"></i> <?= date('Y/m/d') ?></span>
    </div>

    <!-- كروت الإحصائيات -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card stat-card shadow-sm bg-white p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 fs-7">إجمالي الطلاب</p>
                        <h3 class="fw-bold text-primary mb-0"><?= $total_students ?></h3>
                    </div>
                    <div class="icon-shape bg-primary text-white"><i class="fa-solid fa-user-graduate"></i></div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card stat-card shadow-sm bg-white p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 fs-7">حضور اليوم</p>
                        <h3 class="fw-bold text-success mb-0"><?= $today_attendance ?></h3>
                    </div>
                    <div class="icon-shape bg-success text-white"><i class="fa-solid fa-clipboard-user"></i></div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card stat-card shadow-sm bg-white p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 fs-7">عدد المعلمين</p>
                        <h3 class="fw-bold text-info mb-0"><?= $total_teachers ?></h3>
                    </div>
                    <div class="icon-shape bg-info text-white"><i class="fa-solid fa-chalkboard-user"></i></div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card stat-card shadow-sm bg-white p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 fs-7">الواجبات والملفات</p>
                        <h3 class="fw-bold text-warning mb-0"><?= $total_assignments ?></h3>
                    </div>
                    <div class="icon-shape bg-warning text-white"><i class="fa-solid fa-folder-open"></i></div>
                </div>
            </div>
        </div>
    </div>

    <!-- روابط الوصول السريع -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white fw-bold"><i class="fa-solid fa-bolt text-primary me-2"></i> الوصول السريع للأقسام</div>
        <div class="card-body">
            <div class="row g-3 text-center">
                <div class="col-md-2 col-6">
                    <a href="index.php" class="btn btn-outline-primary w-100 py-3 fw-bold"><i class="fa-solid fa-users d-block fs-3 mb-2"></i> الطلاب</a>
                </div>
                <div class="col-md-2 col-6">
                    <a href="attendance.php" class="btn btn-outline-success w-100 py-3 fw-bold"><i class="fa-solid fa-calendar-check d-block fs-3 mb-2"></i> الحضور</a>
                </div>
                <div class="col-md-2 col-6">
                    <a href="grades.php" class="btn btn-outline-danger w-100 py-3 fw-bold"><i class="fa-solid fa-award d-block fs-3 mb-2"></i> الدرجات</a>
                </div>
                <div class="col-md-2 col-6">
                    <a href="schedule.php" class="btn btn-outline-warning w-100 py-3 fw-bold"><i class="fa-solid fa-calendar-days d-block fs-3 mb-2"></i> جدول الحصص</a>
                </div>
                <div class="col-md-2 col-6">
                    <a href="assignments.php" class="btn btn-outline-info w-100 py-3 fw-bold"><i class="fa-solid fa-file-arrow-up d-block fs-3 mb-2"></i> الواجبات</a>
                </div>
                <div class="col-md-2 col-6">
                    <a  href="student_finance.php" class="btn btn-outline-info w-100 py-3 fw-bold"><i class="fa-solid fa-file-arrow-up d-block fs-3 mb-2"></i>مصاريف الطلاب </a>   
            </div>
               
                <div class="col-md-2 col-6">
                    <a  href="financial_report.php" class="btn btn-outline-info w-100 py-3 fw-bold"><i class="fa-solid fa-file-arrow-up d-block fs-3 mb-2"></i> التقرير المالي العام</a>   
            </div>
             
                <div class="col-md-2 col-6">
                    <a  href="add_data.php" class="btn btn-outline-info w-100 py-3 fw-bold"><i class="fa-solid fa-file-arrow-up d-block fs-3 mb-2"></i> اضافه بيانات العاملين والطلاب   </a>   
            </div>
                <?php if ($_SESSION['role'] === 'admin'): ?>
                <div class="col-md-2 col-6">
                    <a href="add_teacher.php" class="btn btn-outline-dark w-100 py-3 fw-bold"><i class="fa-solid fa-user-tie d-block fs-3 mb-2"></i> المعلمون</a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>