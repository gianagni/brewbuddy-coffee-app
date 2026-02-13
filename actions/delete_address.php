<?php
session_start();
include '../config/database.php';

if (isset($_GET['id']) && isset($_SESSION['user_id'])) {
    $id = $_GET['id'];
    $user_id = $_SESSION['user_id'];

    // Hapus alamat
    $query = "DELETE FROM user_addresses WHERE id = '$id' AND user_id = '$user_id'";
    
    if (mysqli_query($conn, $query)) {
        header("Location: ../profile_address.php");
    } else {
        echo "Gagal menghapus.";
    }
} else {
    header("Location: ../profile_address.php");
}
?>