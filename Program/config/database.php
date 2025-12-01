<?php
$host = 'localhost';
$dbname = 'esport_tournament';
$user = 'root';
$pass = '';

try {
    // Membuat koneksi PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Menangani kesalahan koneksi
    die("Koneksi gagal: " . $e->getMessage());
}

