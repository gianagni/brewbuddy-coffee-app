<?php
session_start();
include '../config/database.php';

// Pastikan ada ID yang dikirim
if (isset($_GET['id'])) {
    $cart_id = $_GET['id'];
    $user_id = $_SESSION['user_id'];

    // Hapus data dari tabel cart
    // (Kita pake AND user_id biar orang ga bisa hapus keranjang orang lain iseng-iseng)
    $query = "DELETE FROM cart WHERE id = '$cart_id' AND user_id = '$user_id'";

    if (mysqli_query($conn, $query)) {
        // Sukses hapus, balik ke Cart
        header("Location: ../cart.php");
    } else {
        echo "Gagal menghapus: " . mysqli_error($conn);
    }
} else {
    header("Location: ../cart.php");
}
?>