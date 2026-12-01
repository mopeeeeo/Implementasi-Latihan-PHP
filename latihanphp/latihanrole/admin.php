
<?php
require_once __DIR__ . "/cekseson.php";

// Memastikan hanya Admin yang dapat mengakses
if ($_SESSION["role"] !== "admin") {
    http_response_code(403);
    exit("Akses ditolak! Halaman ini khusus Admin.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Halaman Admin</title>
</head>
<body>

    <h2>Halaman Admin</h2>

    <p>Selamat datang, Administrator!</p>

    <p>Anda memiliki akses sebagai Admin.</p>

    <a href="home.php">Kembali ke Beranda</a>
    <br><br>
    <a href="logout.php">Logout</a>

</body>
</html>
