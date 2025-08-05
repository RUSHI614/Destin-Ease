<?php
require_once '../includes/db_connect.php';

// Drop the table if it exists (to start fresh)
$conn->query("DROP TABLE IF EXISTS bookings");

// Create bookings table
$sql = "CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    destination VARCHAR(100) NOT NULL,
    booking_date DATE NOT NULL,
    guests INT NOT NULL,
    status ENUM('pending', 'confirmed', 'cancelled', 'completed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Bookings table created successfully<br>";
    
    // Insert sample data
    $sample_data = [
        [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '1234567890',
            'destination' => 'Bali',
            'booking_date' => '2024-04-15',
            'guests' => 2,
            'status' => 'confirmed'
        ],
        [
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'phone' => '9876543210',
            'destination' => 'Paris',
            'booking_date' => '2024-05-20',
            'guests' => 4,
            'status' => 'pending'
        ],
        [
            'name' => 'Mike Johnson',
            'email' => 'mike@example.com',
            'phone' => '5551234567',
            'destination' => 'Tokyo',
            'booking_date' => '2024-06-10',
            'guests' => 3,
            'status' => 'completed'
        ]
    ];

    $insert_sql = "INSERT INTO bookings (name, email, phone, destination, booking_date, guests, status) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($insert_sql);

    foreach ($sample_data as $data) {
        $stmt->bind_param("sssssis", 
            $data['name'],
            $data['email'],
            $data['phone'],
            $data['destination'],
            $data['booking_date'],
            $data['guests'],
            $data['status']
        );
        if ($stmt->execute()) {
            echo "Inserted booking for: " . $data['name'] . "<br>";
        } else {
            echo "Error inserting booking for: " . $data['name'] . " - " . $stmt->error . "<br>";
        }
    }

    // Verify the data was inserted
    $result = $conn->query("SELECT COUNT(*) as count FROM bookings");
    $row = $result->fetch_assoc();
    echo "<br>Total bookings in database: " . $row['count'] . "<br>";

    // Show the table structure
    echo "<br>Table Structure:<br>";
    $result = $conn->query("DESCRIBE bookings");
    echo "<pre>";
    while ($row = $result->fetch_assoc()) {
        print_r($row);
    }
    echo "</pre>";

} else {
    echo "Error creating table: " . $conn->error;
}

$conn->close();
?> 