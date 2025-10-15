<?php
// إيقاف عرض جميع الأخطاء والتحذيرات
error_reporting(0);
ini_set('display_errors', 0);

// بدء الجلسة (مهم جداً لتسجيل الدخول)
session_start();

// مسار ملف JSON
$json_file = 'users.json';

// التحقق من أن الطلب هو POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $email = trim(strtolower($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        header("Location: login.php?error=empty_fields");
        exit;
    }

    // 1. قراءة المستخدمين الحاليين
    $users = [];
    if (file_exists($json_file) && filesize($json_file) > 0) {
        $json_data = file_get_contents($json_file);
        $users = json_decode($json_data, true);
        if ($users === null) {
            $users = [];
        }
    }

    $logged_in = false;
    
    // 2. البحث عن المستخدم والتحقق من كلمة المرور
    foreach ($users as $user) {
        if (isset($user['email']) && $user['email'] === $email) {
            // التحقق من كلمة المرور المشفرة
            if (password_verify($password, $user['password'])) {
                
                // 3. نجاح تسجيل الدخول - بدء الجلسة
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['username'] = $user['username'];
                $logged_in = true;
                break;
            }
        }
    }

    // 4. التوجيه بناءً على النتيجة
    if ($logged_in) {
        // توجيه المستخدم إلى الصفحة الرئيسية أو صفحة ملفه الشخصي
        header("Location: index.html"); 
        exit;
    } else {
        // فشل تسجيل الدخول
        header("Location: login.php?error=invalid_credentials");
        exit;
    }
} else {
    // توجيه المستخدم إذا حاول الوصول مباشرة
    header("Location: login.php");
    exit;
}
?><?php
// save_offer.php