<?php
session_start();
include 'config/database.php';
if (!isset($_SESSION['user_id'])) { header("Location: auth/login.php"); exit(); }

$user_id = $_SESSION['user_id'];
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id = '$user_id'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profile - BrewBuddy</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="mobile-container" style="background: #FAFAFA;">
        
        <div class="profile-bg-curve"></div>

        <div class="profile-floating-card">
            <img src="https://ui-avatars.com/api/?name=<?= $user['name']; ?>&background=3E2723&color=fff&size=150" 
                 style="width: 90px; border-radius: 50%; border: 4px solid #fff; box-shadow: 0 5px 15px rgba(0,0,0,0.1); margin-bottom: 15px;">
            
            <h2 style="font-size: 20px; color: #3E2723; margin-bottom: 5px; font-weight: 700;"><?= $user['name']; ?></h2>
            <p style="color: #888; font-size: 13px; margin-bottom: 0;"><?= $user['email']; ?></p>
            
            <a href="profile_edit.php" class="btn-edit-pill">Edit Profile</a>
        </div>

        <div class="profile-menu-list">
            
            <a href="orders.php" class="menu-item-modern">
                <i class="fas fa-file-alt" style="color: #FFA726; width: 25px; text-align:center;"></i>
                <span style="flex-grow: 1;">Orders History</span>
                <i class="fas fa-chevron-right" style="color: #ddd; font-size: 12px;"></i>
            </a>

            <a href="profile_address.php" class="menu-item-modern">
                <i class="fas fa-map-marker-alt" style="color: #EF5350; width: 25px; text-align:center;"></i>
                <span style="flex-grow: 1;">Delivery Address</span>
                <i class="fas fa-chevron-right" style="color: #ddd; font-size: 12px;"></i>
            </a>

            <a href="payment.php" class="menu-item-modern">
                <i class="fas fa-wallet" style="color: #42A5F5; width: 25px; text-align:center;"></i>
                <span style="flex-grow: 1;">Payment Method</span>
                <i class="fas fa-chevron-right" style="color: #ddd; font-size: 12px;"></i>
            </a>

            <a href="voucher.php" class="menu-item-modern">
                <i class="fas fa-ticket-alt" style="color: #66BB6A; width: 25px; text-align:center;"></i>
                <span style="flex-grow: 1;">My Voucher</span>
                <i class="fas fa-chevron-right" style="color: #ddd; font-size: 12px;"></i>
            </a>

            <h4 style="margin: 20px 0 10px 10px; font-size: 13px; color: #aaa; font-weight: 600; text-transform: uppercase; letter-spacing: 1px;">Settings</h4>

            <div class="menu-item-modern">
                <i class="fas fa-bell" style="color: #AB47BC; width: 25px; text-align:center;"></i>
                <span style="flex-grow: 1;">Push Notification</span>
                <label class="toggle-switch">
                    <input type="checkbox" checked>
                    <span class="slider"></span>
                </label>
            </div>

            <a href="javascript:void(0)" onclick="showLogoutModal()" class="menu-item-modern" style="color: #D32F2F;">
                <i class="fas fa-sign-out-alt" style="color: #D32F2F; width: 25px; text-align:center;"></i>
                <span style="flex-grow: 1;">Log Out</span>
            </a>

        </div>

        <?php include 'includes/navbar.php'; ?>


        <div id="logoutModal" class="modal-overlay">
            <div class="modal-box">
                <div class="modal-icon-wrapper" style="color: #D32F2F;">
                    <i class="fas fa-sign-out-alt"></i>
                </div>
                <h3 class="modal-title">Keluar Akun?</h3>
                <p class="modal-desc">Kamu yakin mau keluar dari aplikasi BrewBuddy?</p>
                <div class="modal-actions">
                    <button onclick="closeLogoutModal()" class="btn-modal-cancel">Batal</button>
                    <a href="auth/logout.php" class="btn-modal-confirm" style="background: #D32F2F;">Ya, Keluar</a>
                </div>
            </div>
        </div>

    </div>

    <script>
        function showLogoutModal() {
            document.getElementById('logoutModal').classList.add('show');
        }

        function closeLogoutModal() {
            document.getElementById('logoutModal').classList.remove('show');
        }

        // Tutup modal kalau klik area gelap
        window.onclick = function(event) {
            const modal = document.getElementById('logoutModal');
            if (event.target == modal) {
                closeLogoutModal();
            }
        }
    </script>
</body>
</html>