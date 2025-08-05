<?php
// Database configuration
$host = 'localhost';
$username = 'root';  // default XAMPP username
$password = '';      // default XAMPP password is empty
$database = 'destin_ease';

// Create database connection
$conn = mysqli_connect($host, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset to ensure proper handling of special characters
mysqli_set_charset($conn, "utf8mb4");

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Error reporting (comment out in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);
?> 