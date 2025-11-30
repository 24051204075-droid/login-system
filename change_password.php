<?php
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $old = $_POST['old_password'];
    $new = $_POST['new_password'];


    $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
    if (!$stmt) die("Query gagal: " . $conn->error);
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $stmt->bind_result($current_hash);
    $stmt->fetch();
    $stmt->close();

    if (password_verify($old, $current_hash)) {
        $new_hash = password_hash($new, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        if (!$stmt) die("Query gagal (update): " . $conn->error);
        $stmt->bind_param("si", $new_hash, $_SESSION['user_id']);
        $stmt->execute();
        echo "Password berhasil diganti!";
    } else {
        echo "Password lama salah!";
    }
}
?>


<form method="POST">
    <h2>Ganti Password</h2>
    <input type="password" name="old_password" placeholder="Password lama" required><br><br>
    <input type="password" name="new_password" placeholder="Password baru" required><br><br>
    <button type="submit">Ganti</button>
</form>

<a href="dashboard.php">Kembali</a>
