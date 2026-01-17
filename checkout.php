<?php
session_start();
include 'config/database.php';

$invoice = "INV-" . date("YmdHis");
$total = 0;

foreach ($_SESSION['cart'] as $id => $qty) {
    $q = mysqli_query($conn,"SELECT harga FROM products WHERE id=$id");
    $p = mysqli_fetch_assoc($q);
    $total += $p['harga'] * $qty;
}

mysqli_query($conn,
 "INSERT INTO orders VALUES(NULL,'$invoice','$total',NOW())"
);

unset($_SESSION['cart']);
?>

<h2>Checkout Berhasil</h2>
<p>Invoice: <b><?= $invoice ?></b></p>
<p>Total Bayar: Rp<?= number_format($total) ?></p>
