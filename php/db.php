<?php
// Pengaturan koneksi database
$host = 'localhost';
$dbname = 'todolist_app';
$username = 'root';
$password = ''; // Kosongkan jika tidak ada password

// Membuat koneksi
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    // Set mode error PDO ke exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Jika koneksi gagal, hentikan skrip dan tampilkan pesan error
    die("Koneksi database gagal: " . $e->getMessage());
}
?>