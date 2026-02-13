<?php
session_start();
include '../config/database.php';

if (isset($_POST['register'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // 1. Cek apakah email udah terdaftar?
    $check = mysqli_query($conn, "SELECT email FROM users WHERE email = '$email'");
    if (mysqli_num_rows($check) > 0) {
        $_SESSION['error'] = "Email sudah terdaftar, Bro! Coba login aja.";
        header("Location: ../auth/register.php");
        exit();
    }

    // 2. Acak password biar aman (Hashing)
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // 3. Masukin ke Database
    $query = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$hashed_password')";
    
    if (mysqli_query($conn, $query)) {
        $_SESSION['success'] = "Akun berhasil dibuat! Silakan login.";
        // Balikin ke halaman Login biar dia masukin ulang (UX standar)
        header("Location: ../auth/login.php");
    } else {
        $_SESSION['error'] = "Gagal daftar: " . mysqli_error($conn);
        header("Location: ../auth/register.php");
    }
} else {
    // Kalau coba buka file ini tanpa klik tombol register
    header("Location: ../auth/register.php");
}
?>