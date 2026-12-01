
<?php
require "konek.php";

if (isset($_SESSION["username"])) {
    header("Location: home.php");
    exit;
}

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

if (isset($_SESSION["pesan"])) {
    echo "<p>" . htmlspecialchars($_SESSION["pesan"]) . "</p>";
    unset($_SESSION["pesan"]);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Sistem</title>
</head>
<body>

    <h2>Login Pengguna</h2>

    <form action="proseslog.php" method="POST">

        <input type="hidden" name="csrf_token"
               value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">

        <label>Username:</label><br>
        <input type="text" name="username" required>
        <br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required>
        <br><br>

        <button type="submit">Login</button>

    </form>

</body>
</html>
