<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_kelola_stok"; // Nama Database

// Melakukan koneksi ke db
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$koneksi) {
    // Perbaikan: Gunakan mysqli_connect_error() bukan mysqli_error($koneksi)
    die("Gagal konek ke database: " . mysqli_connect_error());
}

// Set charset agar aman
mysqli_set_charset($koneksi, "utf8mb4");