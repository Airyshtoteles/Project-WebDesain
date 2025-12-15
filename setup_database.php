<?php
$host = 'localhost';
$user = 'root';
$pass = '';

// Create connection
$conn = new mysqli($host, $user, $pass);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Read SQL file
$sql = file_get_contents('database.sql');

// Execute multi query
if ($conn->multi_query($sql)) {
    do {
        // Store first result set
        if ($result = $conn->store_result()) {
            $result->free();
        }
        // Check if there are more result sets
    } while ($conn->next_result());
    
    echo "Database dan tabel berhasil dibuat/diupdate.<br>";
    echo "User admin default telah dibuat (Password: admin).<br>";
    echo "<a href='login.php'>Ke Halaman Login</a>";
} else {
    echo "Error creating database: " . $conn->error;
}

$conn->close();
?>