<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء حساب جديد</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200..1000&display=swap" rel="stylesheet">
    
    <style>
        /* تنسيقات خاصة بصفحة التسجيل */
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

        .login-link {
            text-align: center;
            margin-top: 20px;
            font-size: 1rem;
        }
        .login-link a {
            color: var(--main-color);
            font-weight: 600;
        }
    </style>

</head>
<body>
    <header>
        <a href="index.html" class="logo"><img src="img/logo/2.png" alt="Logo"></a>
        </header>

    <main class="main-content">
        <div class="auth-container">
            <h1>إنشاء حساب جديد</h1>
            
            <form action="process_registration.php" method="POST">
                
                <div class="form-group">
                    <label for="username">الاسم:</label>
                    <input type="text" id="username" name="username" required>
                </div>
                
                <div class="form-group">
                    <label for="email">البريد الإلكتروني:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="password">كلمة المرور:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">تأكيد كلمة المرور:</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
                
                <button type="submit" class="submit-btn">تسجيل</button>
            </form>
            
            <div class="login-link">
                لديك حساب بالفعل؟ <a href="login.php">تسجيل الدخول</a>
            </div>
            
        </div>
    </main>
    
    </body>
</html>