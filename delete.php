<?php
session_start();
include 'db.php';

if(isset($_GET['id_barang'])){
    mysqli_query($conn, "DELETE FROM barang WHERE id_barang = '$_GET[id_barang]'");
}
header('location: kelola_barang.php');
exit();
?>