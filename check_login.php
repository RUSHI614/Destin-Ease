<?php
session_start();

// Set header to return JSON
header('Content-Type: application/json');

// Check if user is logged in
$response = array(
    'logged_in' => isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true
);

// Return JSON response
echo json_encode($response);
?> 