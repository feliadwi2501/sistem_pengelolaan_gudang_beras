<?php
$host    = 'localhost';
$db      = 'db_gudang';
$user    = 'root';
$pass    = 'felia123';

$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset('utf8mb4');

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
