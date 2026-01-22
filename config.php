<?php
// ============================
// KONFIGURASI DATABASE
// ============================

$host = "localhost";
$user = "root";
$pass = "";
$db   = "absensi_kampus";

// Koneksi ke MySQL
$conn = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$conn) {
    die("Koneksi database gagal!");
}

// Memulai session
session_start();
?>
