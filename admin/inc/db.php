<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "tebingtinggi";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
