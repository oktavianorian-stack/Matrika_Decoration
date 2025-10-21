<?php
header('Content-Type: application/json');
include 'db_connect.php';

// Atur agar output dikenali sebagai JSON
header('Content-Type: application/json');

$sql = "SELECT * FROM testimoni ORDER BY tanggal DESC";
$result = $conn->query($sql);

$testimoni = [];

if ($result && $result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    $testimoni[] = $row;
  }
}

// Keluarkan dalam format JSON
echo json_encode($testimoni, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);

$conn->close();
?>
