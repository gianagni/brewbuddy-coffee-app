<?php
session_start();
include 'config/database.php';

// Cek Login
if (!isset($_SESSION['user_id'])) { header("Location: auth/login.php"); exit(); }

$user_id = $_SESSION['user_id'];

// 1. AMBIL DATA KERANJANG
$query = "SELECT cart.*, products.nama_produk, products.harga 
          FROM cart 
          JOIN products ON cart.product_id = products.id 
          WHERE cart.user_id = '$user_id'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    header("Location: home.php");
    exit();
}

// 2. LOGIC BARU: AMBIL ALAMAT TERAKHIR (AUTO-FILL)
$query_addr = "SELECT * FROM user_addresses WHERE user_id = '$user_id' ORDER BY id DESC LIMIT 1";
$res_addr = mysqli_query($conn, $query_addr);
$addr_row = mysqli_fetch_assoc($res_addr);

// Siapkan teks alamat default
$auto_address = "";
if ($addr_row) {
    // Kita format biar lengkap: Alamat (Label) - Penerima - NoHP
    $auto_address = $addr_row['full_address'] . " (" . $addr_row['label'] . ") - A.n " . $addr_row['recipient_name'] . " (" . $addr_row['phone_number'] . ")";
}

$subtotal_produk = 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - BrewBuddy</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* CSS SAMA SEPERTI SEBELUMNYA */
        .section-box {
            background: white; padding: 20px;
            margin-bottom: 15px; border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        }
        .box-title { font-size: 14px; font-weight: 700; color: #3E2723; margin-bottom: 15px; display: flex; align-items: center; gap: 8px; }
        
        .summary-item { display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 10px; color: #555; }
        .summary-total { display: flex; justify-content: space-between; font-size: 16px; font-weight: 700; color: #3E2723; border-top: 1px dashed #ddd; padding-top: 15px; margin-top: 10px; }

        .payment-option {
            display: flex; align-items: center; gap: 10px;
            padding: 12px; border: 1px solid #eee; border-radius: 10px;
            margin-bottom: 10px; cursor: pointer; transition: 0.2s;
        }
        .payment-option:hover, .payment-option input:checked + label {
            border-color: #6F4E37; background: #FFF8E1;
        }
        .radio-custom { accent-color: #6F4E37; } 

        .address-input {
            width: 100%; padding: 12px; border: 1px solid #eee;
            border-radius: 10px; background: #FAFAFA; font-family: 'Poppins'; font-size: 13px;
            resize: none; outline: none; line-height: 1.5; color: #333;
        }
        .address-input:focus { border-color: #6F4E37; background: white; }

        .voucher-group { display: flex; gap: 10px; margin-top: 10px; }
        .voucher-input { 
            flex: 1; padding: 10px; border: 1px dashed #ccc; border-radius: 8px; 
            font-size: 13px; outline: none; text-transform: uppercase;
        }
        .btn-apply {
            background: #3E2723; color: white; border: none; padding: 0 20px;
            border-radius: 8px; font-size: 12px; font-weight: 600; cursor: pointer;
        }
        .discount-row { color: #4CAF50; display: none; }
    </style>
</head>
<body>

    <div class="mobile-container" style="background: #FAFAFA;">
        
        <div style="padding: 20px; background: white; display: flex; align-items: center; gap: 15px; position: sticky; top: 0; z-index: 10;">
            <a href="cart.php" style="color: #3E2723; font-size: 20px;"><i class="fas fa-arrow-left"></i></a>
            <h3 style="font-size: 18px; font-weight: 700; color: #3E2723; margin:0;">Checkout</h3>
        </div>

        <form action="actions/place_order.php" method="POST" style="padding: 20px;">
            
            <div class="section-box">
                <div class="box-title"><i class="fas fa-map-marker-alt" style="color: #6F4E37;"></i> Delivery Address</div>
                
                <textarea name="address" class="address-input" rows="3" placeholder="Alamat lengkap pengiriman..." required><?= htmlspecialchars($auto_address); ?></textarea>
                
                <div style="text-align: right; margin-top: 5px;">
                     <a href="profile_address.php" style="font-size: 11px; color: #6F4E37; font-weight: 600;">
                        <?php if($auto_address == ""): ?>
                            + Tambah Alamat Baru
                        <?php else: ?>
                            Ganti Alamat
                        <?php endif; ?>
                     </a>
                </div>
            </div>

            <div class="section-box">
                <div class="box-title"><i class="fas fa-ticket-alt" style="color: #6F4E37;"></i> Voucher Code</div>
                <div class="voucher-group">
                    <input type="text" id="voucherCode" class="voucher-input" placeholder="Punya kode? (Coba: HEMAT)">
                    <button type="button" onclick="applyVoucher()" class="btn-apply">Apply</button>
                </div>
                <small id="voucherMsg" style="font-size: 11px; margin-top: 5px; display: block;"></small>
            </div>

            <div class="section-box">
                <div class="box-title"><i class="fas fa-receipt" style="color: #6F4E37;"></i> Order Summary</div>
                
                <?php while($item = mysqli_fetch_assoc($result)): ?>
                    <?php 
                        $subtotal = $item['harga'] * $item['quantity'];
                        $subtotal_produk += $subtotal;
                    ?>
                    <div class="summary-item">
                        <span><?= $item['quantity']; ?>x <?= $item['nama_produk']; ?></span>
                        <span>Rp <?= number_format($subtotal, 0, ',', '.'); ?></span>
                    </div>
                <?php endwhile; ?>

                <?php $ongkir = 5000; ?>
                
                <div class="summary-item" style="color: #888;">
                    <span>Delivery Fee</span>
                    <span>Rp <?= number_format($ongkir, 0, ',', '.'); ?></span>
                </div>

                <div class="summary-item discount-row" id="discountRow">
                    <span>Voucher Discount</span>
                    <span id="discountValue">- Rp 0</span>
                </div>

                <div class="summary-total">
                    <span>Total Payment</span>
                    <span id="displayTotal">Rp <?= number_format($subtotal_produk + $ongkir, 0, ',', '.'); ?></span>
                </div>
                
                <input type="hidden" name="total_amount" id="inputTotal" value="<?= $subtotal_produk + $ongkir; ?>">
            </div>

            <div class="section-box">
                <div class="box-title"><i class="fas fa-wallet" style="color: #6F4E37;"></i> Payment Method</div>
                
                <label class="payment-option">
                    <input type="radio" name="payment_method" value="COD" class="radio-custom" checked>
                    <i class="fas fa-money-bill-wave" style="color: #4CAF50;"></i>
                    <span style="font-size: 13px; font-weight: 600;">Cash on Delivery (COD)</span>
                </label>

                <label class="payment-option">
                    <input type="radio" name="payment_method" value="QRIS" class="radio-custom">
                    <i class="fas fa-qrcode" style="color: #2196F3;"></i>
                    <span style="font-size: 13px; font-weight: 600;">QRIS (Scan)</span>
                </label>
            </div>

            <div style="height: 80px;"></div>

            <div class="detail-footer" style="padding: 20px;">
                <div style="width: 100%;">
                    <button type="submit" name="place_order" class="btn-primary" id="btnPlaceOrder" style="box-shadow: 0 5px 20px rgba(111, 78, 55, 0.4);">
                        Place Order - Rp <?= number_format($subtotal_produk + $ongkir, 0, ',', '.'); ?>
                    </button>
                </div>
            </div>

        </form>

    </div>

    <script>
        let grandTotal = <?= $subtotal_produk + $ongkir; ?>;
        let discount = 0;

        function applyVoucher() {
            const codeInput = document.getElementById('voucherCode');
            const code = codeInput.value.toUpperCase().trim();
            const msg = document.getElementById('voucherMsg');
            const discountRow = document.getElementById('discountRow');

            if (code === "HEMAT" || code === "DISKON") {
                discount = 10000;
                msg.style.color = "green";
                msg.innerText = "Yeay! Voucher berhasil dipasang. Hemat Rp 10.000";
                discountRow.style.display = "flex";
                document.getElementById('discountValue').innerText = "- Rp 10.000";
                updateTotal();
            } else if (code === "") {
                msg.style.color = "red"; msg.innerText = "Isi kode voucher dulu dong.";
            } else {
                discount = 0;
                msg.style.color = "red"; msg.innerText = "Yah, kode voucher tidak valid.";
                discountRow.style.display = "none";
                updateTotal();
            }
        }

        function updateTotal() {
            let finalPrice = grandTotal - discount;
            if (finalPrice < 0) finalPrice = 0;
            let formatted = 'Rp ' + finalPrice.toLocaleString('id-ID');
            document.getElementById('displayTotal').innerText = formatted;
            document.getElementById('btnPlaceOrder').innerText = "Place Order - " + formatted;
            document.getElementById('inputTotal').value = finalPrice;
        }
    </script>

</body>
</html>