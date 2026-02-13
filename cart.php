<?php
session_start();
include 'config/database.php';

if (!isset($_SESSION['user_id'])) { header("Location: auth/login.php"); exit(); }
$user_id = $_SESSION['user_id'];

$query = "SELECT cart.id as cart_id, cart.quantity, products.nama_produk, products.harga, products.gambar, products.kategori 
          FROM cart JOIN products ON cart.product_id = products.id 
          WHERE cart.user_id = '$user_id' ORDER BY cart.created_at DESC";
$result = mysqli_query($conn, $query);
$grand_total = 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Cart - BrewBuddy</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <div class="mobile-container" style="background: #FAFAFA;">
        
        <div class="cart-header-title">My Cart 🛒</div>

        <div class="cart-list">
            <?php if(mysqli_num_rows($result) > 0): ?>
                <?php while($item = mysqli_fetch_assoc($result)): ?>
                    <?php 
                        $subtotal = $item['harga'] * $item['quantity'];
                        $grand_total += $subtotal;
                    ?>
                    <div class="cart-item">
                        <a href="javascript:void(0)" 
                           onclick="showDeleteModal('actions/delete_cart.php?id=<?= $item['cart_id']; ?>')" 
                           class="btn-delete-absolute">
                            <i class="fas fa-trash-alt"></i>
                        </a>

                        <div class="cart-img-wrapper"><img src="<?= $item['gambar']; ?>" class="cart-img"></div>
                        <div class="cart-details">
                            <div>
                                <div class="cart-title"><?= $item['nama_produk']; ?></div>
                                <div class="cart-price-single"><?= $item['kategori']; ?> • @Rp <?= number_format($item['harga'], 0, ',', '.'); ?></div>
                            </div>
                            <div class="cart-meta-row">
                                <span class="cart-qty-pill"><?= $item['quantity']; ?> item(s)</span>
                                <div class="cart-item-total">Rp <?= number_format($subtotal, 0, ',', '.'); ?></div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-cart-state">
                    <div class="empty-icon-bg"><i class="fas fa-shopping-basket"></i></div>
                    <h3 class="empty-title">Keranjang Kosong</h3>
                    <p>Belum ada menu yang kamu pilih nih.<br>Cari inspirasi kopi dulu yuk!</p>
                    <a href="home.php" class="btn-shop-now">Lihat Menu <i class="fas fa-arrow-right"></i></a>
                </div>
            <?php endif; ?>
        </div>

        <?php if(mysqli_num_rows($result) > 0): ?>
            <div class="cart-footer">
                <div>
                    <div class="total-label">Total Pembayaran</div>
                    <div class="total-amount">Rp <?= number_format($grand_total, 0, ',', '.'); ?></div>
                </div>
                <a href="checkout.php" class="btn-checkout">Checkout <i class="fas fa-chevron-right"></i></a>
            </div>
        <?php endif; ?>

        <?php include 'includes/navbar.php'; ?>

        <div id="deleteModal" class="modal-overlay">
            <div class="modal-box">
                <div class="modal-icon-wrapper">
                    <i class="fas fa-trash"></i>
                </div>
                <h3 class="modal-title">Hapus Menu?</h3>
                <p class="modal-desc">Kamu yakin mau menghapus menu ini dari keranjangmu?</p>
                <div class="modal-actions">
                    <button onclick="closeModal()" class="btn-modal-cancel">Batal</button>
                    <a id="confirmDeleteBtn" href="#" class="btn-modal-confirm">Ya, Hapus</a>
                </div>
            </div>
        </div>

    </div>

    <script>
        function showDeleteModal(deleteUrl) {
            const modal = document.getElementById('deleteModal');
            const confirmBtn = document.getElementById('confirmDeleteBtn');
            
            // Set link tombol "Ya, Hapus" sesuai item yg dipilih
            confirmBtn.href = deleteUrl;
            
            // Munculin modal dengan animasi
            modal.classList.add('show');
        }

        function closeModal() {
            const modal = document.getElementById('deleteModal');
            modal.classList.remove('show');
        }

        // Tutup modal kalau user klik di area gelap (luar kotak)
        window.onclick = function(event) {
            const modal = document.getElementById('deleteModal');
            if (event.target == modal) {
                closeModal();
            }
        }
    </script>

</body>
</html>