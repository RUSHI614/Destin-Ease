<?php
require_once '../includes/db_connect.php';

// Check if table exists
$result = $conn->query("SHOW TABLES LIKE 'bookings'");
if ($result->num_rows == 0) {
    die("The bookings table does not exist!");
}

// Show table structure
echo "<h2>Current Table Structure:</h2>";
$result = $conn->query("DESCRIBE bookings");
if ($result) {
    echo "<pre>";
    while ($row = $result->fetch_assoc()) {
        print_r($row);
    }
    echo "</pre>";
} else {
    echo "Error getting table structure: " . $conn->error;
}

// Show table data
echo "<h2>Current Table Data:</h2>";
$result = $conn->query("SELECT * FROM bookings");
if ($result) {
    echo "<pre>";
    while ($row = $result->fetch_assoc()) {
        print_r($row);
    }
    echo "</pre>";
} else {
    echo "Error getting table data: " . $conn->error;
}

// Show the exact SQL error
echo "<h2>Testing Query:</h2>";
$sql = "SELECT * FROM bookings LIMIT 1";
$result = $conn->query($sql);
if (!$result) {
    echo "Error in query: " . $conn->error;
}

$conn->close();
?> 