<?php
// ...existing code...
// Konfigurasi database
$DB_HOST = '127.0.0.1'; // gunakan 127.0.0.1 untuk memastikan koneksi TCP
$DB_PORT = 3306;
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'kidtoys_store';
// ...existing code...
// Gunakan hanya error & strict, jangan ubah peringatan menjadi exception
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME, $DB_PORT);
    // opsional: set charset
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    // Pesan singkat yang membantu debugging tanpa menampilkan password
    http_response_code(500);
    die('Gagal koneksi ke database. Pastikan MySQL (XAMPP) berjalan, host/port benar, dan kredensial sesuai. Detail: ' . $e->getMessage());
}

// Jika ingin langsung redirect setelah koneksi berhasil, set true dan atur nama file tujuan
$autoRedirect = false; // ubah ke true jika ingin redirect otomatis
$redirectTo = 'halaman_lain.php'; // ubah sesuai nama file tujuan

if ($autoRedirect && php_sapi_name() !== 'cli' && !headers_sent()) {
    header('Location: ' . $redirectTo);
    exit;
}
?>