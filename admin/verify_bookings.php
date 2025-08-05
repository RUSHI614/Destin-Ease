<?php
require_once '../includes/db_connect.php';

// Show table structure
echo "<h2>Bookings Table Structure:</h2>";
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

// Show table data with user information
echo "<h2>Bookings Data with User Information:</h2>";
$sql = "SELECT b.*, u.username, u.email, u.mobile 
        FROM bookings b 
        JOIN users u ON b.user_id = u.id 
        ORDER BY b.booking_date DESC";
$result = $conn->query($sql);
if ($result) {
    echo "<pre>";
    while ($row = $result->fetch_assoc()) {
        print_r($row);
    }
    echo "</pre>";
} else {
    echo "Error getting bookings data: " . $conn->error;
}

$conn->close();
?> 