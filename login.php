<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Register - AnimeStream</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #5a2e91; /* Purple accent */
            --secondary-color: #1a1a1a; /* Dark background */
            --bg-dark: #0f0f0f;
            --card-bg: #1e1e1e;
            --text-main: #ffffff;
            --text-muted: #b3b3b3;
            --accent-blue: #00a8ff;
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-dark);
            background-image: linear-gradient(rgba(15, 15, 15, 0.8), rgba(15, 15, 15, 0.8)), 
                              url('https://aniyuki.com/wp-content/uploads/2025/02/aniyuki-solo-leveling-gif-29.gif');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: var(--text-main);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }

        a {
            text-decoration: none;
            color: inherit;
            transition: var(--transition);
        }

        a:hover {
            color: var(--primary-color);
        }

        /* --- Auth Container --- */
        .auth-container {
            width: 100%;
            max-width: 450px;
            background-color: var(--card-bg);
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.5);
            border: 1px solid rgba(255,255,255,0.05);
            backdrop-filter: blur(10px);
        }

        .logo {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 30px;
        }

        .logo span {
            color: var(--text-main);
        }

        /* --- Tabs (CSS Only Toggle) --- */
        .auth-tabs {
            display: flex;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            position: relative;
        }

        .tab-btn {
            flex: 1;
            text-align: center;
            padding: 12px;
            font-weight: 600;
            cursor: pointer;
            color: var(--text-muted);
            transition: var(--transition);
        }

        /* CSS Only Logic using Hidden Radio Buttons */
        #login-radio, #register-radio {
            display: none;
        }

        #login-radio:checked ~ .auth-tabs label[for="login-radio"],
        #register-radio:checked ~ .auth-tabs label[for="register-radio"] {
            color: var(--text-main);
        }

        /* Active Tab Indicator */
        .tab-indicator {
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 50%;
            height: 2px;
            background-color: var(--primary-color);
            transition: transform 0.3s ease;
        }

        #register-radio:checked ~ .auth-tabs .tab-indicator {
            transform: translateX(100%);
        }

        /* --- Forms Visibility --- */
        .auth-forms {
            position: relative;
            overflow: hidden;
        }

        .form-content {
            display: none;
            animation: fadeIn 0.4s ease;
        }

        #login-radio:checked ~ .auth-forms #login-form,
        #register-radio:checked ~ .auth-forms #register-form {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* --- Input Styling --- */
        .input-group {
            margin-bottom: 20px;
        }

        .input-group label {
            display: block;
            font-size: 0.85rem;
            margin-bottom: 8px;
            color: var(--text-muted);
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        .input-wrapper input {
            width: 100%;
            padding: 12px 15px 12px 45px;
            background-color: #2a2a2a;
            border: 1px solid transparent;
            border-radius: 8px;
            color: white;
            font-family: inherit;
            outline: none;
            transition: var(--transition);
        }

        .input-wrapper input:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 8px rgba(90, 46, 145, 0.3);
            background-color: #333;
        }

        /* --- Checkbox & Links --- */
        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            font-size: 0.85rem;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            color: var(--text-muted);
        }

        .remember-me input {
            accent-color: var(--primary-color);
        }

        .forgot-pass {
            color: var(--primary-color);
            font-weight: 500;
        }

        /* --- Buttons --- */
        .btn-submit {
            width: 100%;
            padding: 12px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            margin-bottom: 25px;
        }

        .btn-submit:hover {
            background-color: #7a42c2;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(90, 46, 145, 0.4);
        }

        /* --- Social Login --- */
        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin-bottom: 25px;
            color: var(--text-muted);
            font-size: 0.8rem;
        }

        .divider::before, .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #333;
        }

        .divider:not(:empty)::before { margin-right: 15px; }
        .divider:not(:empty)::after { margin-left: 15px; }

        .social-btns {
            display: flex;
            gap: 15px;
        }

        .social-btn {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 10px;
            background-color: #333;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 500;
            transition: var(--transition);
        }

        .social-btn:hover {
            background-color: #7a42c2;
            color: #ffffff;
            
        }

        .social-btn i.fa-google { color: #db4437; }
        .social-btn i.fa-facebook { color: #4267B2; }

        /* --- Footer Link --- */
        .auth-footer {
            text-align: center;
            margin-top: 20px;
            font-size: 0.85rem;
            color: var(--text-muted);
        }

        .auth-footer label {
            color: var(--primary-color);
            font-weight: 600;
            cursor: pointer;
        }

        /* --- Responsive --- */
        @media (max-width: 480px) {
            .auth-container {
                padding: 30px 20px;
            }
            .logo {
                font-size: 1.5rem;
            }
            .social-btns {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

    <div class="auth-container">
        <!-- Logo -->
        <div class="logo">
            <a href="index.php" style="display:flex;align-items:center;gap:10px;color:inherit;">
                <i class="fas fa-play-circle"></i>
                Anime<span>Stream</span>
            </a>
        </div>

        <!-- Error / Success Message -->
        <?php if (isset($_GET['error'])): ?>
            <div style="background:#e74c3c22;border:1px solid #e74c3c;color:#e74c3c;padding:12px 15px;border-radius:8px;margin-bottom:20px;font-size:0.85rem;text-align:center;">
                <?php
                    $errors = [
                        'empty'    => 'Please fill in all fields.',
                        'notfound' => 'No account found with that email.',
                        'wrong'    => 'Incorrect password. Please try again.',
                    ];
                    echo $errors[$_GET['error']] ?? 'Something went wrong.';
                ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['registered'])): ?>
            <div style="background:#27ae6022;border:1px solid #27ae60;color:#27ae60;padding:12px 15px;border-radius:8px;margin-bottom:20px;font-size:0.85rem;text-align:center;">
                ✅ Account created! You can now login.
            </div>
        <?php endif; ?>

        <!-- Hidden Radio Buttons for CSS-only Toggling -->
        <input type="radio" name="auth-tab" id="login-radio" checked>
        <input type="radio" name="auth-tab" id="register-radio">

        <!-- Tabs -->
        <div class="auth-tabs">
            <label for="login-radio" class="tab-btn">Login</label>
            <label for="register-radio" class="tab-btn">Register</label>
            <div class="tab-indicator"></div>
        </div>

        <!-- Forms -->
        <div class="auth-forms">
            
            <!-- Login Form -->
            <div id="login-form" class="form-content">
                <form action="backend/login_handler.php" method="POST">
                    <div class="input-group">
                        <label>Email or Username</label>
                        <div class="input-wrapper">
                            <i class="fas fa-user"></i>
                            <input type="text" name="email" placeholder="Enter your email" required>
                        </div>
                    </div>
                    <div class="input-group">
                        <label>Password</label>
                        <div class="input-wrapper">
                            <i class="fas fa-lock"></i>
                            <input type="password" name="password" placeholder="Enter your password" required>
                        </div>
                    </div>
                    <div class="form-options">
                        <label class="remember-me">
                            <input type="checkbox"> Remember Me
                        </label>
                        <a href="#" class="forgot-pass">Forgot Password?</a>
                    </div>
                    <button type="submit" class="btn-submit">Login</button>
                </form>
                
                <div class="divider">OR</div>
                
                <div class="social-btns">
                    <a href="#" class="social-btn">
                        <i class="fab fa-google"></i> Google
                    </a>
                    <a href="#" class="social-btn">
                        <i class="fab fa-facebook"></i> Facebook
                    </a>
                </div>

                <div class="auth-footer">
                    Don't have an account? <label for="register-radio">Register Now</label>
                </div>
            </div>

            <!-- Register Form -->
            <div id="register-form" class="form-content">
                <form action="backend/register.php" method="POST">
                    <div class="input-group">
                        <label>Username</label>
                        <div class="input-wrapper">
                            <i class="fas fa-user"></i>
                            <input type="text" name="username" placeholder="Choose a username" required>
                        </div>
                    </div>
                    <div class="input-group">
                        <label>Email Address</label>
                        <div class="input-wrapper">
                            <i class="fas fa-envelope"></i>
                            <input type="email" name="email" placeholder="Enter your email" required>
                        </div>
                    </div>
                    <div class="input-group">
                        <label>Password</label>
                        <div class="input-wrapper">
                            <i class="fas fa-lock"></i>
                            <input type="password" name="password" placeholder="Create a password" required>
                        </div>
                    </div>
                    <div class="input-group">
                        <label>Confirm Password</label>
                        <div class="input-wrapper">
                            <i class="fas fa-shield-alt"></i>
                            <input type="password" name="confirm_password" placeholder="Repeat your password" required>
                        </div>
                    </div>
                    <button type="submit" class="btn-submit">Create Account</button>
                </form>

                <div class="auth-footer">
                    Already have an account? <label for="login-radio">Login Here</label>
                </div>
            </div>

        </div>
    </div>

</body>
</html>
