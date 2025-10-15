<?php
// إيقاف عرض جميع الأخطاء والتحذيرات
error_reporting(0);
ini_set('display_errors', 0);

// جلب البريد الإلكتروني من الرابط (ضروري لربط العملية بالمستخدم)
$email = isset($_GET['email']) ? htmlspecialchars($_GET['email']) : '';
$test_code = isset($_GET['code_for_test']) ? htmlspecialchars($_GET['code_for_test']) : '';
$message = '';

if (isset($_GET['status']) && $_GET['status'] === 'success') {
    $message = '<div class="alert success">تم تغيير كلمة المرور بنجاح! يمكنك الآن <a href="login.php">تسجيل الدخول</a>.</div>';
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إعادة تعيين كلمة المرور</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200..1000&display=swap" rel="stylesheet">
    
    <style>
        /* استخدام نفس تنسيقات auth-container */
        .auth-container {
            max-width: 500px;
            margin: 150px auto 50px;
            padding: 40px;
            background: var(--bg-color);
            border-radius: 15px;
            box-shadow: var(--shadow-light);
            direction: rtl;
            text-align: right;
        }
        .auth-container h1 {
            text-align: center;
            color: var(--text-color);
            margin-bottom: 30px;
            font-size: var(--h2-font);
            border-bottom: 2px solid var(--main-color);
            padding-bottom: 10px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--other-color);
        }
        .form-group input[type="text"],
        .form-group input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }
        .form-group input:focus {
            border-color: var(--main-color);
            outline: none;
        }
        .submit-btn {
            display: block;
            width: 100%;
            padding: 15px;
            margin-top: 30px;
            background-color: var(--main-color);
            color: var(--bg-color);
            border: none;
            border-radius: 8px;
            font-size: 1.2rem;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }
        .submit-btn:hover {
            background-color: #d93030;
            transform: translateY(-2px);
        }
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            text-align: center;
        }
        .alert.error {
            background-color: #fce4e4;
            color: #d32f2f;
            border: 1px solid #d32f2f;
        }
        .alert.success {
            background-color: #e8f5e9;
            color: #388e3c;
            border: 1px solid #388e3c;
        }
        .alert a {
            color: #007bff;
            font-weight: 600;
        }
        .test-code-note {
            text-align: center;
            margin-top: -15px;
            margin-bottom: 20px;
            color: #007bff;
            font-weight: 600;
            background: #e3f2fd;
            padding: 10px;
            border-radius: 5px;
        }
    </style>

</head>
<body>
    <header>
        <a href="index.html" class="logo"><img src="img/logo/2.png" alt="Logo"></a>
        </header>

    <main class="main-content">
        <div class="auth-container">
            <h1>إعادة تعيين كلمة المرور</h1>
            
            <?php 
                echo $message;
                // عرض رسالة الخطأ أو التنبيه هنا
                if (!empty($_GET['error'])) {
                    $error_msg = '';
                    switch ($_GET['error']) {
                        case 'invalid_code':
                            $error_msg = 'خطأ: كود التحقق غير صحيح أو انتهت صلاحيته.';
                            break;
                        case 'password_mismatch':
                            $error_msg = 'خطأ: كلمة المرور وتأكيدها غير متطابقين.';
                            break;
                        default:
                            $error_msg = 'حدث خطأ ما. يرجى المحاولة مرة أخرى.';
                            break;
                    }
                    echo '<div class="alert error">' . $error_msg . '</div>';
                }

                // رسالة لتسهيل الاختبار (يجب إزالتها في مرحلة الإنتاج)
                if (!empty($test_code)) {
                    echo '<p class="test-code-note">ملاحظة اختبار: كود التحقق هو: <strong>' . $test_code . '</strong></p>';
                }

                if (empty($email)) {
                    echo '<div class="alert error">خطأ: لا يمكن إتمام العملية. يرجى البدء من <a href="forgot_password.php">صفحة استعادة كلمة المرور</a>.</div>';
                } else {
            ?>
                
                <form action="process_reset.php" method="POST">
                    
                    <input type="hidden" name="email" value="<?php echo $email; ?>">

                    <div class="form-group">
                        <label for="code">كود التحقق المرسل إلى <?php echo $email; ?>:</label>
                        <input type="text" id="code" name="code" required maxlength="6" pattern="\d{6}">
                    </div>
                    
                    <div class="form-group">
                        <label for="new_password">كلمة المرور الجديدة:</label>
                        <input type="password" id="new_password" name="new_password" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password">تأكيد كلمة المرور الجديدة:</label>
                        <input type="password" id="confirm_password" name="confirm_password" required>
                    </div>
                    
                    <button type="submit" class="submit-btn">إعادة تعيين كلمة المرور</button>
                </form>

            <?php } ?>
            
            
        </div>
    </main>
    
    </body>
</html>