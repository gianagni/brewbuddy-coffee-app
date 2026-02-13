<?php
session_start();
include '../config/database.php';

// Cek Login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

if (isset($_POST['add_to_cart'])) {
    $user_id = $_SESSION['user_id'];
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];

    // 1. Cek apakah produk ini UDAH ADA di keranjang user?
    $check_cart = mysqli_query($conn, "SELECT * FROM cart WHERE user_id = '$user_id' AND product_id = '$product_id'");

    if (mysqli_num_rows($check_cart) > 0) {
        // BARANG UDAH ADA -> UPDATE JUMLAHNYA AJA
        $item = mysqli_fetch_assoc($check_cart);
        $new_qty = $item['quantity'] + $quantity;
        
        $query = "UPDATE cart SET quantity = '$new_qty' WHERE id = '{$item['id']}'";
    } else {
        // BARANG BARU -> MASUKIN KE CART
        $query = "INSERT INTO cart (user_id, product_id, quantity) VALUES ('$user_id', '$product_id', '$quantity')";
    }

    // Eksekusi Query
    if (mysqli_query($conn, $query)) {
        // Kalau sukses, lempar ke halaman Cart
        header("Location: ../cart.php");
    } else {
        echo "Gagal masukin keranjang: " . mysqli_error($conn);
    }
} else {
    header("Location: ../home.php");
}
?>