<?php
session_start();
include 'config/database.php';

if (!isset($_SESSION['user_id'])) { header("Location: auth/login.php"); exit(); }
$user_id = $_SESSION['user_id'];

// Ambil Data Order dari yang terbaru
$query = "SELECT * FROM orders WHERE user_id = '$user_id' ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - BrewBuddy</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* CSS KHUSUS ORDERS (Bisa dipindah ke style.css nanti) */
        .order-card {
            background: white; border-radius: 15px; padding: 20px;
            margin-bottom: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            border: 1px solid #f9f9f9;
        }
        .order-header {
            display: flex; justify-content: space-between; align-items: center;
            border-bottom: 1px dashed #eee; padding-bottom: 10px; margin-bottom: 10px;
        }
        .order-date { font-size: 12px; color: #888; }
        .order-id { font-size: 14px; font-weight: 700; color: #3E2723; }
        
        .status-badge {
            font-size: 11px; padding: 5px 12px; border-radius: 50px; font-weight: 700;
        }
        .status-Pending { background: #FFF3E0; color: #F57C00; } /* Orange */
        .status-Processing { background: #E3F2FD; color: #2196F3; } /* Biru */
        .status-Completed { background: #E8F5E9; color: #4CAF50; } /* Hijau */
        
        .order-total { font-size: 16px; font-weight: 700; color: #6F4E37; text-align: right; margin-top: 10px; }
        .order-address { font-size: 12px; color: #666; margin-top: 5px; display: flex; gap: 5px; }
    </style>
</head>
<body>

    <div class="mobile-container" style="background: #FAFAFA;">
        
        <div class="home-header" style="text-align: center;">
            <h3 style="font-size: 18px; font-weight: 700; color: #3E2723;">My Orders 📄</h3>
        </div>

        <div style="padding: 20px 20px 100px;">
            
            <?php if(mysqli_num_rows($result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                    
                    <div class="order-card">
                        <div class="order-header">
                            <div>
                                <div class="order-id">Order #<?= $row['id']; ?></div>
                                <div class="order-date"><?= date('d M Y, H:i', strtotime($row['created_at'])); ?></div>
                            </div>
                            <span class="status-badge status-<?= $row['status']; ?>">
                                <?= $row['status']; ?>
                            </span>
                        </div>

                        <div style="font-size: 13px; color: #555;">
                            Payment: <b><?= $row['payment_method']; ?></b>
                        </div>
                        
                        <div class="order-address">
                            <i class="fas fa-map-marker-alt" style="color: #A1887F;"></i> 
                            <?= $row['address']; ?>
                        </div>

                        <div class="order-total">
                            Rp <?= number_format($row['total_amount'], 0, ',', '.'); ?>
                        </div>
                    </div>

                <?php endwhile; ?>
            <?php else: ?>
                <div style="text-align: center; margin-top: 100px; color: #AAA;">
                    <i class="fas fa-receipt" style="font-size: 50px; margin-bottom: 20px;"></i>
                    <p>Belum ada riwayat pesanan.</p>
                </div>
            <?php endif; ?>

        </div>

        <?php include 'includes/navbar.php'; ?>

    </div>

</body>
</html>