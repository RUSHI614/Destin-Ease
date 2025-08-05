<?php
// At the very top of the file
error_log("process_booking.php started");

// Prevent caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT"); // Date in the past

// Start output buffering
ob_start();

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Create a log file
$logFile = 'booking_debug.log';
function writeLog($message) {
    global $logFile;
    $timestamp = date('Y-m-d H:i:s');
    $logMessage = "[$timestamp] $message\n";
    file_put_contents($logFile, $logMessage, FILE_APPEND);
    error_log($logMessage); // Also log to PHP error log
}

// Clear the log file at the start of each request
file_put_contents($logFile, "=== New Booking Request ===\n");

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
    writeLog("Session started");
}

// Debug: Log all incoming data
writeLog("REQUEST_METHOD: " . $_SERVER["REQUEST_METHOD"]);
writeLog("POST data: " . print_r($_POST, true));
writeLog("SESSION data: " . print_r($_SESSION, true));

// More detailed session debugging
writeLog("Session status: " . session_status());
writeLog("Session ID: " . session_id());
writeLog("Session loggedin value type: " . gettype($_SESSION['loggedin']));
writeLog("Session loggedin value: " . var_export($_SESSION['loggedin'], true));

// Check if user is logged in - modified check
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] != 1) {  // Changed !== to !=
    writeLog("Login check failed. Session loggedin value: " . var_export($_SESSION['loggedin'], true));
    $_SESSION['booking_error'] = "Please log in to complete your booking.";
    $_SESSION['redirect_after_login'] = 'booking_details.php';
    header("Location: index.php?show_login=1");
    exit();
}

writeLog("Login check passed. Proceeding with booking...");

// Get user ID from session
$user_id = $_SESSION['id'];
writeLog("User ID from session: " . $user_id);

// Regenerate session ID periodically to prevent session fixation
if (!isset($_SESSION['last_regeneration']) || 
    time() - $_SESSION['last_regeneration'] > 1800) { // 30 minutes
    session_regenerate_id(true);
    $_SESSION['last_regeneration'] = time();
    writeLog("Session ID regenerated");
}

// Set content type
header("Content-Type: text/html; charset=UTF-8");

writeLog("Request Method: " . $_SERVER["REQUEST_METHOD"]);
writeLog("POST Data: " . print_r($_POST, true));
writeLog("Session Data: " . print_r($_SESSION, true));

// Include database configuration
require_once 'config.php';
writeLog("Database configuration included");

// Verify database connection
if (!$conn) {
    writeLog("Database connection failed: " . mysqli_connect_error());
    $_SESSION['booking_error'] = "Database connection error. Please try again later.";
    header("Location: booking_details.php");
    exit();
}
writeLog("Database connection successful");

// Function to sanitize input data
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    writeLog("Processing POST request");
    writeLog("Raw POST data: " . file_get_contents('php://input'));
    
    try {
        writeLog("Starting transaction");
        mysqli_begin_transaction($conn);

        // Validate and sanitize form data
        $full_name = isset($_POST['full_name']) ? sanitize_input($_POST['full_name']) : '';
        $email = isset($_POST['email']) ? sanitize_input($_POST['email']) : '';
        $phone = isset($_POST['phone']) ? sanitize_input($_POST['phone']) : '';
        $gender = isset($_POST['gender']) ? sanitize_input($_POST['gender']) : '';
        $dob = isset($_POST['dob']) ? sanitize_input($_POST['dob']) : '';
        $street = isset($_POST['street']) ? sanitize_input($_POST['street']) : '';
        $city = isset($_POST['city']) ? sanitize_input($_POST['city']) : '';
        $state = isset($_POST['state']) ? sanitize_input($_POST['state']) : '';
        $zip = isset($_POST['zip']) ? sanitize_input($_POST['zip']) : '';

        writeLog("Sanitized form data:");
        writeLog("Full Name: " . $full_name);
        writeLog("Email: " . $email);
        writeLog("Phone: " . $phone);
        writeLog("Gender: " . $gender);
        writeLog("DOB: " . $dob);
        writeLog("Street: " . $street);
        writeLog("City: " . $city);
        writeLog("State: " . $state);
        writeLog("ZIP: " . $zip);

        // Validate required fields
        $required_fields = [
            'full_name' => 'Full Name',
            'email' => 'Email',
            'phone' => 'Phone Number',
            'gender' => 'Gender',
            'dob' => 'Date of Birth',
            'street' => 'Street Address',
            'city' => 'City',
            'state' => 'State',
            'zip' => 'ZIP Code'
        ];

        $errors = [];
        foreach ($required_fields as $field => $label) {
            if (empty($_POST[$field])) {
                $errors[] = "$label is required";
                writeLog("Validation error: $label is empty");
            }
        }

        // Validate email format
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Invalid email format";
        }

        if (!empty($errors)) {
            throw new Exception(implode("<br>", $errors));
        }

        // Get search parameters from session
        if (!isset($_SESSION['search_from']) || !isset($_SESSION['search_to'])) {
            throw new Exception("Session data not found. Please start a new search.");
        }

        // Generate a unique booking ID (using only numbers to match int(11) type)
        $booking_id = (int)(time() . rand(100, 999));
        writeLog("Generated Booking ID: $booking_id");

        // Validate gender value
        $valid_genders = ['male', 'female', 'other', 'prefer_not_to_say'];
        if (!in_array($gender, $valid_genders)) {
            throw new Exception("Invalid gender value. Please select a valid option.");
        }

        // Insert into bookings table using the logged-in user's ID
        $booking_sql = "INSERT INTO bookings (user_id, booking_type, booking_id, booking_date, status) 
                       VALUES (?, 'train', ?, CURDATE(), 'pending')";
        
        writeLog("Preparing booking SQL: " . $booking_sql);
        $stmt = mysqli_prepare($conn, $booking_sql);
        if (!$stmt) {
            writeLog("Error preparing booking statement: " . mysqli_error($conn));
            throw new Exception("Error preparing booking statement: " . mysqli_error($conn));
        }

        writeLog("Binding booking parameters: user_id=$user_id, booking_id=$booking_id");
        if (!mysqli_stmt_bind_param($stmt, "ii", $user_id, $booking_id)) {
            writeLog("Error binding booking parameters: " . mysqli_stmt_error($stmt));
            throw new Exception("Error binding booking parameters: " . mysqli_stmt_error($stmt));
        }
        
        writeLog("Executing booking insert");
        if (!mysqli_stmt_execute($stmt)) {
            $error = mysqli_error($conn);
            writeLog("MySQL Error during booking insert: " . $error);
            throw new Exception("Error inserting booking: " . $error);
        }

        $last_booking_id = mysqli_insert_id($conn);
        writeLog("Last Inserted Booking ID: $last_booking_id");

        if (!$last_booking_id) {
            writeLog("Failed to get last inserted booking ID");
            throw new Exception("Failed to get last inserted booking ID");
        }

        // Insert into booking_details table with train-specific fields
        $details_sql = "INSERT INTO booking_details (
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
        
        writeLog("Preparing details SQL: " . $details_sql);
        $stmt = mysqli_prepare($conn, $details_sql);
        if (!$stmt) {
            writeLog("Error preparing details statement: " . mysqli_error($conn));
            throw new Exception("Error preparing details statement: " . mysqli_error($conn));
        }

        // Get train details from session
        $train_number = $_SESSION['train_number'] ?? null;
        $train_name = $_SESSION['train_name'] ?? null;
        $source_station = $_SESSION['search_from'] ?? null;
        $destination_station = $_SESSION['search_to'] ?? null;
        $departure_time = $_SESSION['departure_time'] ?? null;
        $arrival_time = $_SESSION['arrival_time'] ?? null;
        $journey_date = $_SESSION['search_departure_date'] ?? null;
        $seat_count = $_SESSION['search_members'] ?? 1;
        $seat_type = $_SESSION['seat_type'] ?? 'Sleeper Class';
        $fare = $_SESSION['fare'] ?? 0.00;

        // Convert date string to MySQL date format
        $dob_date = date('Y-m-d', strtotime($dob));
        writeLog("Converted DOB to MySQL format: $dob_date");

        // Convert time strings to MySQL time format if they exist
        if ($departure_time) {
            $departure_time = date('H:i:s', strtotime($departure_time));
        }
        if ($arrival_time) {
            $arrival_time = date('H:i:s', strtotime($arrival_time));
        }
        if ($journey_date) {
            $journey_date = date('Y-m-d', strtotime($journey_date));
        }

        writeLog("Binding details parameters");
        if (!mysqli_stmt_bind_param($stmt, "isssssssssssssssssds", 
            $last_booking_id,
            $full_name,
            $email,
            $phone,
            $gender,
            $dob_date,
            $street,
            $city,
            $state,
            $zip,
            $train_number,
            $train_name,
            $source_station,
            $destination_station,
            $departure_time,
            $arrival_time,
            $journey_date,
            $seat_count,
            $seat_type,
            $fare
        )) {
            writeLog("Error binding details parameters: " . mysqli_stmt_error($stmt));
            throw new Exception("Error binding details parameters: " . mysqli_stmt_error($stmt));
        }

        writeLog("Executing details insert");
        if (!mysqli_stmt_execute($stmt)) {
            $error = mysqli_error($conn);
            writeLog("MySQL Error during details insert: " . $error);
            throw new Exception("Error inserting booking details: " . $error);
        }

        writeLog("Successfully inserted booking details");
        mysqli_commit($conn);
        writeLog("Transaction committed successfully");

        // Clear the search session data
        unset($_SESSION['search_from']);
        unset($_SESSION['search_to']);
        unset($_SESSION['search_departure_date']);
        unset($_SESSION['search_return_date']);
        unset($_SESSION['search_members']);

        // Set success message
        $_SESSION['booking_success'] = true;
        $_SESSION['booking_id'] = $booking_id;
        $_SESSION['debug_info'] = [
            'booking_id' => $booking_id,
            'last_inserted_id' => $last_booking_id,
            'user_id' => $user_id,
            'form_data' => $_POST
        ];

        writeLog("Redirecting to booking_success.php");
        
        // Clear output buffer and set headers before redirect
        ob_end_clean();
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Location: booking_success.php");
        exit();

    } catch (Exception $e) {
        writeLog("Error occurred: " . $e->getMessage());
        writeLog("Stack trace: " . $e->getTraceAsString());
        
        mysqli_rollback($conn);
        writeLog("Transaction rolled back");
        
        $_SESSION['booking_error'] = $e->getMessage();
        $_SESSION['debug_info'] = [
            'error' => $e->getMessage(),
            'post_data' => $_POST,
            'session_data' => $_SESSION
        ];
        
        // Clear output buffer and set headers before redirect
        ob_end_clean();
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Location: booking_details.php");
        exit();
    }
} else {
    writeLog("Invalid request method: " . $_SERVER["REQUEST_METHOD"]);
    $_SESSION['booking_error'] = "Invalid request method";
    ob_end_clean();
    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Location: booking_details.php");
    exit();
}

// If we get here, something went wrong
writeLog("Unexpected end of script");
ob_end_clean();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Location: booking_details.php");
exit();
?> 