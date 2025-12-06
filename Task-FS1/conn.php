<?php
require 'vendor/autoload.php';

// Meload file .env
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

$db_host = $_ENV['DB_HOST'] ?? null;
$db_port = $_ENV['DB_PORT'] ?? null;
$db_name = $_ENV['DB_DATABASE'] ?? null;
$db_user = $_ENV['DB_USERNAME'] ?? null;
$db_pass = $_ENV['DB_PASSWORD'] ?? null;

if (!$db_host || !$db_port || !$db_name || !$db_user || !$db_pass) {
    die("Kesalahan: Variabel konfigurasi database tidak ditemukan di file .env");
}

// Membuat string koneksi
$dsn = "pgsql:host=$db_host;port=$db_port;dbname=$db_name";

try {
    $pdo = new PDO($dsn, $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Koneksi gagal: " . $e->getMessage();
    die();
}
?>