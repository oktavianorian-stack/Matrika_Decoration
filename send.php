<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $nama = $_POST['nama'];
  $rating = $_POST['rating'];
  $pesan = $_POST['pesan'];

  $stmt = $conn->prepare("INSERT INTO testimoni (nama, rating, pesan) VALUES (?, ?, ?)");
  $stmt->bind_param("sss", $nama, $rating, $pesan);

  if ($stmt->execute()) {
    echo "success";
  } else {
    echo "error";
  }

  $stmt->close();
  $conn->close();
}
?>
