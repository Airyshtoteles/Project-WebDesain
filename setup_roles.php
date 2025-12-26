<?php
require_once 'config/database.php';

echo "<h3>Setup Role System</h3>";

// Step 1: Add role column to users table
$alter_query = "ALTER TABLE users ADD COLUMN IF NOT EXISTS role ENUM('admin', 'staff') DEFAULT 'staff'";
if ($conn->query($alter_query)) {
    echo "✅ Kolom 'role' berhasil ditambahkan ke tabel users.<br>";
} else {
    // Try alternative for older MySQL versions
    $check = $conn->query("SHOW COLUMNS FROM users LIKE 'role'");
    if ($check->num_rows == 0) {
        $conn->query("ALTER TABLE users ADD COLUMN role VARCHAR(20) DEFAULT 'staff'");
        echo "✅ Kolom 'role' berhasil ditambahkan ke tabel users.<br>";
    } else {
        echo "ℹ️ Kolom 'role' sudah ada.<br>";
    }
}

// Step 2: Set existing admin user to admin role
$update_admin = "UPDATE users SET role = 'admin' WHERE username = 'admin'";
if ($conn->query($update_admin)) {
    echo "✅ User 'admin' diset sebagai role 'admin'.<br>";
}

// Step 3: Create staff user
$staff_password = password_hash('staff123', PASSWORD_DEFAULT);
$staff_name = 'Staff Gudang';
$staff_username = 'staff';

// Check if staff exists
$check_staff = $conn->query("SELECT id FROM users WHERE username = 'staff'");
if ($check_staff->num_rows == 0) {
    $stmt = $conn->prepare("INSERT INTO users (username, password, name, role) VALUES (?, ?, ?, 'staff')");
    $stmt->bind_param("sss", $staff_username, $staff_password, $staff_name);
    if ($stmt->execute()) {
        echo "✅ User 'staff' berhasil dibuat.<br>";
    } else {
        echo "❌ Gagal membuat user staff: " . $conn->error . "<br>";
    }
} else {
    $conn->query("UPDATE users SET role = 'staff' WHERE username = 'staff'");
    echo "ℹ️ User 'staff' sudah ada, role diupdate ke 'staff'.<br>";
}

echo "<hr>";
echo "<h4>Daftar User:</h4>";
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>ID</th><th>Username</th><th>Name</th><th>Role</th></tr>";

$users = $conn->query("SELECT id, username, name, role FROM users");
while ($row = $users->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['id'] . "</td>";
    echo "<td>" . $row['username'] . "</td>";
    echo "<td>" . $row['name'] . "</td>";
    echo "<td>" . $row['role'] . "</td>";
    echo "</tr>";
}
echo "</table>";

echo "<hr>";
echo "<h4>Login Credentials:</h4>";
echo "<p><strong>Admin:</strong> username: <code>admin</code>, password: <code>admin</code></p>";
echo "<p><strong>Staff:</strong> username: <code>staff</code>, password: <code>staff123</code></p>";
echo "<br><a href='login.php'>Login Sekarang</a>";
?>
