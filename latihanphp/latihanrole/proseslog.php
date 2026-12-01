
<?php
require_once __DIR__ . "/konek.php";

// Memastikan request menggunakan POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit;
}

// Memeriksa token CSRF
if (
    !isset($_POST["csrf_token"]) ||
    !isset($_SESSION["csrf_token"]) ||
    !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
) {
    die("Permintaan tidak valid!");
}

// Mengambil input pengguna
$username = $_POST["username"] ?? "";
$password = $_POST["password"] ?? "";

// Menyiapkan query database
$sql = "SELECT * FROM users WHERE username = ?";
$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    error_log(mysqli_error($conn));
    die("Terjadi kesalahan sistem.");
}

mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

// Memeriksa username dan password
if ($user && password_verify($password, $user["password"])) {

    session_regenerate_id(true);

    unset($_SESSION["csrf_token"]);

    $_SESSION["last_activity"] = time();

    $_SESSION["user_agent_hash"] = hash(
        'sha256',
        $_SERVER['HTTP_USER_AGENT'] ?? ''
    );

    $_SESSION["username"] = $user["username"];
    $_SESSION["nama"] = $user["nama"];
    $_SESSION["role"] = $user["role"];

    // Menghitung jumlah login menggunakan cookie
    $jumlahLogin = isset($_COOKIE["login_counter"])
        ? (int) $_COOKIE["login_counter"]
        : 0;

    $jumlahLogin++;

    setcookie("login_counter", $jumlahLogin, [
        "expires" => time() + (30 * 24 * 60 * 60),
        "path" => "/",
        "httponly" => true,
        "samesite" => "Lax"
    ]);
    header("Location: home.php");
    exit;

} else {
    echo "Username atau password salah!";
    echo "<br><a href='login.php'>Kembali ke Login</a>";
}

mysqli_stmt_close($stmt);
?>
