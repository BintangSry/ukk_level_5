<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$sql = mysqli_query($conn, "SELECT * FROM users WHERE user_id = '$_GET[user_id]'");
$data = mysqli_fetch_assoc($sql);

if(isset($_POST['edit'])){
    mysqli_query($conn, "UPDATE users SET
        username = '$_POST[username]',
        password = '$_POST[password]',
        fullname = '$_POST[fullname]',
        level = '$_POST[level]'
    WHERE user_id = '$_POST[user_id]'
    ");
    header('location: kelola_user.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Admin | Inventaris Barang</title>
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
        <h2>Edit Admin</h2>
        <div class="form-container">
            <form action="edit_user.php" method="post">
                <input type="hidden" name="user_id" value="<?= $data['user_id'] ?>">
                <input type="text" name="username" value="<?= $data['username'] ?>" required>
                <input type="text" name="password" value="<?= $data['password'] ?>" required>
                <input type="text" name="fullname" value="<?= $data['fullname'] ?>" required>
                <select name="level">
                    <option>Pilih Role</option>
                    <option value="admin" <?= $data['level'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                    <option value="petugas" <?= $data['level'] == 'petugas' ? 'selected' : '' ?>>Petugas</option>
                </select>
                <button type="submit" name="edit" class="btn-submit">Edit</button>
                <a href="kelola_user.php" class="btn-back">Kembali</a>
            </form>
        </div>
    </div>
</body>
</html>