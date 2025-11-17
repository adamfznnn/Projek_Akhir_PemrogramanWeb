<?php
session_start();
include 'koneksi.php';

// Cek apakah admin sudah login
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];
$query = "DELETE FROM pendonor WHERE id=$id";
if (mysqli_query($conn, $query)) {
    header("Location: admin.php");
} else {
    echo "Terjadi kesalahan: " . mysqli_error($conn);
}
?>