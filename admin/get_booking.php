<?php
session_start();
require_once '../includes/db_connect.php';
require_once 'includes/admin_auth.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

if (isset($_GET['id'])) {
    $booking_id = $_GET['id'];
    
    // Get booking details with user information
    $sql = "SELECT b.*, u.username, u.email, u.mobile 
            FROM bookings b 
            JOIN users u ON b.user_id = u.id 
            WHERE b.id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $booking_id);
    
    if ($stmt->execute()) {
        $result = $stmt->get_result();
        $booking = $result->fetch_assoc();
        
        if ($booking) {
            // Format the data for the modal
            $response = [
                'id' => $booking['id'],
                'name' => $booking['username'],
                'email' => $booking['email'],
                'phone' => $booking['mobile'],
                'destination' => $booking['destination'],
                'booking_date' => $booking['booking_date'],
                'status' => $booking['status']
            ];
            
            header('Content-Type: application/json');
            echo json_encode($response);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Booking not found']);
        }
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Database error']);
    }
} else {
    http_response_code(400);
    echo json_encode(['error' => 'No booking ID provided']);
}

$conn->close();
?> 