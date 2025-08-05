<?php
require_once 'config.php';

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Database Connection Test</h2>";
if ($conn) {
    echo "Database connection successful!<br><br>";
    
    // Check if destinations table exists
    $result = mysqli_query($conn, "SHOW TABLES LIKE 'destinations'");
    if (mysqli_num_rows($result) > 0) {
        echo "Destinations table exists.<br><br>";
        
        // Get table structure
        echo "<h3>Table Structure:</h3>";
        $result = mysqli_query($conn, "DESCRIBE destinations");
        echo "<pre>";
        while ($row = mysqli_fetch_assoc($result)) {
            print_r($row);
        }
        echo "</pre><br>";
        
        // Get all destinations
        echo "<h3>All Destinations:</h3>";
        $result = mysqli_query($conn, "SELECT * FROM destinations");
        echo "<pre>";
        while ($row = mysqli_fetch_assoc($result)) {
            print_r($row);
        }
        echo "</pre><br>";
        
        // Get active destinations
        echo "<h3>Active Destinations:</h3>";
        $result = mysqli_query($conn, "SELECT * FROM destinations WHERE status = 'active'");
        echo "<pre>";
        while ($row = mysqli_fetch_assoc($result)) {
            print_r($row);
        }
        echo "</pre>";
    } else {
        echo "Destinations table does not exist!<br>";
    }
} else {
    echo "Database connection failed: " . mysqli_connect_error();
}

// Close connection
mysqli_close($conn);
?> 