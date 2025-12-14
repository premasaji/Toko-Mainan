<?php
include 'db.php';
// cek upload sederhana
if (!isset($_FILES['bukti']) || $_FILES['bukti']['error'] !== UPLOAD_ERR_OK) {
    die('Tidak ada file atau terjadi error upload.');
}
$uploadDir = __DIR__ . DIRECTORY_SEPARATOR . 'BUKTI';
if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
    die('Gagal membuat direktori upload.');
}
$orig = basename($_FILES['bukti']['name']);
$safe = preg_replace('/[^A-Za-z0-9._-]/', '_', $orig);
$filename = time() . '_' . $safe;
$target = $uploadDir . DIRECTORY_SEPARATOR . $filename;
$relativePath = 'BUKTI/' . $filename;

if (!move_uploaded_file($_FILES['bukti']['tmp_name'], $target)) {
    die('Gagal upload bukti!');
}

// sesuaikan nama kolom sesuai struktur tabel Anda:
// contoh kolom: nama_pembayar, jumlah, bukti_path
$nama = $_POST['nama'] ?? null;
$jumlah = isset($_POST['jumlah']) ? (float)$_POST['jumlah'] : 0;

$stmt = $conn->prepare("INSERT INTO pembayaran (nama_pembayar, jumlah, bukti_path) VALUES (?, ?, ?)");
$stmt->bind_param("sds", $nama, $jumlah, $relativePath);

if ($stmt->execute()) {
  //  header('Location: beli.php');
   // exit;
} else {
    // hapus file jika gagal simpan
    if (file_exists($target)) @unlink($target);
    die('Gagal menyimpan pembayaran: ' . $stmt->error);
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Pembayaran Sukses</title>
    <style>
        body {
            font-family: Arial;
            background: #f7f7f7;
            text-align: center;
            padding-top: 50px;
        }

        .box {
            background: white;
            width: 420px;
            margin: auto;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
        }

        .ceklist {
            font-size: 80px;
            color: #28a745;
        }

        h2 {
            color: #28a745;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 20px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        a:hover {
            background: #0056b3;
        }
    </style>
</head>

<body>

    <div class="box">
        <div class="ceklist">✔</div>
        <h2>Pembayaran Berhasil!</h2>
        <p>Bukti transfer berhasil diupload.</p>
        <p><b>Pesanan Anda sedang diproses.</b></p>

        <a href="index.html">Kembali ke Menu Utama</a>
    </div>

</body>

</html>