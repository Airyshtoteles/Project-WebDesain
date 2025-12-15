<?php
require_once 'config/database.php';

$pass = 'admin';
$hash = password_hash($pass, PASSWORD_DEFAULT);
$username = 'admin';

$stmt = $conn->prepare("UPDATE users SET password = ? WHERE username = ?");
$stmt->bind_param("ss", $hash, $username);

if ($stmt->execute()) {
    echo "Password untuk user '$username' berhasil direset menjadi '$pass'.<br>";
    echo "Hash baru: " . $hash . "<br>";
    echo "<a href='login.php'>Login sekarang</a>";
} else {
    echo "Gagal mereset password: " . $conn->error;
}
?>