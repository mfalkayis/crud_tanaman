<?php
// Konfigurasi database
$host = 'localhost';
$dbname = 'db_tanamanhias'; // Sesuaikan dengan nama database Anda
$user = 'root';
$pass = ''; // Kosongkan jika tidak ada password (default XAMPP)

// Data Source Name (DSN)
$dsn = "mysql:host=$host;dbname=$dbname;charset=UTF8";

try {
    // 1. Membuat koneksi PDO
    $pdo = new PDO($dsn, $user, $pass);
    
    // 2. Mengatur mode error PDO ke exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // 3. Mengatur mode fetch default
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    // 4. Menangkap error jika koneksi gagal
    echo "Koneksi gagal: " . $e->getMessage();
    die(); // Hentikan skrip
}
?>