<?php
$conn = mysqli_connect("localhost", "root", "", "donor_darah");
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>