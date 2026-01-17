<?php
include '../config/database.php';

if (isset($_POST['simpan'])) {
  $nama = $_POST['nama'];
  $harga = $_POST['harga'];
  $deskripsi = $_POST['deskripsi'];
  $gambar = $_FILES['gambar']['name'];

  move_uploaded_file($_FILES['gambar']['tmp_name'],
    "../assets/img/".$gambar);

  mysqli_query($conn,
    "INSERT INTO products VALUES(NULL,'$nama','$harga','$deskripsi','$gambar')"
  );

  header("Location: dashboard.php");
}
?>
