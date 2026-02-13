<?php
session_start();
include '../config/database.php';

if (!isset($_SESSION['user_id'])) { header("Location: ../auth/login.php"); exit(); }

if (isset($_POST['place_order'])) {
    $user_id = $_SESSION['user_id'];
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $payment_method = $_POST['payment_method'];
    $total_amount = $_POST['total_amount'];

    // 1. Simpan Data Order Utama
    $query_order = "INSERT INTO orders (user_id, total_amount, address, payment_method, status) 
                    VALUES ('$user_id', '$total_amount', '$address', '$payment_method', 'Pending')";
    
    if (mysqli_query($conn, $query_order)) {
        // Ambil ID Order yang barusan dibuat
        $order_id = mysqli_insert_id($conn);

        // 2. Ambil Barang dari Keranjang
        $cart_query = "SELECT * FROM cart WHERE user_id = '$user_id'";
        $cart_result = mysqli_query($conn, $cart_query);

        // 3. Pindahin Barang ke Order Details
        while ($item = mysqli_fetch_assoc($cart_result)) {
            $product_id = $item['product_id'];
            $qty = $item['quantity'];
            
            // Ambil harga saat ini dari tabel produk
            $prod_query = mysqli_query($conn, "SELECT harga FROM products WHERE id = '$product_id'");
            $prod_data = mysqli_fetch_assoc($prod_query);
            $price = $prod_data['harga'];

            // Insert ke detail
            mysqli_query($conn, "INSERT INTO order_details (order_id, product_id, quantity, price) 
                                 VALUES ('$order_id', '$product_id', '$qty', '$price')");
        }

        // 4. Kosongin Keranjang User
        mysqli_query($conn, "DELETE FROM cart WHERE user_id = '$user_id'");

        // 5. Lempar ke Halaman Riwayat Order
        header("Location: ../orders.php?status=success");
    } else {
        echo "Gagal membuat pesanan: " . mysqli_error($conn);
    }
} else {
    header("Location: ../checkout.php");
}
?>