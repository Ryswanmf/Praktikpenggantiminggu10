<?php
// File: koneksi.php
// Konfigurasi database
$host = "localhost";
$username = "root";
$password = "";
$database = "praktikum_db";

// Membuat koneksi ke database
$conn = mysqli_connect($host, $username, $password, $database);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

echo "Koneksi database berhasil!";
?>