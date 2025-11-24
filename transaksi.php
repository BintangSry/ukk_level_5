<?php
session_start();
include 'db.php';
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pinjaman | Inventaris Barang</title>
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/dashboard.css">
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
        <div class="top">
            <p class="fullname"><?= $_SESSION['fullname'] ?></p>
        </div>
        <div class="header">
            <h1>Data Transaksi Barang</h1>
            <a href="tambah_transaksi.php" class="btn-add">+ Tambah</a> 
        </div>
        <div class="table-container">
            <table>
                <tr>
                    <th>No</th>
                    <th>Id Barang</th>
                    <th>Id User</th>
                    <th>Jenis Transaksi</th>
                    <th>Jumlah</th>
                    <th>Tanggal Transaksi</th>
                    <th>Keterangan</th>
                </tr>
                <?php
                    $no = 1;
                    $sql = mysqli_query($conn, "SELECT * FROM transaksi");
                    while($data = mysqli_fetch_assoc($sql)){
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $data['id_barang'] ?></td>
                    <td><?= $data['user_id'] ?></td>
                    <td><?= $data['jenis_transaksi'] ?></td>
                    <td><?= $data['jumlah'] ?></td>
                    <td><?= $data['tgl_transaksi'] ?></td>
                    <td><?= $data['keterangan'] ?></td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>
</body>
</html>