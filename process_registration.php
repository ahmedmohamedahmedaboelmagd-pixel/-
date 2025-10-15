<?php
// إيقاف عرض جميع الأخطاء والتحذيرات
error_reporting(0);
ini_set('display_errors', 0);

// مسار ملف JSON
$json_file = 'users.json';

// التحقق من أن الطلب هو POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // جلب البيانات من الفورم
    $username = trim($_POST['username'] ?? '');
    $email = trim(strtolower($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // التحقق من البيانات المطلوبة
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        http_response_code(400);
        die('خطأ: يرجى ملء جميع الحقول المطلوبة.');
    }

    // التحقق من تطابق كلمات المرور
    if ($password !== $confirm_password) {
        http_response_code(400);
        die('خطأ: كلمة المرور وتأكيدها غير متطابقين.');
    }
    
    // تشفير كلمة المرور (مهم جداً للأمان)
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // قراءة المستخدمين الحاليين من ملف JSON
    $users = [];
    if (file_exists($json_file) && filesize($json_file) > 0) {
        $json_data = file_get_contents($json_file);
        $users = json_decode($json_data, true);
        if ($users === null) {
            $users = [];
        }
    }

    // التحقق من أن البريد الإلكتروني غير مستخدم مسبقاً
    foreach ($users as $user) {
        if (isset($user['email']) && $user['email'] === $email) {
            http_response_code(409); // Conflict
            die('خطأ: هذا البريد الإلكتروني مستخدم بالفعل.');
        }
    }

    // تجهيز بيانات المستخدم الجديد
    $new_user = [
        'id' => uniqid(),
        'username' => $username,
        'email' => $email,
        'password' => $hashed_password,
        'date_registered' => date('Y-m-d H:i:s'),
        'reset_code' => null, // حقل جديد لتخزين كود استعادة كلمة المرور
        'code_expiry' => null  // حقل جديد لتخزين وقت انتهاء صلاحية الكود
    ];

    // إضافة المستخدم الجديد إلى القائمة
    $users[] = $new_user;

    // حفظ القائمة المحدثة في ملف JSON
    if (file_put_contents($json_file, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) !== false) {
        // إذا نجح الحفظ، يتم توجيه المستخدم لصفحة تسجيل الدخول
        header("Location: login.php?status=success");
        exit;
    } else {
        http_response_code(500);
        die('خطأ في الخادم: تعذر حفظ بيانات المستخدم.');
    }
}
?>