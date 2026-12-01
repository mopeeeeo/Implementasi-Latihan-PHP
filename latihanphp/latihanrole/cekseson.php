
<?php
require_once __DIR__ . "/konek.php";

// Fungsi untuk mengakhiri session
function paksaLogout() {
    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            "",
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }

    session_destroy();

    header("Location: login.php");
    exit;
}

// Pastikan pengguna sudah login
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit;
}

// Periksa idle timeout 2 menit
if (
    isset($_SESSION["last_activity"]) &&
    (time() - $_SESSION["last_activity"]) > 120
) {
    $_SESSION["pesan"] = "Sesi Anda berakhir";

    // Simpan pesan sementara sebelum session dihancurkan
    $pesan = $_SESSION["pesan"];

    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            "",
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }

    session_destroy();

    session_start();
    $_SESSION["pesan"] = $pesan;

    header("Location: login.php");
    exit;
}

// Periksa fingerprint User-Agent
$userAgentHash = hash(
    'sha256',
    $_SERVER["HTTP_USER_AGENT"] ?? ''
);

if (
    !isset($_SESSION["user_agent_hash"]) ||
    !hash_equals($_SESSION["user_agent_hash"], $userAgentHash)
) {
    paksaLogout();
}

// Perbarui waktu aktivitas
$_SESSION["last_activity"] = time();
?>
