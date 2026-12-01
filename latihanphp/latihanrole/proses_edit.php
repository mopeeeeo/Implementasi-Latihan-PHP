
<?php
require_once __DIR__ . "/cekseson.php";
require_once __DIR__ . "/konek.php";

// Memeriksa hak akses Admin dan Editor
if ($_SESSION["role"] !== "admin" && $_SESSION["role"] !== "editor") {
    http_response_code(403);
    die("Akses ditolak! Anda tidak memiliki izin mengedit data.");
}

// Memastikan data dikirim melalui POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// Mengambil data dari form
$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
$nama = trim($_POST["nama_sayuran"] ?? "");
$kategori = $_POST["kategori"] ?? "";
$harga = $_POST["harga"] ?? "";
$stok = $_POST["stok"] ?? "";

// Validasi data
$kategoriValid = ["Daun", "Buah", "Umbi"];

if (
    !$id || $id <= 0 ||
    $nama === "" ||
    !in_array($kategori, $kategoriValid, true) ||
    !is_numeric($harga) ||
    $harga < 0 ||
    filter_var($stok, FILTER_VALIDATE_INT) === false ||
    $stok < 0
) {
    die("Data tidak valid. Silakan periksa kembali isian.");
}

// Memperbarui data menggunakan prepared statement
$sql = "UPDATE sayuran
        SET nama_sayuran = ?, kategori = ?, harga = ?, stok = ?
        WHERE id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "ssdii",
    $nama,
    $kategori,
    $harga,
    $stok,
    $id
);

if (mysqli_stmt_execute($stmt)) {
    header("Location: index.php");
    exit;
} else {
    die("Gagal memperbarui data sayuran.");
}
?>
