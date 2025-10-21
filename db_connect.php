<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "user20236026";

$conn = new mysqli($host, $user, $pass, $db);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
