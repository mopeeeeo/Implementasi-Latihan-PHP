
<?php
require_once __DIR__ . "/cekseson.php";

// Hanya Admin dan Editor yang boleh mengakses
if ($_SESSION["role"] !== "admin" && $_SESSION["role"] !== "editor") {
    http_response_code(403);
    die("Akses ditolak! Anda tidak memiliki izin menambah data.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Sayuran - VeggieStock</title>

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

    <h2>Tambah Data Sayuran</h2>

    <form action="proses_tambah.php" method="POST">

        <label>Nama Sayuran</label>
        <input type="text" name="nama_sayuran" required>

        <label>Kategori</label>
        <select name="kategori" required>
            <option value="">-- Pilih Kategori --</option>
            <option value="Daun">Sayuran Daun</option>
            <option value="Buah">Sayuran Buah</option>
            <option value="Umbi">Sayuran Umbi</option>
        </select>

        <label>Harga per Kg</label>
        <input type="number" name="harga" min="0" step="0.01" required>

        <label>Stok</label>
        <input type="number" name="stok" min="0" required>

        <button type="submit">Simpan Data</button>
        <a href="index.php">Kembali</a>

    </form>

</div>

</body>
</html>
