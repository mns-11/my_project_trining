<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - Inspire Team</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #197e3a;
            --secondary-color: #0b461f;
            --dark-color: #1c4028;
            --light-color: #f9fafb;
            --text-color: #374151;
        }
        
        body {
            background-color: white;
            font-family: 'Cairo', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            color: var(--text-color);
        }
        
        nav.bg-white {
            background-color: white;
            width: 100%;
            padding-right: 5%;
            padding-left: 5%;
        }
        
        .flex {
            display: flex;
        }
        
        .gap-20px {
            gap: 20px;
        }
        
        .justify-between {
            justify-content: space-between;
        }
        
        .items-center {
            align-items: center;
        }
        
        .w-275px {
            width: 275px;
        }
        
        .h-header {
            height: auto;
        }
        
        ul.flex {
            display: flex;
            flex-direction: row;
            gap: 100px;
            font-size: 36px;
        }
        
        ul.flex a {
            text-decoration: none;
        }
        
        ul.flex li {
            list-style: none;
            color: black;
        }
        
        /* أنماط صفحة تسجيل الدخول */
        .login-page {
            display: flex;
            flex-direction: column;
            min-height: calc(100vh - 150px);
            background-color: #f9fafb;
            padding: 40px 0;
        }
        
        .login-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-grow: 1;
            width: 100%;
        }
        
        .login-box {
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 30px;
            width: 100%;
            max-width: 400px;
            margin: 0 auto;
        }
        
        .login-header {
            margin-bottom: 25px;
            text-align: center;
        }
        
        .login-header h2 {
            color: var(--dark-color);
            font-size: 1.8rem;
            margin-bottom: 10px;
            font-weight: 600;
        }
        
        .login-header p {
            color: var(--text-color);
            opacity: 0.8;
            font-size: 1rem;
        }
        
        .form-group {
            margin-bottom: 20px;
            text-align: right;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 6px;
            color: var(--dark-color);
            font-weight: 500;
            font-size: 0.9rem;
        }
        
        .input-with-icon {
            position: relative;
        }
        
        .input-with-icon i {
            position: absolute;
            top: 50%;
            right: 12px;
            transform: translateY(-50%);
            color: var(--primary-color);
            font-size: 0.9rem;
        }
        
        .input-with-icon .toggle-password {
            right: auto;
            left: 12px;
            cursor: pointer;
            color: #777;
        }
        
        .input-with-icon input {
            width: 100%;
            padding: 10px -4px 10px 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            text-align: right;
        }
        
        .input-with-icon input:focus {
            border-color: var(--primary-color);
            outline: none;
            box-shadow: 0 0 0 3px rgba(25, 126, 58, 0.1);
        }
        
        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }
        
        .remember-me {
            display: flex;
            align-items: center;
            cursor: pointer;
        }
        
        .remember-me input {
            margin-left: 6px;
        }
        
        .forgot-password {
            color: var(--primary-color);
            text-decoration: none;
            font-size: 0.8rem;
        }
        
        .forgot-password:hover {
            text-decoration: underline;
        }
        
        .login-btn {
            width: 100%;
            padding: 12px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 15px;
        }
        
        .login-btn:hover {
            background-color: var(--secondary-color);
            transform: translateY(-2px);
        }
        
        .login-footer {
            text-align: center;
            font-size: 0.9rem;
        }
        
        .login-footer p {
            color: var(--text-color);
            margin-bottom: 15px;
        }
        
        .login-footer a {
            color: var(--primary-color);
            text-decoration: none;
        }
        
        .login-footer a:hover {
            text-decoration: underline;
        }
        
        .social-login p {
            margin-bottom: 12px;
            position: relative;
            font-size: 0.9rem;
        }
        
        .social-login p::before,
        .social-login p::after {
            content: "";
            position: absolute;
            top: 50%;
            width: 30%;
            height: 1px;
            background-color: #ddd;
        }
        
        .social-login p::before {
            right: 0;
        }
        
        .social-login p::after {
            left: 0;
        }
        
        .social-icons {
            display: flex;
            justify-content: center;
            gap: 12px;
        }
        
        .social-icons a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background-color: #f0f0f0;
            color: var(--text-color);
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }
        
        .social-icons a:hover {
            background-color: var(--primary-color);
            color: white;
            transform: translateY(-3px);
        }

        img{
            height: 250px;
        }

       
    </style>
</head>
<body>


<div >
    <img src="/src/images/IMG_1844 (1).jpg" >
</div>

    <div class="login-page">
        <div class="login-wrapper">
            <div class="login-box">
                <div class="login-header">
                    <h2>تسجيل الدخول</h2>
                    <p>مرحباً بعودتك! يرجى إدخال بياناتك للدخول إلى حسابك</p>
                </div>
                
                <form class="login-form">
                    <div class="form-group">
                        <label for="email">البريد الإلكتروني</label>
                        <div class="input-with-icon">
                           
                            <input type="email" id="email" placeholder="أدخل بريدك الإلكتروني" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">كلمة المرور</label>
                        <div class="input-with-icon">
                           
                            <input type="password" id="password" placeholder="أدخل كلمة المرور" required>
                            <i class="fas fa-eye toggle-password" onclick="togglePassword()"></i>
                        </div>
                    </div>
                    
                    <div class="form-options">
                        <label class="remember-me">
                            <input type="checkbox">
                            <span>تذكرني</span>
                        </label>
                        <a href="#" class="forgot-password">نسيت كلمة المرور؟</a>
                    </div>
                    
                    <button type="submit" class="login-btn">تسجيل الدخول</button>
                    
                    <div class="login-footer">
                        <p>ليس لديك حساب؟ <a href="#">إنشاء حساب جديد</a></p>
                        <div class="social-login">
                            <p>أو تسجيل الدخول باستخدام:</p>
                            <div class="social-icons">
                                <a href="#"><i class="fab fa-google"></i></a>
                                <a href="#"><i class="fab fa-facebook-f"></i></a>
                                <a href="#"><i class="fab fa-twitter"></i></a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.querySelector('.toggle-password');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>