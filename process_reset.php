<?php
// إيقاف عرض جميع الأخطاء والتحذيرات
error_reporting(0);
ini_set('display_errors', 0);

// مسار ملف JSON
$json_file = 'users.json';

// التحقق من أن الطلب هو POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // جلب البيانات من الفورم
    $email = trim(strtolower($_POST['email'] ?? ''));
    $code = trim($_POST['code'] ?? '');
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // التحقق من البيانات الأساسية
    if (empty($email) || empty($code) || empty($new_password) || empty($confirm_password)) {
        header("Location: reset_password.php?email=" . urlencode($email) . "&error=empty_fields");
        exit;
    }

    // التحقق من تطابق كلمات المرور
    if ($new_password !== $confirm_password) {
        header("Location: reset_password.php?email=" . urlencode($email) . "&error=password_mismatch");
        exit;
    }
    
    // قراءة المستخدمين الحاليين
    $users = [];
    if (file_exists($json_file) && filesize($json_file) > 0) {
        $json_data = file_get_contents($json_file);
        $users = json_decode($json_data, true);
        if ($users === null) {
            $users = [];
        }
    }

    $user_updated = false;
    $updated_users = [];
    $current_time = time();

    // البحث عن المستخدم وتحديث بياناته
    foreach ($users as $user) {
        if (isset($user['email']) && $user['email'] === $email) {
            
            // التحقق من صحة الكود وعدم انتهاء صلاحيته
            if (
                isset($user['reset_code']) && 
                $user['reset_code'] === $code && 
                isset($user['code_expiry']) && 
                $user['code_expiry'] > $current_time
            ) {
                // الكود صحيح وصالح! يتم تحديث كلمة المرور وإلغاء الكود
                $user['password'] = password_hash($new_password, PASSWORD_DEFAULT);
                $user['reset_code'] = null; // تعطيل الكود المستخدم
                $user['code_expiry'] = null; // تعطيل وقت انتهاء الصلاحية
                $user_updated = true;
                
            } else {
                // الكود غير صحيح أو منتهي الصلاحية
                header("Location: reset_password.php?email=" . urlencode($email) . "&error=invalid_code");
                exit;
            }
        }
        $updated_users[] = $user;
    }

    // حفظ القائمة المحدثة في ملف JSON
    if ($user_updated) {
        if (file_put_contents($json_file, json_encode($updated_users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) !== false) {
            // نجاح العملية
            header("Location: reset_password.php?status=success");
            exit;
        } else {
            // خطأ في الحفظ
            header("Location: reset_password.php?email=" . urlencode($email) . "&error=server_error");
            exit;
        }
    } else {
        // لم يتم العثور على المستخدم
        header("Location: forgot_password.php?error=not_found");
        exit;
    }
}
?><?php
// save_offer.php