<?php
session_start();
require_once '../includes/db_connect.php';
require_once 'includes/admin_auth.php';

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('HTTP/1.1 403 Forbidden');
    exit('Access denied');
}

// Check if user ID is provided
if (!isset($_GET['id'])) {
    header('HTTP/1.1 400 Bad Request');
    exit('User ID is required');
}

$user_id = (int)$_GET['id'];

// Debug: Print the query
$sql = "SELECT id, username, email, mobile, status, created_at FROM users WHERE id = ?";
error_log("Query: " . $sql);
error_log("User ID: " . $user_id);

// Get user details
$stmt = $conn->prepare($sql);
if (!$stmt) {
    error_log("Prepare failed: " . $conn->error);
    header('HTTP/1.1 500 Internal Server Error');
    exit('Database error');
}

$stmt->bind_param("i", $user_id);
if (!$stmt->execute()) {
    error_log("Execute failed: " . $stmt->error);
    header('HTTP/1.1 500 Internal Server Error');
    exit('Database error');
}

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header('HTTP/1.1 404 Not Found');
    exit('User not found');
}

$user = $result->fetch_assoc();

// Debug: Print the user data
error_log("User data: " . print_r($user, true));

// Return user data as JSON
header('Content-Type: application/json');
echo json_encode($user);
?> 