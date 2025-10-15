<?php
// إيقاف عرض جميع الأخطاء والتحذيرات
error_reporting(0);
ini_set('display_errors', 0);
$message = '';

if (isset($_GET['status']) && $_GET['status'] === 'success') {
    $message = '<div class="alert success">تم إنشاء حسابك بنجاح! يرجى تسجيل الدخول.</div>';
}
if (isset($_GET['error']) && $_GET['error'] === 'invalid_credentials') {
    $message = '<div class="alert error">خطأ: البريد الإلكتروني أو كلمة المرور غير صحيحين.</div>';
}
if (isset($_GET['error']) && $_GET['error'] === 'not_logged_in') {
    $message = '<div class="alert error">يجب تسجيل الدخول أولاً للوصول إلى هذه الصفحة.</div>';
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200..1000&display=swap" rel="stylesheet">
    
    <style>
        /* استخدام نفس التنسيقات العامة لـ auth-container من register.php */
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
        .form-group input[type="email"],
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
        .extra-links {
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
            font-size: 0.95rem;
        }
        .extra-links a {
            color: var(--main-color);
            font-weight: 600;
        }
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            text-align: center;
            font-weight: 500;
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
        
    </style>

</head>
<body>
    <header>
        <a href="index.html" class="logo"><img src="img/logo/2.png" alt="Logo"></a>
        </header>

    <main class="main-content">
        <div class="auth-container">
            <h1>تسجيل الدخول</h1>
            
            <?php echo $message; ?>
            
            <form action="process_login.php" method="POST">
                
                <div class="form-group">
                    <label for="email">البريد الإلكتروني:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="password">كلمة المرور:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <div class="extra-links">
                    <a href="forgot_password.php">نسيت كلمة المرور؟</a>
                    <a href="register.php">إنشاء حساب جديد</a>
                </div>
                
                <button type="submit" class="submit-btn">تسجيل الدخول</button>
            </form>
            
        </div>
    </main>
    
    </body>
</html>