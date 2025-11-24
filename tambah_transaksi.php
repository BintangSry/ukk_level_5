<?php
session_start();
include 'db.php';

$sql = mysqli_query($conn, "SELECT * FROM barang WHERE id_barang = '$_GET[id_barang]'");
$data = mysqli_fetch_assoc($sql);

if(isset($_POST['pinjam'])){
    if($_POST['jumlah'] <= $data['stok']){
        mysqli_query($conn, "INSERT INTO transaksi(id_barang, user_id, jenis_transaksi, jumlah, keterangan)
        VALUES ('$_POST[id_barang]', '$_POST[user_id]', 'masuk','$_POST[jumlah]', '$_POST[keterangan]') 
        ");
        mysqli_query($conn, "UPDATE barang SET stok = stok - '$_POST[jumlah]' WHERE id_barang = '$_POST[id_barang]'");
        header('location: dashboard.php');
    }else{
        echo '<script>alert("Jumlah pinjaman tidak boleh lebih dari jumlah tersedia");</script>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi | Inventaris Barang</title>
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="css/edit.css">
</head>
<body>
    <div class="sidebar">
        <h2 class="logo">INVENTARIS</h2>
        <ul>
            <li><a href="dashboard.php" class="active">Dashboard</a></li>
            <li><a href="kelola_barang.php">Kelola Barang</a></li>
            <li><a href="transaksi.php">Transaksi</a></li>
            <?php
            if (isset($_SESSION['level']) && $_SESSION['level'] === 'admin') {
                echo '<li><a href="kelola_user.php">Kelola User</a></li>';
            }
            ?>
            <li><a href="logout.php" class="logout">Logout</a></li>
        </ul>
    </div>
    <div class="content">
        <h2>Pinjam Barang</h2>
        <div class="form-container">
            <form action="pinjam.php?id_barang=<?= $data['id_barang'] ?>" method="post">
                <input type="hidden" name="id_barang" value="<?= $data['id_barang'] ?>">
                <input type="text" name="user_id" placeholder="Masukkan id user" required>
                <input type="text" name="keterangan" placeholder="Masukkan keterangan" required>
                <input type="number" name="jumlah" placeholder="Masukkan Jumlah" required>
                <button type="submit" name="pinjam" class="btn-submit">Pinjam</button>
                <a href="dashboard.php" class="btn-back">Kembali</a>
            </form>
        </div>
    </div>
</body>
</html>