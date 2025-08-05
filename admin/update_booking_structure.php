<?php
require_once '../includes/db_connect.php';

// Drop the existing table
$conn->query("DROP TABLE IF EXISTS bookings");

// Create new table with updated structure
$sql = "CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    destination VARCHAR(100) NOT NULL,
    booking_date DATE NOT NULL,
    status ENUM('pending', 'confirmed', 'cancelled', 'completed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
)";

if ($conn->query($sql) === TRUE) {
    echo "Table structure updated successfully<br>";
    
    // Insert sample data
    $sample_data = [
        [
            'user_id' => 1,
            'destination' => 'Bali',
            'booking_date' => '2024-04-15',
            'status' => 'confirmed'
        ],
        [
            'user_id' => 2,
            'destination' => 'Paris',
            'booking_date' => '2024-05-20',
            'status' => 'pending'
        ],
        [
            'user_id' => 3,
            'destination' => 'Tokyo',
            'booking_date' => '2024-06-10',
            'status' => 'completed'
        ]
    ];

    $insert_sql = "INSERT INTO bookings (user_id, destination, booking_date, status) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($insert_sql);

    foreach ($sample_data as $data) {
        $stmt->bind_param("isss", 
            $data['user_id'],
            $data['destination'],
            $data['booking_date'],
            $data['status']
        );
        if ($stmt->execute()) {
            echo "Inserted booking for user ID: " . $data['user_id'] . "<br>";
        } else {
            echo "Error inserting booking for user ID: " . $data['user_id'] . " - " . $stmt->error . "<br>";
        }
    }

    // Verify the new structure
    echo "<br>New Table Structure:<br>";
    $result = $conn->query("DESCRIBE bookings");
    echo "<pre>";
    while ($row = $result->fetch_assoc()) {
        print_r($row);
    }
    echo "</pre>";

} else {
    echo "Error updating table structure: " . $conn->error;
}

$conn->close();
?> 