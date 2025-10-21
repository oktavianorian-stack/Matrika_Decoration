<?php
header('Content-Type: application/json');

// Include koneksi
include 'db_connect.php';

// Query ambil data dari tabel jumlah_customer
$sql = "SELECT tahun, jumlah FROM jumlah_customer ORDER BY tahun ASC";
$result = $conn->query($sql);

$years = [];
$customers = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $years[] = $row['tahun'];
        $customers[] = $row['jumlah'];
    }
}

// Kirim data dalam format JSON
echo json_encode([
    "years" => $years,
    "customers" => $customers
]);

$conn->close();
?>
