<?php
// Konfigurasi Database
$host = "localhost";
$username = "root";     // Ganti dengan username database-mu
$password = "";         // Ganti dengan password database-mu
$dbname = "db_inventaris_gudang"; // Ganti dengan nama database-mu

// Membuat Koneksi
$conn = new mysqli($host, $username, $password, $dbname);

// Cek Koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
// echo "Koneksi database berhasil!"; 
?>