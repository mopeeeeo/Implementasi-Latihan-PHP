<?php
require_once __DIR__ . "/konek.php";
require_once __DIR__ . "/cekseson.php";

// Mengambil data sayuran dari database
$query = mysqli_query($conn, "SELECT * FROM sayuran ORDER BY id DESC");

if (!$query) {
    die("Gagal mengambil data sayuran: " . mysqli_error($conn));
}

$role = $_SESSION["role"];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Sayuran - VeggieStock</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f4;
            margin: 0;
            padding: 25px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h2 {
            color: #285E19;
        }

        .info {
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            padding: 9px 14px;
            background-color: #285E19;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background-color: #285E19;
            color: white;
        }

        .aksi a {
            margin-right: 8px;
        }

        .edit {
            color: #2563eb;
        }

        .hapus {
            color: #dc2626;
        }
        .aksi button {
            background: none;
            border: none;
            color: #dc2626;
            cursor: pointer;
            font-size: 14px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>VeggieStock - Manajemen Data Sayuran</h2>

    <div class="info">
        <p>Selamat datang, 
            <strong><?php echo htmlspecialchars($_SESSION["nama"]); ?></strong>
        </p>

        <p>Role:
            <strong><?php echo htmlspecialchars($role); ?></strong>
        </p>

        <a href="logout.php" class="btn">Logout</a>
        <a href="home.php" class="btn">Kembali ke Home</a>
    </div>

    <h3>Daftar Data Sayuran</h3>

    <?php if ($role === "admin" || $role === "editor") { ?>
        <a href="tambah.php" class="btn">+ Tambah Sayuran</a>
    <?php } ?>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Sayuran</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;

        if (mysqli_num_rows($query) > 0) {
            while ($data = mysqli_fetch_assoc($query)) {
        ?>

        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($data["nama_sayuran"]); ?></td>
            <td><?php echo htmlspecialchars($data["kategori"]); ?></td>
            <td>Rp <?php echo number_format($data["harga"], 0, ",", "."); ?></td>
            <td><?php echo htmlspecialchars((string)$data["stok"]); ?></td>

            <td class="aksi">
                <?php if ($role === "admin" || $role === "editor") { ?>
                    <a class="edit" href="edit.php?id=<?php echo $data["id"]; ?>">Edit</a>
                <?php } ?>

                <?php if ($role === "admin") { ?>
                   <form action="hapus.php" method="POST" style="display:inline;"
                        onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                        <input type="hidden" name="id"
                            value="<?php echo htmlspecialchars((string)$data["id"]); ?>">

                        <button type="submit" class="hapus">Hapus</button>
                    </form>
                    <?php } ?>

                <?php if ($role === "viewer") { ?>
                    <span>-</span>
                <?php } ?>
            </td>
        </tr>

        <?php
            }
        } else {
        ?>

        <tr>
            <td colspan="6" style="text-align:center;">
                Belum ada data sayuran.
            </td>
        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>
