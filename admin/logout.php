<?php
session_start();

// Log the logout action if admin was logged in
if (isset($_SESSION['admin_id'])) {
    require_once '../includes/db_connect.php';
    
    $admin_id = $_SESSION['admin_id'];
    $sql = "UPDATE admin_users SET last_login = CURRENT_TIMESTAMP WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $admin_id);
    $stmt->execute();
    
    // Log the action
    $sql = "INSERT INTO admin_logs (admin_id, action, ip_address) VALUES (?, 'logout', ?)";
    $stmt = $conn->prepare($sql);
    $ip = $_SERVER['REMOTE_ADDR'];
    $stmt->bind_param("is", $admin_id, $ip);
    $stmt->execute();
}

// Clear all session variables
$_SESSION = array();

// Destroy the session
session_destroy();

// Redirect to main project homepage
header("Location: ../index.php");
exit();
?> 