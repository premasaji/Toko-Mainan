<?php
include "db.php";

// Ambil data
$data = mysqli_query($conn, "SELECT * FROM beli");

$total = 0;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Keranjang Belanja</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 20px;
        }
        .struk-box {
            width: 420px;
            background: white;
            margin: auto;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 0 12px rgba(0,0,0,0.2);
        }
        h2 {
            text-align: center;
            margin-bottom: 5px;
        }
        .info {
            text-align: center;
            margin-bottom: 15px;
            color: #555;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table th, table td {
            border-bottom: 1px solid #ccc;
            padding: 8px;
        }
        table th {
            background: #eee;
        }
        .delete-btn {
            background: red;
            color: white;
            padding: 4px 8px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 12px;
        }
        .total {
            font-size: 18px;
            text-align: right;
            margin-top: 12px;
            font-weight: bold;
        }
        .btn-group {
            margin-top: 20px;
            text-align: center;
        }
        .btn {
            padding: 10px 18px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin: 5px;
            font-size: 15px;
        }
        .btn-pay {
            background: #4CAF50;
            color: white;
        }
        .btn-cancel {
            background: #e53935;
            color: white;
        }
        .btn-home {
            background: #2196F3;
            color: white;
        }
    </style>
</head>

<body>
<div class="struk-box">

    <h2>TOKO SENO</h2>
    <div class="info">Tanggal: <?= date("d-m-Y H:i"); ?></div>

    <table>
        <tr>
            <th>Nama Barang</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($data)) { 
            $total += $row['harga'];
        ?>
        <tr>
            <td><?= $row['nama_barang']; ?></td>
            <td>Rp <?= number_format($row['harga'], 0, ",", "."); ?></td>
            <td>
                <a class="delete-btn" href="hapus.php?id=<?= $row['id']; ?>"
                   onclick="return confirm('Hapus barang ini dari keranjang?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>

    <div class="total">Total: Rp <?= number_format($total, 0, ",", "."); ?></div>

    <div class="btn-group">
        <a href="chekout.php">
            <button class="btn btn-pay">Pembayaran</button>
        </a>

        <a href="index.html">
            <button class="btn btn-home"> kembali </button>
        </a>
    </div>

</div>
</body>
</html>
