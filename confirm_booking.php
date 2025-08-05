<?php
session_start();
include 'config.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Please login to continue'
    ]);
    exit();
}

// Get POST data
$data = json_decode(file_get_contents('php://input'), true);
$train_number = $data['train_id'];
$journey_date = $data['journey_date'];
$seat_type = $data['seat_type'] ?? 'Sleeper Class';
$from_station = $data['from_station'];
$to_station = $data['to_station'];

// Validate input
if (empty($train_number) || empty($journey_date) || empty($from_station) || empty($to_station)) {
    echo json_encode([
        'success' => false,
        'message' => 'Missing required fields'
    ]);
    exit();
}

// Get train details
$train_query = "SELECT * FROM trains_1 WHERE train_number = ?";
$train_stmt = $conn->prepare($train_query);
$train_stmt->bind_param("i", $train_number);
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

// Calculate fare based on seat type
$base_fares = [
    'AC First Class' => 2000,
    'AC 2 Tier' => 1500,
    'AC 3 Tier' => 1000,
    'Sleeper Class' => 500,
    'Second Sitting' => 300
];

$base_fare = $base_fares[$seat_type] ?? 0;
$taxes = $base_fare * 0.18; // 18% GST
$total_fare = $base_fare + $taxes;

// Generate booking ID
$booking_id = (int)(time() . rand(100, 999));

try {
    // Start transaction
    $conn->begin_transaction();

    // Insert into booking_details table
    $insert_query = "INSERT INTO booking_details (
        booking_id,
        full_name,
        email,
        phone,
        gender,
        date_of_birth,
        street_address,
        city,
        state,
        zip_code,
                    train_number,
        train_name,
        source_station,
        destination_station,
        departure_time,
        arrival_time,
                    journey_date,
        seat_count,
        seat_type,
        fare
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    // Get user details from session
    $user_details = isset($_SESSION['booking_user_details']) ? $_SESSION['booking_user_details'] : [];
    
    $stmt = $conn->prepare($insert_query);
    $stmt->bind_param(
        "issssssssssssssssissd",
        $booking_id,
        $user_details['full_name'],
        $user_details['email'],
        $user_details['phone'],
        $user_details['gender'],
        $user_details['date_of_birth'],
        $user_details['street_address'],
        $user_details['city'],
        $user_details['state'],
        $user_details['zip_code'],
        $train_number,
        $train_data['train_name'],
        $from_station,
        $to_station,
        $train_data['departure_time'],
        $train_data['arrival_time'],
    $journey_date,
        1, // seat_count
        $seat_type,
        $total_fare
    );

    if ($stmt->execute()) {
        // Update available seats in trains_1 table
        $update_seats = "UPDATE trains_1 SET available_seats = available_seats - 1 WHERE train_number = ?";
        $update_stmt = $conn->prepare($update_seats);
        $update_stmt->bind_param("i", $train_number);
        $update_stmt->execute();

        // Commit transaction
        $conn->commit();

        // Clear booking details from session
        unset($_SESSION['booking_user_details']);

    echo json_encode([
        'success' => true,
        'message' => 'Booking confirmed successfully',
            'booking_id' => $booking_id,
        'train_details' => [
                'train_number' => $train_data['train_number'],
                'train_name' => $train_data['train_name'],
            'from_station' => $from_station,
            'to_station' => $to_station,
                'departure_time' => $train_data['departure_time'],
                'arrival_time' => $train_data['arrival_time'],
            'journey_date' => $journey_date,
                'seat_type' => $seat_type,
                'fare' => $total_fare
        ]
    ]);
} else {
        throw new Exception("Failed to insert booking details");
    }
} catch (Exception $e) {
    // Rollback transaction on error
    $conn->rollback();
    
    echo json_encode([
        'success' => false,
        'message' => 'Failed to confirm booking: ' . $e->getMessage()
    ]);
} 