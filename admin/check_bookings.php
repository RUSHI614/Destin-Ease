<?php
require_once '../includes/db_connect.php';

// Check table structure
echo "<h2>Table Structure:</h2>";
$result = $conn->query("DESCRIBE bookings");
if ($result) {
    echo "<pre>";
    while ($row = $result->fetch_assoc()) {
        print_r($row);
    }
    echo "</pre>";
} else {
    echo "Error checking table structure: " . $conn->error;
}

// Check table data
echo "<h2>Table Data:</h2>";
$result = $conn->query("SELECT * FROM bookings");
if ($result) {
    echo "<pre>";
    while ($row = $result->fetch_assoc()) {
        print_r($row);
    }
    echo "</pre>";
} else {
    echo "Error checking table data: " . $conn->error;
}

// If no data exists, insert sample data
if ($result->num_rows == 0) {
    echo "<h2>Inserting Sample Data:</h2>";
    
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
}

$conn->close();
?> 