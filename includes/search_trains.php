<?php
require_once 'db_connect.php';

header('Content-Type: application/json');

// Get POST data
$data = json_decode(file_get_contents('php://input'), true);
$source = $data['source'] ?? '';
$destination = $data['destination'] ?? '';

// Validate input
if (empty($source) || empty($destination)) {
    echo json_encode([
        'success' => false,
        'message' => 'Source and destination are required'
    ]);
    exit();
}

try {
    // Prepare the SQL query
    $sql = "SELECT * FROM trains WHERE source = ? AND destination = ? AND available_seats > 0 ORDER BY departure_time";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $source, $destination);
    $stmt->execute();
    $result = $stmt->get_result();

    $trains = [];
    while ($row = $result->fetch_assoc()) {
        $trains[] = [
            'train_number' => $row['train_number'],
            'train_name' => $row['train_name'],
            'source' => $row['source'],
            'destination' => $row['destination'],
            'departure_time' => $row['departure_time'],
            'arrival_time' => $row['arrival_time'],
            'available_seats' => $row['available_seats']
        ];
    }

    echo json_encode([
        'success' => true,
        'trains' => $trains
    ]);

} catch (Exception $e) {
    error_log('Train Search Error: ' . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Error searching for trains: ' . $e->getMessage()
    ]);
}

$stmt->close();
$conn->close();
?> 