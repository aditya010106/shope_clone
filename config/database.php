<?php
$conn = mysqli_connect("localhost", "root", "", "shope_clone");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
