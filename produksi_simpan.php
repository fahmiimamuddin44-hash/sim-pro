<?php
require_once 'config/database.php';

$id_barang = $_POST['id_barang_jadi'];
$qty = $_POST['qty_rencana'];
$tgl = date('Y-m-d');

$sql = "INSERT INTO tbl_produksi (id_barang, tgl_produksi, qty_rencana, status) 
        VALUES ('$id_barang', '$tgl', '$qty', 'Pending')";

if(mysqli_query($conn, $sql)) {
    header("Location: produksi.php");
} else {
    echo "Error: " . mysqli_error($conn);
}
?>