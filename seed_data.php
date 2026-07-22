<?php
require_once 'auth_check.php';
require_once 'db.php';

$conn->set_charset("utf8mb4");
$msg = [];

try {
    // 1. إنشاء جدول المعلمين لو لم يكن موجوداً
    $create_teachers = "CREATE TABLE IF NOT EXISTS teachers (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(150) NOT NULL,
        subject VARCHAR(100) NULL,
        salary DECIMAL(10,2) DEFAULT 0.00,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    $conn->query($create_teachers);

    // 2. إنشاء جدول الطلاب لو لم يكن موجوداً
    $create_students = "CREATE TABLE IF NOT EXISTS students (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_name VARCHAR(150) NOT NULL,
        grade_level VARCHAR(50) NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    $conn->query($create_students);

    // 3. إنشاء جدول رسوم الطلاب
    $conn->query("CREATE TABLE IF NOT EXISTS student_fees (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_id INT NOT NULL,
        fee_type VARCHAR(100) NOT NULL,
        amount DECIMAL(10,2) NOT NULL,
        payment_date DATE NOT NULL,
        notes TEXT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    // 4. إنشاء جدول رواتب المعلمين
    $conn->query("CREATE TABLE IF NOT EXISTS teacher_salaries (
        id INT AUTO_INCREMENT PRIMARY KEY,
        teacher_id INT NOT NULL,
        amount DECIMAL(10,2) NOT NULL,
        payment_date DATE NOT NULL,
        notes TEXT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    // 5. إنشاء جدول المصروفات والصيانة
    $conn->query("CREATE TABLE IF NOT EXISTS expenses (
        id INT AUTO_INCREMENT PRIMARY KEY,
        category VARCHAR(100) NOT NULL,
        amount DECIMAL(10,2) NOT NULL,
        expense_date DATE NOT NULL,
        notes TEXT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    $msg[] = "⚡ تم فحص وإنشاء كافة الجداول والهياكل بنجاح!";

    // --- تعبئة بيانات المعلمين ---
    $conn->query("INSERT IGNORE INTO teachers (id, name, subject, salary) VALUES 
        (1, 'أحمد محمود العلي', 'الرياضيات', 1200.00),
        (2, 'فاطمة الزهراء السيد', 'اللغة العربية', 1100.00),
        (3, 'محمد عبدالرحمن مصطفى', 'العلوم والفيزياء', 1350.00),
        (4, 'سارة خالد النجار', 'اللغة الإنجليزية', 1150.00)");
    $msg[] = "✅ تم إضافة بيانات المعلمين.";

    // --- تعبئة بيانات الطلاب مع مطابقة حقل الاسم تلقائياً ---
    $col_check = $conn->query("SHOW COLUMNS FROM students LIKE 'student_name'");
    $name_column = ($col_check && $col_check->num_rows > 0) ? 'student_name' : 'name';

    $students_sql = "INSERT IGNORE INTO students (id, {$name_column}, grade_level) VALUES 
        (1, 'عمر خالد حسن', 'الصف الأول الثانوي'),
        (2, 'مريم إبراهيم فاروق', 'الصف الثاني الثانوي'),
        (3, 'يوسف أحمد رضوان', 'الصف الثالث الثانوي'),
        (4, 'نور الدين علي سالم', 'الصف الأول الثانوي'),
        (5, 'شهد أسامة كامل', 'الصف الثاني الثانوي')";
    
    $conn->query($students_sql);
    $msg[] = "✅ تم إضافة بيانات الطلاب بنجاح (باستخدام عمود {$name_column}).";

    // --- تعبئة تحصيلات الرسوم ---
    $conn->query("INSERT INTO student_fees (student_id, fee_type, amount, payment_date, notes) VALUES 
        (1, 'قسط دراسي', 500.00, CURDATE(), 'تسديد القسط الأول'),
        (2, 'قسط دراسي', 650.00, CURDATE(), 'تسديد القسط كامل'),
        (3, 'رسوم كتب', 150.00, DATE_SUB(CURDATE(), INTERVAL 2 DAY), 'استلام الكتب المدرسية'),
        (4, 'رسوم مواصلات', 200.00, DATE_SUB(CURDATE(), INTERVAL 5 DAY), 'اشتراك الباص'),
        (5, 'قسط دراسي', 500.00, DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'سداد القسط الأخير')");
    $msg[] = "✅ تم تسجيل تحصيلات الطلاب (الإيرادات).";

    // --- تعبئة صرف الرواتب ---
    $conn->query("INSERT INTO teacher_salaries (teacher_id, amount, payment_date, notes) VALUES 
        (1, 1200.00, CURDATE(), 'راتب الشهر الحالي كامل'),
        (2, 1100.00, CURDATE(), 'راتب الشهر الحالي كامل'),
        (3, 1350.00, DATE_SUB(CURDATE(), INTERVAL 15 DAY), 'راتب الشهر الماضي')");
    $msg[] = "✅ تم تسجيل رواتب المعلمين (المصروفات).";

    // --- تعبئة الصيانة والمصروفات ---
    $conn->query("INSERT INTO expenses (category, amount, expense_date, notes) VALUES 
        ('صيانة تكيفات الفصل', 180.00, CURDATE(), 'إصلاح وصيانة التكييفات'),
        ('فاتورة كهرباء ومياه', 320.00, DATE_SUB(CURDATE(), INTERVAL 3 DAY), 'سداد فواتير الشهر'),
        ('صيانة أجهزة المعمل', 250.00, DATE_SUB(CURDATE(), INTERVAL 10 DAY), 'تغيير قطع غيار حواسيب')");
    $msg[] = "✅ تم تسجيل المصروفات العامة والصيانة.";

} catch (Exception $e) {
    $msg[] = "❌ خطأ: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تعبئة البيانات - <?= $lang['system_name'] ?? 'النظام المدرسي' ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style> body { font-family: 'Cairo', sans-serif; background-color: #f8f9fa; } </style>
</head>
<body class="py-5">

<div class="container text-center">
    <div class="card shadow-sm p-4 mx-auto" style="max-width: 650px;">
        <div class="mb-3 text-success display-4">
            <i class="fa-solid fa-circle-check"></i>
        </div>
        <h3 class="fw-bold mb-3">تم تجهيز البيانات بنجاح!</h3>

        <div class="text-start bg-light p-3 rounded mb-4 border">
            <?php foreach ($msg as $m): ?>
                <div class="py-1 fw-semibold text-secondary"><?= $m ?></div>
            <?php endforeach; ?>
        </div>

        <div class="d-grid gap-2">
            <a href="financial_report.php" class="btn btn-primary fw-bold">الانتقال للتقرير المالي الشامل 📊</a>
            <a href="dashboard.php" class="btn btn-outline-secondary">العودة للوحة التحكم 🏠</a>
        </div>
    </div>
</div>

</body>
</html>