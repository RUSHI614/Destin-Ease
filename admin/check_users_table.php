<?php
require_once '../includes/db_connect.php';

// Show users table structure
echo "<h2>Users Table Structure:</h2>";
$result = $conn->query("DESCRIBE users");
if ($result) {
    echo "<pre>";
    while ($row = $result->fetch_assoc()) {
        print_r($row);
    }
    echo "</pre>";
} else {
    echo "Error getting table structure: " . $conn->error;
}

// Show sample data
echo "<h2>Sample User Data:</h2>";
$result = $conn->query("SELECT * FROM users LIMIT 1");
if ($result) {
    echo "<pre>";
    while ($row = $result->fetch_assoc()) {
        print_r($row);
    }
    echo "</pre>";
} else {
    echo "Error getting user data: " . $conn->error;
}

$conn->close();
?> 