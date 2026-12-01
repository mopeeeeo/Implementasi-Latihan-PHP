
<?php
require_once __DIR__ . "/cekseson.php";
require_once __DIR__ . "/konek.php";

// Memeriksa hak akses Admin dan Editor
if ($_SESSION["role"] !== "admin" && $_SESSION["role"] !== "editor") {
    http_response_code(403);
    die("Akses ditolak! Anda tidak memiliki izin mengedit data.");
}

// Mengambil ID dari URL
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    die("ID data tidak valid.");
}

// Mengambil data sayuran berdasarkan ID
$sql = "SELECT * FROM sayuran WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data sayuran tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Sayuran - VeggieStock</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f4;
            padding: 25px;
        }

        .container {
            max-width: 500px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h2 {
            color: #285E19;
        }

        label {
            display: block;
            margin-top: 15px;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            box-sizing: border-box;
        }

        button {
            background-color: #285E19;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            margin-top: 20px;
            cursor: pointer;
        }

        a {
            color: #285E19;
            text-decoration: none;
            margin-left: 10px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Edit Data Sayuran</h2>

    <form action="proses_edit.php" method="POST">

        <input type="hidden" name="id"
               value="<?php echo htmlspecialchars((string)$data["id"]); ?>">

        <label>Nama Sayuran</label>
        <input type="text" name="nama_sayuran"
               value="<?php echo htmlspecialchars($data["nama_sayuran"]); ?>"
               required>

        <label>Kategori</label>
        <select name="kategori" required>
            <option value="Daun" <?php echo $data["kategori"] === "Daun" ? "selected" : ""; ?>>
                Sayuran Daun
            </option>

            <option value="Buah" <?php echo $data["kategori"] === "Buah" ? "selected" : ""; ?>>
                Sayuran Buah
            </option>

            <option value="Umbi" <?php echo $data["kategori"] === "Umbi" ? "selected" : ""; ?>>
                Sayuran Umbi
            </option>
        </select>

        <label>Harga per Kg</label>
        <input type="number" name="harga"
               value="<?php echo htmlspecialchars((string)$data["harga"]); ?>"
               min="0" step="0.01" required>

        <label>Stok</label>
        <input type="number" name="stok"
               value="<?php echo htmlspecialchars((string)$data["stok"]); ?>"
               min="0" required>

        <button type="submit">Simpan Perubahan</button>
        <a href="index.php">Kembali</a>

    </form>

</div>

</body>
</html>
