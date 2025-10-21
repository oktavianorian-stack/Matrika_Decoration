<?php
header('Content-Type: application/json');
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitasi input dasar
    $nama   = htmlspecialchars(trim($_POST['nama'] ?? ''), ENT_QUOTES, 'UTF-8');
    $email  = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $subjek = htmlspecialchars(trim($_POST['subjek'] ?? ''), ENT_QUOTES, 'UTF-8');
    $pesan  = htmlspecialchars(trim($_POST['pesan'] ?? ''), ENT_QUOTES, 'UTF-8');

    // Validasi: Pastikan semua kolom diisi
    if (!$nama || !$email || !$subjek || !$pesan) {
        echo json_encode(["status" => "error", "message" => "⚠️ Semua kolom wajib diisi."]);
        exit;
    }

    // Validasi email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(["status" => "error", "message" => "❌ Email tidak valid."]);
        exit;
    }

    // Siapkan dan jalankan query insert (diubah ke tabel contact_messages)
    $stmt = $conn->prepare("INSERT INTO contact_messages (nama, email, subjek, pesan) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nama, $email, $subjek, $pesan);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "✅ Pesan berhasil dikirim!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "❌ Gagal menyimpan pesan."]);
    }

    $stmt->close();
    $conn->close();
}
?>