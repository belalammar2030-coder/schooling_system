<?php
require_once 'auth_check.php';
require_once 'db.php';
require_once 'lang_ar.php';

$message = '';
$message_type = '';

// معالجة البيانات عند الضغط على زر الحفظ
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // 1. إضافة طالب جديد
    if ($action === 'add_student') {
        $student_name = trim($_POST['student_name']);
        $grade_level = trim($_POST['grade_level']);

        if (!empty($student_name)) {
            // التحقق من اسم العمود في جدول الطلاب (student_name أو name)
            $col_check = $conn->query("SHOW COLUMNS FROM students LIKE 'student_name'");
            $col_name = ($col_check && $col_check->num_rows > 0) ? 'student_name' : 'name';

            $stmt = $conn->prepare("INSERT INTO students ({$col_name}, grade_level) VALUES (?, ?)");
            $stmt->bind_param("ss", $student_name, $grade_level);
            if ($stmt->execute()) {
                $message = "تمت إضافة الطالب ($student_name) بنجاح!";
                $message_type = "success";
            } else {
                $message = "حدث خطأ أثناء الإضافة: " . $conn->error;
                $message_type = "danger";
            }
        }
    }

    // 2. إضافة معلم جديد
    elseif ($action === 'add_teacher') {
        $teacher_name = trim($_POST['teacher_name']);
        $subject = trim($_POST['subject']);
        $salary = (float)$_POST['salary'];

        if (!empty($teacher_name)) {
            $stmt = $conn->prepare("INSERT INTO teachers (name, subject, salary) VALUES (?, ?, ?)");
            $stmt->bind_param("ssd", $teacher_name, $subject, $salary);
            if ($stmt->execute()) {
                $message = "تمت إضافة المعلم ($teacher_name) بنجاح!";
                $message_type = "success";
            } else {
                $message = "حدث خطأ أثناء الإضافة: " . $conn->error;
                $message_type = "danger";
            }
        }
    }

    // 3. إضافة مصروفات / صيانة
    elseif ($action === 'add_expense') {
        $category = trim($_POST['category']);
        $amount = (float)$_POST['amount'];
        $expense_date = $_POST['expense_date'];
        $notes = trim($_POST['notes']);

        if (!empty($category) && $amount > 0) {
            $stmt = $conn->prepare("INSERT INTO expenses (category, amount, expense_date, notes) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("sdss", $category, $amount, $expense_date, $notes);
            if ($stmt->execute()) {
                $message = "تم تسجيل المصروفات بقيمة ($amount) بنجاح!";
                $message_type = "success";
            } else {
                $message = "حدث خطأ أثناء الإضافة: " . $conn->error;
                $message_type = "danger";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدخال بيانات جديدة - <?= $lang['system_name'] ?? 'النظام المدرسي' ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Cairo', sans-serif; background-color: #f4f6f9; }
        .card { border-radius: 12px; border: none; }
    </style>
</head>
<body class="py-4">

<div class="container mb-5">
    
    <!-- شريط التنقل والترويسة -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold m-0"><i class="fa-solid fa-plus-circle text-primary me-2"></i> إدخال بيانات جديدة للنظام</h3>
        <div>
            <a href="dashboard.php" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-house me-1"></i> لوحة التحكم</a>
            <a href="financial_report.php" class="btn btn-outline-primary btn-sm me-1"><i class="fa-solid fa-chart-line me-1"></i> التقرير المالي</a>
        </div>
    </div>

    <!-- رسائل التنبيه -->
    <?php if (!empty($message)): ?>
        <div class="alert alert-<?= $message_type ?> alert-dismissible fade show fw-bold" role="alert">
            <?= $message ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        
        <!-- 1. نموذج إضافة طالب -->
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-primary text-white fw-bold">
                    <i class="fa-solid fa-user-graduate me-1"></i> إضافة طالب جديد
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <input type="hidden" name="action" value="add_student">
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">اسم الطالب الكامل</label>
                            <input type="text" name="student_name" class="form-control" placeholder="مثال: أحمد محمد علي" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">الصف الدراسي</label>
                            <select name="grade_level" class="form-select" required>
                                <option value="">اختر الصف...</option>
                                <option value="الصف الأول الابتدائي">الصف الأول الابتدائي</option>
                                <option value="الصف الثاني الابتدائي">الصف الثاني الابتدائي</option>
                                <option value="الصف الأول الإعدادي">الصف الأول الإعدادي</option>
                                <option value="الصف الأول الثانوي">الصف الأول الثانوي</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 fw-bold">
                            <i class="fa-solid fa-save me-1"></i> حفظ بيانات الطالب
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- 2. نموذج إضافة معلم -->
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-success text-white fw-bold">
                    <i class="fa-solid fa-chalkboard-user me-1"></i> إضافة معلم جديد
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <input type="hidden" name="action" value="add_teacher">
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">اسم المعلم</label>
                            <input type="text" name="teacher_name" class="form-control" placeholder="مثال: أ/ محمود حسن" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">المادة / التخصص</label>
                            <input type="text" name="subject" class="form-control" placeholder="مثال: الرياضيات" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">الراتب الأساسي ($)</label>
                            <input type="number" step="0.01" name="salary" class="form-control" placeholder="1000.00" required>
                        </div>

                        <button type="submit" class="btn btn-success w-100 fw-bold">
                            <i class="fa-solid fa-save me-1"></i> حفظ بيانات المعلم
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- 3. نموذج إضافة مصروفات وصيانة -->
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-danger text-white fw-bold">
                    <i class="fa-solid fa-wrench me-1"></i> تسجيل مصروفات / صيانة
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <input type="hidden" name="action" value="add_expense">
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">بند المصروفات / الصيانة</label>
                            <input type="text" name="category" class="form-control" placeholder="مثال: صيانة أجهزة المعمل" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">المبلغ المدفوع ($)</label>
                            <input type="number" step="0.01" name="amount" class="form-control" placeholder="250.00" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">تاريخ الصرف</label>
                            <input type="date" name="expense_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">ملاحظات</label>
                            <textarea name="notes" class="form-control" rows="2" placeholder="تفاصيل إضافية..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-danger w-100 fw-bold">
                            <i class="fa-solid fa-save me-1"></i> حفظ المصروفات
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>