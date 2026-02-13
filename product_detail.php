<?php
session_start();
include 'config/database.php';

// Kalau gak ada ID produk di URL, tendang balik ke Home
if (!isset($_GET['id'])) {
    header("Location: home.php");
    exit();
}

$id = $_GET['id'];
$query = "SELECT * FROM products WHERE id = '$id'";
$result = mysqli_query($conn, $query);
$product = mysqli_fetch_assoc($result);

// Kalau produk gak ketemu
if (!$product) {
    echo "Produk tidak ditemukan!";
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $product['nama_produk']; ?> - BrewBuddy</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <div class="mobile-container" style="background: #FAFAFA;">
        
        <div style="position: relative;">
            <a href="home.php" class="btn-back-floating">
                <i class="fas fa-arrow-left"></i>
            </a>
            <img src="<?= $product['gambar']; ?>" class="detail-header-img">
        </div>

        <div class="detail-content">
            
            <div style="display: flex; justify-content: space-between; align-items: start;">
                <div>
                    <h1 class="detail-title"><?= $product['nama_produk']; ?></h1>
                    <div class="detail-meta">
                        <i class="fas fa-mug-hot"></i> <?= $product['kategori']; ?>
                        <span class="rating-pill">⭐ <?= $product['rating']; ?></span>
                    </div>
                </div>
            </div>

            <h4 style="margin-bottom: 10px; color: #3E2723;">Description</h4>
            <p class="detail-desc">
                <?= $product['deskripsi']; ?>
            </p>

            <h4 style="margin-bottom: 10px; color: #3E2723;">Quantity</h4>
            <div class="qty-selector">
                <button type="button" class="btn-qty" onclick="updateQty(-1)"><i class="fas fa-minus"></i></button>
                <span id="qty-display" class="qty-display">1</span>
                <button type="button" class="btn-qty" onclick="updateQty(1)"><i class="fas fa-plus"></i></button>
            </div>

        </div>

        <form action="actions/add_to_cart.php" method="POST">
            <input type="hidden" name="product_id" value="<?= $product['id']; ?>">
            <input type="hidden" name="quantity" id="input-qty" value="1">
            
            <div class="detail-footer">
                <div>
                    <div style="font-size: 12px; color: #888;">Total Price</div>
                    <div class="price-tag-big" id="total-price">
                        Rp <?= number_format($product['harga'], 0, ',', '.'); ?>
                    </div>
                </div>
                <button type="submit" name="add_to_cart" class="btn-add-cart-big">
                    Add to Cart <i class="fas fa-shopping-bag"></i>
                </button>
            </div>
        </form>

    </div>

    <script>
        let qty = 1;
        const price = <?= $product['harga']; ?>; // Ambil harga asli dari database (misal: 24000)
        
        function updateQty(change) {
            qty += change;
            if (qty < 1) qty = 1; // Minimal pesen 1
            
            // 1. Update Angka Quantity di Tengah (- 1 +)
            document.getElementById('qty-display').innerText = qty;

            // 2. Update Input Hidden (biar data terkirim bener ke database)
            document.getElementById('input-qty').value = qty;
            
            // 3. Update Total Harga (Rumus: Harga x Jumlah)
            let total = price * qty;
            
            // Format ke Rupiah (biar ada titiknya, misal 48.000)
            let formattedTotal = 'Rp ' + total.toLocaleString('id-ID');
            
            // Tempel hasil hitungan ke teks harga di bawah
            document.getElementById('total-price').innerText = formattedTotal;
        }
    </script>

</body>
</html>