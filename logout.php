<?php
// 1. بدء الجلسة للوصول إلى البيانات الحالية
session_start();

// 2. إزالة جميع متغيرة الجلسة
$_SESSION = array();

// 3. حذف كوكيز الجلسة من متصفح المستخدم إذا كانت موجودة
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(), 
        '', 
        time() - 42000,
        $params["path"], 
        $params["domain"],
        $params["secure"], 
        $params["httponly"]
    );
}

// 4. تدمير الجلسة بالكامل
session_destroy();

// 5. التوجيه المباشر إلى صفحة تسجيل الدخول
header("Location: login.php");
exit();
?>