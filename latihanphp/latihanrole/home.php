
<?php
require_once "cekseson.php";
require "konek.php";

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Beranda</title>
</head>
<body>

    <h2>Selamat Datang, <?php echo htmlspecialchars($_SESSION["nama"]); ?>!</h2>

    <p>Username: <?php echo htmlspecialchars($_SESSION["username"]); ?></p>

    <p>Role: <?php echo htmlspecialchars($_SESSION["role"]); ?></p>
    <?php
    $jumlahLogin = isset($_COOKIE["login_counter"])
        ? (int) $_COOKIE["login_counter"]
        : 0;
    ?>

    <p>Jumlah Login:
        <?php echo htmlspecialchars((string) $jumlahLogin); ?> kali
    </p>

    <h3>Beranda Sistem</h3>

    <?php if ($_SESSION["role"] == "admin") { ?>
        <a href="admin.php">Halaman Admin</a>
        <br><br>
        <a href="editor.php">Halaman Editor</a>
        <a href="index.php">Manajemen Data Sayuran</a

    <?php } elseif ($_SESSION["role"] == "editor") { ?>
        <a href="editor.php">Halaman Editor</a>
        
    <?php } ?>

    <br><br>
    <a href="logout.php">Logout</a>

</body>
</html>
