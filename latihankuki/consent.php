
<?php
if (isset($_POST["setuju"])) {

    setcookie(
        "consent",
        "accepted",
        time() + (365 * 86400),
        "/"
    );

    header("Location: consent.php");
    exit;
}

$consent = $_COOKIE["consent"] ?? "";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cookie Consent</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <div class="nav">
        <div class="brand">NATURE SPACE.</div>
        <span>YOUR PRIVACY MATTERS</span>
    </div>

    <div class="card">

        <div class="welcome">
            <div class="emoji">🌱</div>

            <div class="eyebrow">A FRESH EXPERIENCE</div>

            <h1>Small Details, Better Experience.</h1>

            <p>
                Kami ingin memberikan pengalaman menjelajah
                website yang nyaman dan sesuai dengan preferensimu.
            </p>
        </div>

        <?php if ($consent == "accepted") { ?>

            <br>

            <p style="text-align:center; color:#477b4d;">
                ✓ Terima kasih! Persetujuan cookie telah disimpan.
            </p>

        <?php } ?>

    </div>

</div>

<?php if ($consent != "accepted") { ?>

    <div class="banner">

        <div>
            <strong>Persetujuan Cookie</strong>

            <p>
                Website ini menggunakan cookie untuk menyimpan
                preferensi dan memberikan pengalaman yang lebih baik.
                Dengan menekan setuju, kamu menyetujui penyimpanan cookie.
            </p>
        </div>

        <form method="POST">
            <button type="submit" name="setuju">
                Saya Setuju
            </button>
        </form>

    </div>

<?php } ?>

</body>
</html>
