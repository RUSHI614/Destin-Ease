<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Database Connection Test</h2>";

// Test database connection
try {
    require_once 'includes/db_connect.php';
    
    if ($conn) {
        echo "<p style='color: green;'>✓ Database connection successful</p>";
        
        // Show database name
        $result = $conn->query("SELECT DATABASE()");
        $row = $result->fetch_row();
        echo "<p>Current database: " . $row[0] . "</p>";
        
        // Check if trains_1 table exists
        $result = $conn->query("SHOW TABLES LIKE 'trains_1'");
        if ($result->num_rows > 0) {
            echo "<p style='color: green;'>✓ Trains_1 table exists</p>";
            
            // Get table structure
            $result = $conn->query("DESCRIBE trains_1");
            echo "<h3>Table Structure:</h3>";
            echo "<table border='1'>";
            echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['Field'] . "</td>";
                echo "<td>" . $row['Type'] . "</td>";
                echo "<td>" . $row['Null'] . "</td>";
                echo "<td>" . $row['Key'] . "</td>";
                echo "<td>" . $row['Default'] . "</td>";
                echo "<td>" . $row['Extra'] . "</td>";
                echo "</tr>";
            }
            echo "</table>";
            
            // Check if table has data
            $result = $conn->query("SELECT COUNT(*) as count FROM trains_1");
            $row = $result->fetch_assoc();
            echo "<p>Number of records in trains_1 table: " . $row['count'] . "</p>";
            
            if ($row['count'] > 0) {
                echo "<h3>Sample Data:</h3>";
                $result = $conn->query("SELECT * FROM trains_1 LIMIT 5");
                echo "<table border='1'>";
                echo "<tr>";
                while ($field = $result->fetch_field()) {
                    echo "<th>" . $field->name . "</th>";
                }
                echo "</tr>";
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    foreach ($row as $value) {
                        echo "<td>" . htmlspecialchars($value) . "</td>";
                    }
                    echo "</tr>";
                }
                echo "</table>";
            } else {
                echo "<p style='color: orange;'>⚠ No data in trains_1 table</p>";
                
                // Insert sample data
                echo "<h3>Inserting Sample Data...</h3>";
                $sql = "INSERT INTO trains_1 (train_number, train_name, source, destination, departure_time, arrival_time, available_seats) 
                        VALUES 
                        (12345, 'Rajdhani Express', 'Delhi', 'Mumbai', '08:00:00', '20:00:00', 50),
                        (12346, 'Shatabdi Express', 'Mumbai', 'Delhi', '06:00:00', '18:00:00', 45),
                        (12347, 'Duronto Express', 'Kolkata', 'Delhi', '07:00:00', '19:00:00', 40)";
                
                if ($conn->query($sql)) {
                    echo "<p style='color: green;'>✓ Sample data inserted successfully</p>";
                    
                    // Verify the inserted data
                    echo "<h3>Verifying Inserted Data:</h3>";
                    $result = $conn->query("SELECT * FROM trains_1");
                    echo "<table border='1'>";
                    echo "<tr>";
                    while ($field = $result->fetch_field()) {
                        echo "<th>" . $field->name . "</th>";
                    }
                    echo "</tr>";
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        foreach ($row as $value) {
                            echo "<td>" . htmlspecialchars($value) . "</td>";
                        }
                        echo "</tr>";
                    }
                    echo "</table>";
                } else {
                    echo "<p style='color: red;'>✗ Error inserting sample data: " . $conn->error . "</p>";
                }
            }
        } else {
            echo "<p style='color: red;'>✗ Trains_1 table does not exist</p>";
            
            // Create trains_1 table
            echo "<h3>Creating Trains_1 Table...</h3>";
            $sql = "CREATE TABLE trains_1 (
                train_number INT(5),
                train_name VARCHAR(25),
                source VARCHAR(17),
                destination VARCHAR(17),
                departure_time VARCHAR(8),
                arrival_time VARCHAR(8),
                available_seats INT(3)
            )";
            
            if ($conn->query($sql)) {
                echo "<p style='color: green;'>✓ Trains_1 table created successfully</p>";
                
                // Insert sample data
                echo "<h3>Inserting Sample Data...</h3>";
                $sql = "INSERT INTO trains_1 (train_number, train_name, source, destination, departure_time, arrival_time, available_seats) 
                        VALUES 
                        (12345, 'Rajdhani Express', 'Delhi', 'Mumbai', '08:00:00', '20:00:00', 50),
                        (12346, 'Shatabdi Express', 'Mumbai', 'Delhi', '06:00:00', '18:00:00', 45),
                        (12347, 'Duronto Express', 'Kolkata', 'Delhi', '07:00:00', '19:00:00', 40)";
                
                if ($conn->query($sql)) {
                    echo "<p style='color: green;'>✓ Sample data inserted successfully</p>";
                    
                    // Verify the inserted data
                    echo "<h3>Verifying Inserted Data:</h3>";
                    $result = $conn->query("SELECT * FROM trains_1");
                    echo "<table border='1'>";
                    echo "<tr>";
                    while ($field = $result->fetch_field()) {
                        echo "<th>" . $field->name . "</th>";
                    }
                    echo "</tr>";
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        foreach ($row as $value) {
                            echo "<td>" . htmlspecialchars($value) . "</td>";
                        }
                        echo "</tr>";
                    }
                    echo "</table>";
                } else {
                    echo "<p style='color: red;'>✗ Error inserting sample data: " . $conn->error . "</p>";
                }
            } else {
                echo "<p style='color: red;'>✗ Error creating table: " . $conn->error . "</p>";
            }
        }
    } else {
        echo "<p style='color: red;'>✗ Database connection failed</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
}

// Show PHP version and MySQL version
echo "<h3>System Information:</h3>";
echo "<p>PHP Version: " . phpversion() . "</p>";
if ($conn) {
    $result = $conn->query("SELECT VERSION()");
    $row = $result->fetch_row();
    echo "<p>MySQL Version: " . $row[0] . "</p>";
}

$conn->close();
?> 