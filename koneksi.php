<?php
$conn = mysqli_connect("localhost", "root", "", "kidtoys_store");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
