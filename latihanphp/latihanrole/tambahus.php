
<?php
require_once __DIR__ . "/konek.php";
var_dump($conn);
if (!isset($conn)) {
    die("Variabel conn tidak ditemukan!");
}

echo "Koneksi database berhasil!";


$users = [
    ["Administrator", "admin", "admin123", "admin"],
    ["Editor Konten", "editor", "editor123", "editor"],
    ["Pengguna Biasa", "viewer", "viewer123", "viewer"]
];

foreach ($users as $user) {
    $nama = $user[0];
    $username = $user[1];
    $password = password_hash($user[2], PASSWORD_DEFAULT);
    $role = $user[3];

    $email = $username . "@contoh.com";

    $sql = "INSERT INTO users (nama, email, username, password, role) VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt, "sssss",
        $nama, $email, $username, $password, $role
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "Akun $username berhasil dibuat.<br>";
    } else {
        echo "Gagal membuat akun $username: "
             . mysqli_stmt_error($stmt) . "<br>";
    }
}
?>
