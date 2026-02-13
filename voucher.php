<?php include 'config/database.php'; session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Voucher - BrewBuddy</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="mobile-container" style="background: #FAFAFA;">
        <div style="padding: 20px; background: white; display:flex; align-items:center; gap:15px;">
            <a href="profile.php" style="color:#333; font-size:20px;"><i class="fas fa-arrow-left"></i></a>
            <h3 style="margin:0; font-size:18px;">My Vouchers</h3>
        </div>
        <div style="padding: 20px;">
            <div style="background: white; border-left: 5px solid #F57C00; padding: 15px; border-radius: 10px; margin-bottom: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h4 style="color: #3E2723; margin-bottom: 5px;">Diskon Pengguna Baru</h4>
                    <p style="font-size: 12px; color: #888;">Potongan 50% hingga 20rb</p>
                </div>
                <button style="background: #F57C00; color: white; border: none; padding: 5px 15px; border-radius: 20px; font-size: 12px;">Use</button>
            </div>
             <div style="background: white; border-left: 5px solid #6F4E37; padding: 15px; border-radius: 10px; margin-bottom: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h4 style="color: #3E2723; margin-bottom: 5px;">Gratis Ongkir</h4>
                    <p style="font-size: 12px; color: #888;">Min. belanja 50rb</p>
                </div>
                <button style="background: #6F4E37; color: white; border: none; padding: 5px 15px; border-radius: 20px; font-size: 12px;">Use</button>
            </div>
        </div>
    </div>
</body>
</html>