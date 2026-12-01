
<?php
if (isset($_POST["simpan"])) {

    $nama = trim($_POST["nama"]);

    if ($nama != "") {
        setcookie(
            "nama_pengunjung",
            $nama,
            time() + (30 * 86400),
            "/"
        );

        header("Location: pengunjung.php");
        exit;
    }
}

$nama = $_COOKIE["nama_pengunjung"] ?? "";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Welcome Back</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <div class="nav">
        <div class="brand">NATURE SPACE.</div>
        <span>PERSONAL PAGE</span>
    </div>

    <div class="card">

        <div class="welcome">

            <div class="emoji">🌼</div>

            <?php if ($nama != "") { ?>

                <div class="eyebrow">WELCOME BACK</div>

                <h1>
                    Selamat datang kembali,
                    <?php echo htmlspecialchars($nama); ?>!
                </h1>

                <p>Senang melihatmu kembali mengunjungi website kami.</p>

            <?php } else { ?>

                <div class="eyebrow">NICE TO MEET YOU</div>

                <h1>Siapa namamu?</h1>

                <p>
                    Kenalan dulu, agar kami bisa menyapamu
                    ketika kamu berkunjung kembali.
                </p>

                <form method="POST">

                    <input type="text" name="nama"
                        placeholder="Masukkan nama kamu..."
                        required>

                    <button type="submit" name="simpan">
                        Simpan Nama
                    </button>

                </form>

            <?php } ?>

        </div>

    </div>

</div>

</body>
</html>
