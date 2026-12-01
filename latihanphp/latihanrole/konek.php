<?php
$conn = mysqli_connect("localhost", "root", "", "web_db");

if (!$conn) {
    error_log("Database error: " . mysqli_connect_error());
    die("Terjadi kesalahan pada koneksi database.");
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>