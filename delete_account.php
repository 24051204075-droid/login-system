<?php
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();

    session_destroy();
    echo "Akun telah dihapus. <a href='register.php'>Daftar lagi</a>";
    exit;
}
?>

<form method="POST">
    <h2>Hapus Akun</h2>
    <p>Apakah kamu yakin ingin menghapus akun ini?</p>
    <button type="submit" style="color:red;">Ya, hapus</button>
</form>

<a href="dashboard.php">Batal</a>
