<?php
// Sesuaikan konfigurasi ini dengan MySQL lokal atau hosting kamu.
$host = "localhost";
$username = "root";
$password = "";
$database = "jellito_db";

$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error) {
    http_response_code(500);
    die("Koneksi database gagal. Periksa konfigurasi pada config/database.php.");
}
$conn->set_charset("utf8mb4");
?>
