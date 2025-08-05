<?php
session_start();
include 'config.php';

// Check if user is logged in
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}

// Add this at the top of the file, after session_start()
function writeLog($message) {
    $logFile = __DIR__ . '/booking_debug.log';
    $timestamp = date('Y-m-d H:i:s');
    $logMessage = "[$timestamp] $message\n";
    file_put_contents($logFile, $logMessage, FILE_APPEND);
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    writeLog('POST request received in process_train_booking.php');
    
    // Validate required fields
    $required_fields = [
        'train_number', 'train_name', 'source', 'destination', 
        'departure_time', 'arrival_time', 'journey_date', 'seat_type',
        'full_name', 'email', 'phone', 'gender', 'date_of_birth',
        'street_address', 'city', 'state', 'zip_code'
    ];

    $missing_fields = [];
    foreach ($required_fields as $field) {
        if (empty($_POST[$field])) {
            $missing_fields[] = $field;
        }
    }

    if (!empty($missing_fields)) {
        writeLog('Missing required fields: ' . implode(', ', $missing_fields));
        $_SESSION['booking_error'] = "Please fill in all required fields.";
        header("Location: train_booking_form.php");
        exit;
    }
    
    // Get form data
    $train_number = $_POST['train_number'];
    $train_name = $_POST['train_name'];
    $source = $_POST['source'];
    $destination = $_POST['destination'];
    $departure_time = $_POST['departure_time'];
    $arrival_time = $_POST['arrival_time'];
    $journey_date = $_POST['journey_date'];
    $seat_type = $_POST['seat_type'];
    $user_id = $_SESSION['id'];

    // Get user details from form
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];
    $date_of_birth = $_POST['date_of_birth'];
    $street_address = $_POST['street_address'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $zip_code = $_POST['zip_code'];

    writeLog('Form data received: ' . json_encode($_POST));

    try {
        // Start transaction
        $conn->begin_transaction();

        // Generate booking ID
        $booking_id = (int)(time() . rand(100, 999));
        writeLog("Generated Booking ID: $booking_id");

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

        // Insert into booking_details table
        $sql = "INSERT INTO booking_details (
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

        writeLog('Preparing SQL statement: ' . $sql);

        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            writeLog('Error preparing statement: ' . $conn->error);
            throw new Exception("Error preparing statement: " . $conn->error);
        }

        $seat_count = 1; // Set seat count to 1
        
        $stmt->bind_param(
            "issssssssssssssssissd",
            $booking_id,
            $full_name,
            $email,
            $phone,
            $gender,
            $date_of_birth,
            $street_address,
            $city,
            $state,
            $zip_code,
            $train_number,
            $train_name,
            $source,
            $destination,
            $departure_time,
            $arrival_time,
            $journey_date,
            $seat_count,
            $seat_type,
            $total_fare
        );

        if (!$stmt->execute()) {
            writeLog('Error executing statement: ' . $stmt->error);
            throw new Exception("Error executing statement: " . $stmt->error);
        }

        // Update available seats in trains_1 table
        $update_seats = "UPDATE trains_1 SET available_seats = available_seats - 1 WHERE train_number = ?";
        $update_stmt = $conn->prepare($update_seats);
        $update_stmt->bind_param("i", $train_number);
        
        if (!$update_stmt->execute()) {
            writeLog('Error updating seats: ' . $update_stmt->error);
            throw new Exception("Error updating seats: " . $update_stmt->error);
        }

        // Commit transaction
        $conn->commit();

        // Store booking details in session for confirmation page
        $_SESSION['booking_details'] = [
            'booking_id' => $booking_id,
            'train_number' => $train_number,
            'train_name' => $train_name,
            'source' => $source,
            'destination' => $destination,
            'departure_time' => $departure_time,
            'arrival_time' => $arrival_time,
            'journey_date' => $journey_date,
            'seat_type' => $seat_type,
            'fare' => $total_fare,
            'full_name' => $full_name,
            'email' => $email,
            'phone' => $phone
        ];

        // Redirect to confirmation page
        header("Location: train_booking_success.php");
        exit();

    } catch (Exception $e) {
        // Rollback transaction on error
        $conn->rollback();
        writeLog('Error in booking process: ' . $e->getMessage());
        $_SESSION['booking_error'] = "Failed to process booking: " . $e->getMessage();
        header("Location: train_booking_form.php");
        exit();
    }
} else {
    writeLog('Not a POST request, redirecting to train_booking_form.php');
    // If not POST request, redirect to train booking form
    header("Location: train_booking_form.php");
    exit();
}
?> 