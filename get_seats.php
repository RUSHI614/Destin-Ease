<?php
include 'config.php';

header('Content-Type: application/json');

// Get POST data
$data = json_decode(file_get_contents('php://input'), true);
$train_id = $data['train_id'];
$journey_date = $data['journey_date'];

// Validate input
if (empty($train_id) || empty($journey_date)) {
    echo json_encode([
        'success' => false,
        'message' => 'Missing required fields'
    ]);
    exit();
}

// Get total seats for the train
$train_query = "SELECT COL 7 as total_seats FROM trains WHERE COL 1 = ?";
$train_stmt = $conn->prepare($train_query);
$train_stmt->bind_param("i", $train_id);
$train_stmt->execute();
$train_result = $train_stmt->get_result();
$train_data = $train_result->fetch_assoc();

if (!$train_data) {
    echo json_encode([
        'success' => false,
        'message' => 'Train not found'
    ]);
    exit();
}

// Get booked seats for the journey date
$booked_query = "SELECT seat_number FROM train_bookings 
                WHERE train_number = ? AND journey_date = ?";
$booked_stmt = $conn->prepare($booked_query);
$booked_stmt->bind_param("is", $train_id, $journey_date);
$booked_stmt->execute();
$booked_result = $booked_stmt->get_result();

$booked_seats = [];
while ($row = $booked_result->fetch_assoc()) {
    $booked_seats[] = $row['seat_number'];
}

// Generate seat status
$seats = [];
for ($i = 1; $i <= $train_data['total_seats']; $i++) {
    $seats[] = [
        'number' => $i,
        'status' => in_array($i, $booked_seats) ? 'occupied' : 'available'
    ];
}

echo json_encode([
    'success' => true,
    'seats' => $seats
]); 