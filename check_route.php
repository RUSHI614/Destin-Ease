<?php
include 'config.php';

header('Content-Type: application/json');

// Get POST data
$data = json_decode(file_get_contents('php://input'), true);
$from_station = $data['from_station'];
$to_station = $data['to_station'];
$journey_date = $data['journey_date'];

// Validate input
if (empty($from_station) || empty($to_station) || empty($journey_date)) {
    echo json_encode([
        'success' => false,
        'message' => 'Missing required fields'
    ]);
    exit();
}

// Check if route exists
$query = "SELECT * FROM trains WHERE COL 3 = ? AND COL 4 = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ss", $from_station, $to_station);
$stmt->execute();
$result = $stmt->get_result();

$trains = [];
while ($row = $result->fetch_assoc()) {
    // Check if seats are available for the journey date
    $seats_query = "SELECT COUNT(*) as booked_seats FROM train_bookings 
                   WHERE train_number = ? AND journey_date = ?";
    $seats_stmt = $conn->prepare($seats_query);
    $seats_stmt->bind_param("is", $row['COL 1'], $journey_date);
    $seats_stmt->execute();
    $seats_result = $seats_stmt->get_result();
    $seats_data = $seats_result->fetch_assoc();
    
    $available_seats = $row['COL 7'] - $seats_data['booked_seats'];

    if ($available_seats > 0) {
        $trains[] = [
            'train_number' => $row['COL 1'],
            'train_name' => $row['COL 2'],
            'from_station' => $row['COL 3'],
            'to_station' => $row['COL 4'],
            'departure_time' => $row['COL 5'],
            'arrival_time' => $row['COL 6'],
            'available_seats' => $available_seats
        ];
    }
}

echo json_encode([
    'success' => !empty($trains),
    'trains' => $trains
]); 