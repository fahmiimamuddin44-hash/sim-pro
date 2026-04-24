<?php
// config/database.php
$host = "localhost";
$user = "root";       // Default XAMPP
$pass = "";           // Kosongkan jika default XAMPP
$db   = "db_simpro";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi Database Gagal: " . mysqli_connect_error());
}

// Set zona waktu agar log transaksi sesuai dengan jam lokal
date_default_timezone_set('Asia/Jakarta');
?>