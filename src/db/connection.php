<?php
$env = parse_ini_file(__DIR__ . '/../../.env');
if (!$env) {
    die("File .env tidak ditemukan! Silakan buat file .env di root proyek.");
}

$conn = new mysqli(
    $env['DB_HOST'],
    $env['DB_USER'],
    $env['DB_PASS'],
    $env['DB_NAME']
);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
