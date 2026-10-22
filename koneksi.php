<?php
$host = 'localhost';
$username = 'root';
$password = ''; // Sesuaikan jika MySQL Anda memakai password.
$dbname = 'db_akademik_mhs';

$conn = mysqli_connect($host, $username, $password, $dbname);

if (!$conn) {
    die('Koneksi database gagal: ' . htmlspecialchars(mysqli_connect_error(), ENT_QUOTES, 'UTF-8'));
}

mysqli_set_charset($conn, 'utf8mb4');
?>
