
<?php
require_once __DIR__ . "/cekseson.php";
require_once __DIR__ . "/konek.php";

// Memeriksa hak akses Admin
if ($_SESSION["role"] !== "admin") {
    http_response_code(403);
    die("Akses ditolak! Hanya Admin yang boleh menghapus data.");
}

// Memastikan permintaan menggunakan POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// Mengambil ID data
$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    die("ID data tidak valid.");
}

// Menghapus data menggunakan prepared statement
$sql = "DELETE FROM sayuran WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: index.php");
    exit;
} else {
    die("Gagal menghapus data sayuran.");
}
?>
