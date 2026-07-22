<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// التأكد من أن المستخدم مسجل الدخول
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// دالة للتحقق من الأدوار والمدخلات المصرح لها
function checkRole($allowed_roles = []) {
    if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], $allowed_roles)) {
        header('Location: dashboard.php?error=unauthorized');
        exit();
    }
}
?>