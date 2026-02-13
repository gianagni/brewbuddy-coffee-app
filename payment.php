<?php include 'config/database.php'; session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Payment - BrewBuddy</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="mobile-container" style="background: #FAFAFA;">
        <div style="padding: 20px; background: white; display:flex; align-items:center; gap:15px;">
            <a href="profile.php" style="color:#333; font-size:20px;"><i class="fas fa-arrow-left"></i></a>
            <h3 style="margin:0; font-size:18px;">Payment Method</h3>
        </div>
        <div style="padding: 20px;">
            <div style="background: linear-gradient(135deg, #3E2723, #6F4E37); color: white; padding: 20px; border-radius: 15px; margin-bottom: 20px; box-shadow: 0 5px 15px rgba(62, 39, 35, 0.3);">
                <div style="font-size: 18px; font-weight: 700; margin-bottom: 20px;">BANK BCA</div>
                <div style="font-size: 22px; letter-spacing: 2px; margin-bottom: 20px;">**** **** **** 8899</div>
                <div style="font-size: 14px; opacity: 0.8;">NANDITO GIANZA</div>
            </div>
            <button class="btn-primary">+ Add New Card</button>
        </div>
    </div>
</body>
</html>