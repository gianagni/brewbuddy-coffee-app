<?php
session_start();
include '../config/database.php';

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // 1. Cari user berdasarkan email
    $query = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);

        // 2. Cek password (Hash Verification)
        if (password_verify($password, $user['password'])) {
            // LOGIN SUKSES!
            
            // Simpan data penting di sesi
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];

            // Lempar ke Halaman Utama (Home)
            header("Location: ../home.php");
            exit();
        } else {
            $_SESSION['error'] = "Password salah, Bro!";
            header("Location: ../auth/login.php");
            exit();
        }
    } else {
        $_SESSION['error'] = "Email nggak ditemukan. Daftar dulu gih!";
        header("Location: ../auth/login.php");
        exit();
    }
} else {
    header("Location: ../auth/login.php");
}
?>