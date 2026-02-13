<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - BrewBuddy</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="mobile-container">
        <div class="back-btn-container">
            <a href="login.php" class="back-btn"><i class="fas fa-arrow-left"></i></a>
        </div>
        <div class="login-header" style="margin-top: 60px;">
            <img src="../assets/img/logo.png" alt="BrewBuddy" class="logo-small">
            <h2 style="font-size: 24px; color: #1e3932; font-weight: 700;">Create Account</h2>
            <p style="color: #888; font-size: 14px;">Gabung dan nikmati kopinya!</p>
        </div>
        <div class="auth-form">
            <?php if(isset($_SESSION['error'])): ?>
                <div class="alert-error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
            <?php endif; ?>
            <form action="../actions/auth_register.php" method="POST">
                <div class="form-group">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Dito Gianza" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="buddy@example.com" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                <button type="submit" name="register" class="btn-primary" style="margin-top: 10px;">Sign Up</button>
            </form>
        </div>
        <div class="auth-footer" style="padding-bottom: 40px;">
            Already have an account? <a href="login.php" class="link-highlight">Sign In</a>
        </div>
    </div>
</body>
</html>