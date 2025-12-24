
<?php
session_start();

$err = (isset($_SESSION['active_form']) && $_SESSION['active_form'] === 'login')
    ? 'active'
    : '';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <script src="https://kit.fontawesome.com/bbd39b7b72.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="style.css">
</head>
<body>
     <div class="background-shapes">
        <div class="shape shape1"></div>
        <div class="shape shape2"></div>
        <div class="shape shape3"></div>
    </div>

    <div class="container">
        <div class="logo">
            <div class="logo-icon"><i class="fa-solid fa-circle-user"></i></div>
            <h1 id="my-logo">takhirov</h1>
        </div>

        <div class="success-message" id="successMessage">
            Account created successfully! Please login.
        </div>

        <div class="form-wrapper">
            <!-- Login Form -->
            <div class="form-container active" id="loginForm">
                <h2 class="form-title">Welcome Back</h2>
                 <p class="error-message <?= $err ?>"> Incorrect email or password! </p>
                <form action="register_login.php" method="post">
                    <div class="input-group">
                        <label for="login-email">Email Address</label>
                        <div class="input-wrapper">
                            <input type="email" name="email" id="login-email" placeholder="you@example.com" required>
                        </div>
                       
                    </div>
                    <div class="input-group">
                        <label for="login-password">Password</label>
                        <div class="input-wrapper">
                            <input type="password" name="password" id="login-password" placeholder="Enter your password" required>
                        </div>
                    </div>
                    <div class="forgot-password">
                        <a href="#" onclick="event.preventDefault()">Forgot password?</a>
                    </div>
                    <button type="submit" name="login" class="submit-btn">Sign In</button>
                </form>
                <div class="divider">
                    <span>Contact us</span>
                </div>
                <div class="social-login">
    <a class="social-btn" href="mailto:abdulloh990472065@gmail.com">
    <span><i class="fa-brands fa-google"></i></span>
    Email
</a>


                    <a class="social-btn" href="https://t.me/takh1rov" target="_blank" rel="noopener">
    <span><i class="fa-brands fa-telegram"></i></span>
    Telegram
</a>

                </div>
                <div class="switch-form">
                    Don't have an account? <a href="register.php">Sign up</a>
                </div>
            </div>

            <!-- Register Form -->
            <!-- <div class="form-container" id="registerForm">
                <h2 class="form-title">Create Account</h2>
                <form action="" method="post">
                    <div class="input-group">
                        <label for="register-name">Full Name</label>
                        <div class="input-wrapper">
                            <input type="text" name="name" id="register-name" placeholder="Your full name" required>
                        </div>
                    </div>
                    <div class="input-group">
                        <label for="register-email">Email Address</label>
                        <div class="input-wrapper">
                            <input type="email" name="email" id="register-email" placeholder="you@example.com" required>
                        </div>
                    </div>
                    <div class="input-group">
                        <label for="register-password">Password</label>
                        <div class="input-wrapper">
                            <input type="password" name="password" id="register-password" placeholder="Create a password" required minlength="6">
                        </div>
                    </div>
                    
                    <button type="submit" name="login" class="submit-btn">Create Account</button>
                </form>
                <div class="divider">
                    <span>or continue with</span>
                </div>
                <div class="social-login">
                    <button class="social-btn" onclick="handleSocialLogin('google')">
                        <span><i class="fa-brands fa-google"></i></span> Google
                    </button>
                    <button class="social-btn" onclick="handleSocialLogin('github')">
                        <span><i class="fa-brands fa-github"></i></span> GitHub
                    </button>
                </div>
                <div class="switch-form">
                    Already have an account? <a onclick="switchForm('login')">Sign in</a>
                </div>
            </div> -->
        </div>
    </div>

</body>

</html>