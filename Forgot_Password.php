<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نسيت كلمة المرور</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200..1000&display=swap" rel="stylesheet">
    
    <style>
        /* استخدام نفس تنسيقات auth-container من register.php */
        .auth-container p {
            text-align: center;
            margin-bottom: 25px;
            color: var(--other-color);
        }
        .form-group input[type="email"] {
            /* تعديل العرض ليتناسب مع form-group */
            width: 100%;
        }
    </style>

</head>
<body>
    <header>
        <a href="index.html" class="logo"><img src="img/logo/2.png" alt="Logo"></a>
        </header>

    <main class="main-content">
        <div class="auth-container">
            <h1>استعادة كلمة المرور</h1>
            <p>أدخل بريدك الإلكتروني وسنرسل لك كود تحقق لإعادة تعيين كلمة المرور.</p>
            
            <form action="process_forgot.php" method="POST">
                
                <div class="form-group">
                    <label for="email">البريد الإلكتروني:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <button type="submit" class="submit-btn">طلب كود التحقق</button>
            </form>
            
            <div class="login-link">
                تذكرت كلمة المرور؟ <a href="login.php">تسجيل الدخول</a>
            </div>
            
        </div>
    </main>
    
    </body>
</html>