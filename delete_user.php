<?php
session_start();
include 'db.php';

if(isset($_GET['user_id'])){
    mysqli_query($conn, "DELETE FROM users WHERE user_id = '$_GET[user_id]'");
    header('location: kelola_user.php');
}
?>