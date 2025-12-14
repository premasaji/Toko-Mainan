<?php
// ...existing code...
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'] ?? '';
    $harga = $_POST['harga'] ?? 0;

    $stmt = $conn->prepare("INSERT INTO beli (nama_barang, harga) VALUES (?, ?)");
    $stmt->bind_param("sd", $nama, $harga); 

    if ($stmt->execute()) {
        header('Location: beli.php');
        exit;
    } else {
        die('Gagal menyimpan: ' . $stmt->error);
    }
}
?>
