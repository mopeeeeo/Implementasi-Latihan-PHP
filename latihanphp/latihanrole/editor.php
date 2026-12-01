
<?php
require_once __DIR__ . "/cekseson.php";

// Memastikan hanya Admin dan Editor yang dapat mengakses
if (
    $_SESSION["role"] !== "admin" &&
    $_SESSION["role"] !== "editor"
) {
    http_response_code(403);
    exit("Akses ditolak! Halaman ini khusus Admin dan Editor.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Halaman Editor</title>
</head>
<body>

    <h2>Halaman Editor</h2>

    <p>Selamat datang di halaman pengelolaan konten.</p>

    <p>Role Anda:
        <?php echo htmlspecialchars($_SESSION["role"], ENT_QUOTES, "UTF-8"); ?>
    </p>

    <a href="home.php">Kembali ke Beranda</a>
    <br><br>
    <a href="logout.php">Logout</a>

</body>
</html>
