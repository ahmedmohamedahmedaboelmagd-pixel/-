<?php
// إيقاف عرض جميع الأخطاء والتحذيرات
error_reporting(0);
ini_set('display_errors', 0);

// مسار ملف JSON
$json_file = 'users.json';

// دالة لتوليد كود عشوائي مكون من 6 أرقام
function generateRandomCode($length = 6) {
    return str_pad(mt_rand(0, pow(10, $length) - 1), $length, '0', STR_PAD_LEFT);
}

// التحقق من أن الطلب هو POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $email = trim(strtolower($_POST['email'] ?? ''));

    if (empty($email)) {
        header("Location: forgot_password.php?error=empty_email");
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

    $user_found = false;
    $updated_users = [];

    // 2. البحث عن المستخدم وتوليد الكود
    foreach ($users as $user) {
        if (isset($user['email']) && $user['email'] === $email) {
            $user_found = true;
            
            // 3. توليد الكود العشوائي
            $reset_code = generateRandomCode(6);
            
            // 4. تحديد وقت انتهاء الصلاحية (15 دقيقة من الآن)
            $code_expiry = time() + (15 * 60); 

            // تحديث بيانات المستخدم في المصفوفة
            $user['reset_code'] = $reset_code;
            $user['code_expiry'] = $code_expiry;

            // ***** خطوة إرسال الكود عبر البريد الإلكتروني (ملاحظة: هذا يتطلب إعداد خادم بريد فعلي) *****
            // في مشروعك الفعلي ستقوم هنا باستخدام دالة mail() في PHP أو مكتبة مثل PHPMailer
            // $subject = "كود استعادة كلمة المرور";
            // $message = "كود التحقق الخاص بك هو: " . $reset_code . ". صالح لمدة 15 دقيقة.";
            // mail($email, $subject, $message, "From: support@yourstore.com"); 
            // *****************************************************************************************
            
            // **لتسهيل الاختبار في بيئة JSON:** سنعرض الكود في رسالة النجاح في صفحة إعادة التعيين.
            // لتبسيط العملية مؤقتاً، سنضيف الكود في الرابط ليظهر في صفحة إعادة التعيين:
            $code_param = "&code_for_test=" . $reset_code;

            echo "الكود المرسل للمستخدم (للاختبار): " . $reset_code; // سيتم حذف هذا السطر في مرحلة الإنتاج
            
        }
        $updated_users[] = $user; // إضافة المستخدم (المحدث أو غير المحدث) إلى المصفوفة الجديدة
    }

    // 5. حفظ القائمة المحدثة في ملف JSON
    if ($user_found) {
        if (file_put_contents($json_file, json_encode($updated_users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) === false) {
            die('خطأ في الخادم: تعذر تحديث بيانات المستخدم.');
        }

        // 6. التوجيه إلى صفحة إدخال الكود وكلمة المرور الجديدة
        // نضيف البريد الإلكتروني كبارامتر لربطه بالكود في الصفحة التالية
        header("Location: reset_password.php?email=" . urlencode($email) . (isset($code_param) ? $code_param : ""));
        exit;
    } else {
        // إذا لم يتم العثور على البريد الإلكتروني
        header("Location: forgot_password.php?error=not_found");
        exit;
    }
} else {
    // توجيه المستخدم إذا حاول الوصول مباشرة
    header("Location: forgot_password.php");
    exit;
}
?>