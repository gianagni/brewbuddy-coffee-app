<?php
session_start();
include 'config/database.php';
if (!isset($_SESSION['user_id'])) { header("Location: auth/login.php"); exit(); }
$user_id = $_SESSION['user_id'];

// Logic Simpan Alamat
if (isset($_POST['add_address'])) {
    $label = $_POST['label'];
    $recipient = $_POST['recipient'];
    $phone = $_POST['phone'];
    $full = $_POST['full_address'];
    mysqli_query($conn, "INSERT INTO user_addresses (user_id, label, recipient_name, phone_number, full_address) VALUES ('$user_id', '$label', '$recipient', '$phone', '$full')");
    header("Location: profile_address.php");
    exit();
}

$addresses = mysqli_query($conn, "SELECT * FROM user_addresses WHERE user_id = '$user_id' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Delivery Address - BrewBuddy</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Agar tombol nurut sama kotak HP */
        .mobile-container {
            position: relative;
            min-height: 100vh;
            background: #FAFAFA;
        }

        /* Tombol Floating Add (Absolut di dalam Container) */
        .fab-add {
            position: absolute; 
            bottom: 30px; 
            right: 20px;
            background: #6F4E37; color: white;
            width: 55px; height: 55px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 24px; box-shadow: 0 5px 15px rgba(111, 78, 55, 0.4);
            cursor: pointer; z-index: 100;
        }

        /* LIST ALAMAT */
        .address-list-container { padding: 20px 20px 100px; width: 100%; }
        
        .saved-address-card {
            background: white; padding: 15px; border-radius: 15px;
            margin-bottom: 15px; border: 1px solid #eee; position: relative;
            box-shadow: 0 2px 5px rgba(0,0,0,0.02);
        }
        .tag-label {
            display: inline-block; padding: 4px 10px; border-radius: 5px;
            font-size: 11px; font-weight: 700; background: #FFF8E1; color: #6F4E37; margin-bottom: 8px;
        }

        /* --- PERBAIKAN DI SINI --- */
        /* Overlay Tambah Alamat (Biar gak melebar ke monitor) */
        .add-address-overlay {
            position: fixed; 
            top: 0; 
            bottom: 0;
            /* Trik biar tetep di tengah layar & lebarnya pas */
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            max-width: 480px; /* INI KUNCINYA! */
            
            background: #FAFAFA;
            z-index: 2000; display: none; flex-direction: column; overflow-y: auto;
            box-shadow: 0 0 50px rgba(0,0,0,0.5); /* Biar keliatan batasnya */
        }
        .add-address-overlay.show { display: flex; }

        .map-header-bg {
            background-image: url('https://images.unsplash.com/photo-1524661135-423995f22d0b?q=80&w=800');
            background-size: cover; background-position: center;
            height: 300px; width: 100%; position: relative; flex-shrink: 0;
        }
        .map-pin-center {
            position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);
            color: #D32F2F; font-size: 45px;
            filter: drop-shadow(0 5px 5px rgba(0,0,0,0.3));
            animation: bounce 1s infinite;
        }
        @keyframes bounce { 0%, 100% { transform: translate(-50%, -50%); } 50% { transform: translate(-50%, -65%); } }

        .form-bottom-sheet {
            background: white; flex-grow: 1; margin-top: -30px;
            border-top-left-radius: 30px; border-top-right-radius: 30px;
            padding: 30px 25px; position: relative;
            box-shadow: 0 -5px 20px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>

    <div class="mobile-container">
        
        <div style="padding: 20px; background: white; display: flex; align-items: center; gap: 15px; position: sticky; top: 0; z-index: 10;">
            <a href="profile.php" style="color: #3E2723; font-size: 20px;"><i class="fas fa-arrow-left"></i></a>
            <h3 style="font-size: 18px; font-weight: 700; color: #3E2723; margin:0;">Delivery Address</h3>
        </div>

        <div class="address-list-container">
            <?php if(mysqli_num_rows($addresses) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($addresses)): ?>
                    <div class="saved-address-card">
                        <div style="display:flex; justify-content:space-between; align-items:start;">
                            <div>
                                <span class="tag-label"><i class="fas fa-map-marker-alt"></i> <?= $row['label']; ?></span>
                                <div style="font-weight: 700; font-size: 14px; margin-bottom: 3px;"><?= $row['recipient_name']; ?></div>
                                <div style="font-size: 12px; color: #666; line-height: 1.4;"><?= $row['full_address']; ?></div>
                                <div style="font-size: 12px; color: #888; margin-top: 5px;"><i class="fas fa-phone"></i> <?= $row['phone_number']; ?></div>
                            </div>
                            <a href="actions/delete_address.php?id=<?= $row['id']; ?>" onclick="return confirm('Hapus?')" style="color: #ef5350; background: #FFEBEE; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                                <i class="fas fa-trash-alt" style="font-size: 12px;"></i>
                            </a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="text-align: center; margin-top: 80px; color: #BBB;">
                    <div style="width: 100px; height: 100px; background: #EEE; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                        <i class="fas fa-map-marked-alt" style="font-size: 40px; color: #999;"></i>
                    </div>
                    <p style="font-weight: 600; color: #555;">Belum ada alamat.</p>
                    <p style="font-size: 12px;">Tambah alamat dulu biar gampang kirim kopinya!</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="fab-add" onclick="showAddForm()">
            <i class="fas fa-plus"></i>
        </div>


        <div id="addOverlay" class="add-address-overlay">
            <div class="map-header-bg">
                <div style="position: absolute; top: 20px; left: 20px; background: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; box-shadow: 0 2px 5px rgba(0,0,0,0.2);" onclick="hideAddForm()">
                    <i class="fas fa-arrow-left" style="color: #333;"></i>
                </div>
                <div class="map-pin-center"><i class="fas fa-map-marker-alt"></i></div>
            </div>

            <div class="form-bottom-sheet">
                <h4 style="margin-bottom: 20px; color: #3E2723; font-size: 18px;">Address Details</h4>
                <form method="POST">
                    <div class="form-group">
                        <label class="form-label">Simpan sebagai (Rumah/Kantor)</label>
                        <input type="text" name="label" class="form-control" placeholder="Contoh: Rumah Kos" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nama Penerima</label>
                        <input type="text" name="recipient" class="form-control" placeholder="Nama Kamu" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">No. Handphone</label>
                        <input type="text" name="phone" class="form-control" placeholder="0812..." required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Alamat Lengkap</label>
                        <textarea name="full_address" class="form-control" rows="3" placeholder="Nama jalan, nomor rumah, patokan..." required></textarea>
                    </div>
                    <button type="submit" name="add_address" class="btn-primary" style="margin-top: 10px;">Save Address</button>
                </form>
            </div>
        </div>

    </div>

    <script>
        function showAddForm() { document.getElementById('addOverlay').classList.add('show'); }
        function hideAddForm() { document.getElementById('addOverlay').classList.remove('show'); }
    </script>

</body>
</html>