
<?php
if (isset($_POST["tema"])) {
    $tema = $_POST["tema"];

    if (in_array($tema, ["terang", "gelap"])) {
        setcookie("tema", $tema, time() + (30 * 86400), "/");
    }

    header("Location: tema.php");
    exit;
}

if (isset($_POST["reset"])) {
    setcookie("tema", "", time() - 3600, "/");

    header("Location: tema.php");
    exit;
}

$tema = $_COOKIE["tema"] ?? "terang";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Theme Studio</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="<?php echo $tema == 'gelap' ? 'dark' : ''; ?>">

<div class="container">
    <div class="nav">
        <div class="brand">NATURE SPACE.</div>
        <a href="halaman.php">Lihat Website ↗</a>
    </div>

    <div class="card">
        <div class="eyebrow">PERSONALIZATION</div>

        <h1>Atur Suasana Website</h1>

        <p class="description">
            Pilih tampilan yang paling nyaman untuk menemani
            aktivitasmu. Preferensimu akan disimpan selama 30 hari.
        </p>

        <form method="POST">

            <div class="theme-options">

                <label class="theme-option">
                    <input type="radio" name="tema"
                        value="terang"
                        <?php if ($tema == "terang") echo "checked"; ?>>

                    <strong>Light Mode</strong>
                    <span>☀️</span>
                    <small>Tampilan cerah dan bersih.</small>
                </label>

                <label class="theme-option">
                    <input type="radio" name="tema"
                        value="gelap"
                        <?php if ($tema == "gelap") echo "checked"; ?>>

                    <strong>Dark Mode</strong>
                    <span>🌙</span>
                    <small>Tampilan gelap dan nyaman.</small>
                </label>

            </div>

            <button type="submit">Simpan Preferensi</button>
        </form>

        <br><br>

        <form method="POST">
            <button type="submit" name="reset" class="btn-reset">
                Reset Tema
            </button>
        </form>

    </div>
</div>

</body>
</html>
