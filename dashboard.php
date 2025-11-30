<?php
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<style>
    body{
        text-align: center;
    }
</style>

<h2>Selamat datang, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
<a href="change_password.php">Ganti Password</a> | 
<a href="delete_account.php">Hapus Akun</a> | 
<a href="logout.php">Logout</a>
