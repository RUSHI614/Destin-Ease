<?php
session_start();
require_once '../includes/db_connect.php';
require_once 'includes/admin_auth.php';

// Check if it's a POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit;
}

// Validate input
if (!isset($_POST['booking_id']) || !isset($_POST['status'])) {
    $_SESSION['error'] = "Invalid request parameters.";
    header('Location: dashboard.php');
    exit;
}

$booking_id = $_POST['booking_id'];
$status = $_POST['status'];

// Validate status
$allowed_statuses = ['confirmed', 'cancelled'];
if (!in_array($status, $allowed_statuses)) {
    $_SESSION['error'] = "Invalid status value.";
    header('Location: dashboard.php');
    exit;
}

try {
    // Update booking status
    $sql = "UPDATE bookings SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $status, $booking_id);
    
    if ($stmt->execute()) {
        $_SESSION['success'] = "Booking status updated successfully.";
    } else {
        $_SESSION['error'] = "Failed to update booking status.";
    }
} catch (Exception $e) {
    $_SESSION['error'] = "An error occurred while updating the booking status.";
    error_log($e->getMessage());
}

// Redirect back to the booking view
header('Location: view_booking.php?id=' . $booking_id);
exit;
?> 