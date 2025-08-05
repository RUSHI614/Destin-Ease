<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include config file
require_once "includes/config.php";

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    // Store the search parameters in session for after login
    $_SESSION["pending_search"] = true;
    $_SESSION["search_from"] = $_POST["from"] ?? '';
    $_SESSION["search_to"] = $_POST["to"] ?? '';
    $_SESSION["search_departure_date"] = $_POST["departure_date"] ?? '';
    $_SESSION["search_return_date"] = $_POST["return_date"] ?? '';
    $_SESSION["search_members"] = $_POST["members"] ?? '';
    
    // Redirect to login page
    header("location: login.php");
    exit();
}

// Debug: Print session status
echo "<!-- Debug: Session status: " . session_status() . " -->\n";
echo "<!-- Debug: Session ID: " . session_id() . " -->\n";

// Define variables and initialize with empty values
$from = $to = $departure_date = $return_date = $members = "";
$from_err = $to_err = $departure_date_err = $return_date_err = $members_err = "";

// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST"){
    
    // Debug: Print POST data
    echo "<!-- Debug: POST data -->\n";
    echo "<!-- POST: " . print_r($_POST, true) . " -->\n";
    
    // Validate from location
    if(empty(trim($_POST["from"]))){
        $from_err = "Please enter departure location.";
    } else{
        $from = trim($_POST["from"]);
    }
    
    // Validate to location
    if(empty(trim($_POST["to"]))){
        $to_err = "Please enter destination.";
    } else{
        $to = trim($_POST["to"]);
    }
    
    // Validate departure date
    if(empty(trim($_POST["departure_date"]))){
        $departure_date_err = "Please enter departure date.";
    } else{
        $departure_date = trim($_POST["departure_date"]);
    }
    
    // Validate return date
    if(empty(trim($_POST["return_date"]))){
        $return_date_err = "Please enter return date.";
    } else{
        $return_date = trim($_POST["return_date"]);
    }
    
    // Validate members
    if(empty(trim($_POST["members"]))){
        $members_err = "Please enter number of members.";
    } else{
        $members = trim($_POST["members"]);
    }
    
    // Check input errors before processing
    if(empty($from_err) && empty($to_err) && empty($departure_date_err) && empty($return_date_err) && empty($members_err)){
        // Store search parameters in session
        $_SESSION["search_from"] = $from;
        $_SESSION["search_to"] = $to;
        $_SESSION["search_departure_date"] = $departure_date;
        $_SESSION["search_return_date"] = $return_date;
        $_SESSION["search_members"] = $members;
        
        // Debug: Print session data
        echo "<!-- Debug: Session data after setting -->\n";
        echo "<!-- Session: " . print_r($_SESSION, true) . " -->\n";
        
        // Debug: Check if session data was set
        if(isset($_SESSION["search_from"]) && isset($_SESSION["search_to"])) {
            echo "<!-- Debug: Session data was set successfully -->\n";
        } else {
            echo "<!-- Debug: Failed to set session data -->\n";
        }
        
        // Redirect to booking details page
        header("location: booking_details.php");
        exit(); // Add exit after redirect
    } else {
        // Debug: Print validation errors
        echo "<!-- Debug: Validation errors -->\n";
        echo "<!-- Errors: " . print_r([
            'from_err' => $from_err,
            'to_err' => $to_err,
            'departure_date_err' => $departure_date_err,
            'return_date_err' => $return_date_err,
            'members_err' => $members_err
        ], true) . " -->\n";
    }
    
    // Close connection
    mysqli_close($conn);
}
?> 