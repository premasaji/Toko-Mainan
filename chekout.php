<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <style>
        body { font-family: Arial; background: #f2f2f2; padding: 20px; }
        .box { width: 400px; background: white; padding: 20px; margin: auto; border-radius: 10px; box-shadow: 0 0 10px #aaa; }
        input, select, textarea { width: 100%; margin-bottom: 12px; padding: 10px; border-radius: 5px; border: 1px solid #aaa; }
        button { width: 100%; padding: 12px; background: #28a745; border: none; color: white; border-radius: 5px; font-size: 16px; }
        button:hover { background: #218838; }
        button a { color: white; text-decoration: none; display: block; }
    </style>
</head>
<body>

<div class="box">
    <h2>Checkout</h2>
    <form id="checkoutForm">

        <label>Nama Lengkap</label>
        <input type="text" name="nama" required>

        <label>Umur</label>
        <input type="number" name="umur" required>

        <label>Jenis Kelamin</label>
        <select name="jk" required>
            <option value="">-- Pilih --</option>
            <option>Laki-laki</option>
            <option>Perempuan</option>
        </select>

        <label>Alamat</label>
        <textarea name="alamat" required></textarea>

        <label>Pilih Pembayaran</label>
        <select name="pembayaran" required>
            <option value="">-- Pilih --</option>
            <option>Transfer Bank</option>
            <option>COD</option>
            <option>OVO</option>
            <option>Dana</option>
        </select>

        <label>No WA</label>
        <input type="number" name="nowa" required>

        <label>Total Harga</label>
        <input type="number" name="total" required>

        <button type="submit"> <a href="pembayaran.php"> Bayar Sekarang</a></button>
    </form>
</div>


</body>
</html>
