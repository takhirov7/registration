
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


$eror = (isset($_SESSION['active_form']) && $_SESSION['active_form'] === 'register')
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
   

            <!-- Register Form -->
            <div class="form-container" id="registerForm">
                <h2 class="form-title">Create Account</h2>
               <p class="error-message <?= $eror ?> ">Email is already registered!</p>


                <form action="register_login.php" method="post">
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
                    
                    <button type="submit" name="register" class="submit-btn">Create Account</button>
                </form>
                <div class="divider">
                    <span>Contact us</span>
                </div>
                <div class="social-login">
             <a class="social-btn" href="tel:+998940092065">
    <span><i class="fa-solid fa-phone"></i></span>
    Phone number
</a>
                   <a class="social-btn" href="https://wa.me/998940092065" target="_blank" rel="noopener">
    <span><i class="fa-brands fa-whatsapp"></i></span>
    WhatsApp
</a>

                </div>
                <div class="switch-form">
                    Already have an account? <a href="index.php">Sign in</a>
                </div>
            </div>
        </div>
    </div>
    <script src="script.js"></script>
</body>

</html>