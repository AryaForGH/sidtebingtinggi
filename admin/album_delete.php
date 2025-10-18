<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
include('inc/db.php');

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM albums WHERE id='$id'");

header("Location: albums.php");
exit;
?>
