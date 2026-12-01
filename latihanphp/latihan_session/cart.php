
<?php
session_start();

// Data produk contoh
$produk = [
    1 => ["nama" => "Apel", "harga" => 5000],
    2 => ["nama" => "Jeruk", "harga" => 4000],
    3 => ["nama" => "Mangga", "harga" => 7000]
];

// Membuat keranjang jika belum tersedia
if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

// Menambahkan produk ke keranjang
if (isset($_POST["tambah"])) {
    $id = (int) $_POST["id"];
    $jumlah = (int) $_POST["jumlah"];

    if (isset($produk[$id]) && $jumlah > 0) {
        if (isset($_SESSION["cart"][$id])) {
            $_SESSION["cart"][$id] += $jumlah;
        } else {
            $_SESSION["cart"][$id] = $jumlah;
        }
    }
}

// Menghitung total harga
$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Keranjang Belanja</title>
</head>
<body>

    <h2>Keranjang Belanja</h2>

    <form method="POST">
        <label>Pilih Produk:</label>
        <select name="id">
            <?php foreach ($produk as $id => $item) { ?>
                <option value="<?php echo $id; ?>">
                    <?php echo $item["nama"]; ?>
                </option>
            <?php } ?>
        </select>

        <label>Jumlah:</label>
        <input type="number" name="jumlah" min="1" value="1">

        <button type="submit" name="tambah">
            Tambah ke Keranjang
        </button>
    </form>

    <h3>Isi Keranjang</h3>

    <table border="1" cellpadding="8">
        <tr>
            <th>Produk</th>
            <th>Jumlah</th>
            <th>Harga</th>
            <th>Subtotal</th>
        </tr>

        <?php foreach ($_SESSION["cart"] as $id => $jumlah) {
            $nama = $produk[$id]["nama"];
            $harga = $produk[$id]["harga"];
            $subtotal = $harga * $jumlah;
            $total += $subtotal;
        ?>
        <tr>
            <td><?php echo $nama; ?></td>
            <td><?php echo $jumlah; ?></td>
            <td>Rp<?php echo number_format($harga); ?></td>
            <td>Rp<?php echo number_format($subtotal); ?></td>
        </tr>
        <?php } ?>
    </table>

    <h3>Total: Rp<?php echo number_format($total); ?></h3>

</body>
</html>
