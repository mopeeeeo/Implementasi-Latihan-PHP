
<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Flash Message</title>
</head>
<body>

    <h2>Pesan Login</h2>

    <?php
    if (isset($_SESSION["flash"])) {
        echo "<p style='color:red;'>";
        echo htmlspecialchars($_SESSION["flash"]);
        echo "</p>";

        // Menghapus pesan setelah ditampilkan
        unset($_SESSION["flash"]);
    } else {
        echo "<p>Tidak ada pesan.</p>";
    }
    ?>

    <a href="login.php">Kembali ke Login</a>

</body>
</html>
