<?php
session_start();
include '../config/database.php';

if (!isset($_SESSION['user_id'])) { header("Location: ../auth/login.php"); exit(); }

if (isset($_POST['update_profile'])) {
    $user_id = $_SESSION['user_id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    
    // Update data dasar
    $query = "UPDATE users SET name='$name', email='$email', phone='$phone' WHERE id='$user_id'";
    
    // Kalau Password Diisi, Update juga
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $query = "UPDATE users SET name='$name', email='$email', phone='$phone', password='$password' WHERE id='$user_id'";
    }

    if (mysqli_query($conn, $query)) {
        $_SESSION['user_name'] = $name; // Update sesi nama
        echo "<script>alert('Profil berhasil diupdate!'); window.location='../profile.php';</script>";
    } else {
        echo "<script>alert('Gagal update: " . mysqli_error($conn) . "'); window.location='../profile_edit.php';</script>";
    }
} else {
    header("Location: ../profile_edit.php");
}
?>