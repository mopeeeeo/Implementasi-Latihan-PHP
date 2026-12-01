
<?php
$tema = $_COOKIE["tema"] ?? "terang";

if (!in_array($tema, ["terang", "gelap"])) {
    $tema = "terang";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Nature Space</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="<?php echo $tema == 'gelap' ? 'dark' : ''; ?>">

<div class="container">

    <div class="nav">
        <div class="brand">NATURE SPACE.</div>
        <a href="tema.php">⚙ Pengaturan Tema</a>
    </div>

    <div class="welcome">
        <div class="emoji">🌿</div>

        <div class="eyebrow">A LITTLE SPACE FOR YOU</div>

        <h1>Find Your Own Comfort.</h1>

        <p>
            Selamat datang di ruang personalmu.
            Nikmati pengalaman website dengan tampilan
            sesuai preferensimu.
        </p>

        <br>

        <p>
            Tema aktif:
            <strong><?php echo htmlspecialchars($tema); ?></strong>
        </p>
    </div>

</div>

</body>
</html>
