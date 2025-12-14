<!DOCTYPE html>
<html>
<head>
    <title>Pembayaran</title>
</head>
<style>
    body { font-family: Arial; background: linear-gradient( #5154f5ff, #f05454ff); padding: 20px; }
    .navbar { background: #056964ff; color: white; padding: 15px; text-align: center; }
    .container { width: 500px; background: white; padding: 20px; margin: auto; border-radius: 10px; box-shadow: 0 0 10px #aaa; }
    input[type="file"] { width: 100%; margin-bottom: 12px; padding: 10px; border-radius: 5px; border: 1px solid #aaa; }
    button { width: 100%; padding: 12px; background: #28a745; border: none; color: white; border-radius: 5px; font-size: 16px; }
    button:hover { background: #218838; }
</style>
<body>
    

<div class="navbar">
    <h2>TOKO SENO</h2>
</div>

<div class="container">
    <h2>Pembayaran Transfer Bank</h2>

    <p>Silahkan transfer ke:</p>
    <p><b>Bank BSI </b>7293451596 - RECHAN RIZKY SAPUTRA</p>
    <p>Biaya ongkir 10.000 (HANYA MELAYANI AREA KOTA BLITAR)</p>

    <form action="proses_pembayaran.php" method="POST" enctype="multipart/form-data">
        <p>Upload Bukti Transfer:</p>
        <input type="file" name="bukti" required>
        <br><br>
        <button type="submit"> <a href= "proses_pembayaran.php"></a>Bayar</button>
    </form>
</div>

</body>
</html>
