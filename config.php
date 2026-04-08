<?php
$host = "localhost";
$user = "webuser"; // Sesuaikan dengan user MySQL Ubuntu kamu
$pass = "password123";     // Sesuaikan dengan password MySQL Ubuntu kamu
$db   = "db_perpustakaan";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>