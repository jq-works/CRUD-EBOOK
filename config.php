<?php
$host = "localhost";
$user = "root"; // Sesuaikan dengan user MySQL Ubuntu kamu
$pass = "";     // Sesuaikan dengan password MySQL Ubuntu kamu
$db   = "db_perpustakaan";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>