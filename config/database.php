<?php
$host = 'localhost';
$db   = 'db_brewbuddy';
$user = 'root';
$pass = ''; // Sesuaikan kalau ada password

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>