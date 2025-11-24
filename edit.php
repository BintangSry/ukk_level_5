<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$sql = mysqli_query($conn, "SELECT * FROM barang WHERE id_barang = '$_GET[id_barang]'");
$data = mysqli_fetch_assoc($sql);

if(isset($_POST['edit'])) {
    $id_barang = $_POST['id_barang'];
    mysqli_query($conn, "UPDATE barang SET
        kode = '$_POST[kode]',
        nama = '$_POST[nama]',
        satuan = '$_POST[satuan]',
        stok = '$_POST[stok]'
    WHERE id_barang = $id_barang");

    header('location: kelola_barang.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang | Inventaris Barang</title>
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
        <h1>Edit Barang</h1>
        <div class="form-container">
            <form action="edit.php" method="post">
                <input type="hidden" name="id_barang" value="<?= $data['id_barang'] ?>">
                <input type="text" name="kode" value="<?= $data['kode'] ?>" required>
                <input type="text" name="nama" value="<?= $data['nama'] ?>" required>
                <input type="text" name="satuan" value="<?= $data['satuan'] ?>" required>
                <input type="number" name="stok" value="<?= $data['stok'] ?>" required>
                <button type="submit" name="edit" class="btn-submit">Simpan Perubahan</button>
                <a href="kelola_barang.php" class="btn-back">Kembali</a>
            </form>
        </div>
    </div>
</body>
</html>