<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if booking was successful
if (!isset($_SESSION['booking_success']) || !isset($_SESSION['booking_id'])) {
    header("Location: index.php");
    exit();
}

// Include database configuration
require_once 'config.php';

// Get booking details
$booking_id = $_SESSION['booking_id'];
$booking = null;
$error = null;

try {
    // Modified SQL query to use the correct booking_id field
    $sql = "SELECT b.*, bd.* 
            FROM bookings b 
            JOIN booking_details bd ON b.id = bd.booking_id 
            WHERE b.booking_id = ?";
    
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        throw new Exception("Error preparing statement: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "i", $booking_id);
    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception("Error executing statement: " . mysqli_stmt_error($stmt));
    }

    $result = mysqli_stmt_get_result($stmt);
    if (!$result) {
        throw new Exception("Error getting result: " . mysqli_error($conn));
    }

    $booking = mysqli_fetch_assoc($result);
    if (!$booking) {
        throw new Exception("No booking found with ID: " . $booking_id);
    }

    // Log the booking data for debugging
    error_log("Booking data retrieved: " . print_r($booking, true));

} catch (Exception $e) {
    $error = $e->getMessage();
    error_log("Error in booking_success.php: " . $error);
}

// Clear the success session data
unset($_SESSION['booking_success']);
unset($_SESSION['booking_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmation - Destin-Ease</title>
    <link rel="stylesheet" href="css/travelindia.css">
    <link rel="stylesheet" href="css/booking-success.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="body">
    <!-- Header -->
    <?php include 'includes/header.php'; ?>

    <!-- Video background -->
    <div class="video-background">
        <video loading="lazy" autoplay muted loop playsinline>
            <source src="Images/airportr-web-ba-v2-4k.mp4" type="video/mp4" />
        </video>
    </div>

    <div class="success-container">
        <i class="fas fa-check-circle success-icon"></i>
        <h1 class="success-title">Booking Confirmed!</h1>
        <p>Thank you for choosing Destin-Ease. Your booking has been successfully processed.</p>
        
        <div class="booking-id">
            Booking ID: <?php 
                if ($booking && isset($booking['booking_id'])) {
                    echo htmlspecialchars($booking['booking_id']);
                } else {
                    echo "Error retrieving booking ID";
                }
            ?>
        </div>

        <div class="booking-details">
            <h3>Booking Details</h3>
            <?php if ($error): ?>
                <div class="error-message" style="color: red; padding: 10px; background: #ffebee; border-radius: 5px; margin: 10px 0;">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($booking): ?>
                <div class="detail-item">
                    <span class="detail-label">Full Name:</span>
                    <span class="detail-value"><?php echo htmlspecialchars($booking['full_name'] ?? 'N/A'); ?></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Email:</span>
                    <span class="detail-value"><?php echo htmlspecialchars($booking['email'] ?? 'N/A'); ?></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Phone:</span>
                    <span class="detail-value"><?php echo htmlspecialchars($booking['phone'] ?? 'N/A'); ?></span>
                </div>
                <?php if ($booking['train_number']): ?>
                <div class="detail-item">
                    <span class="detail-label">Train Number:</span>
                    <span class="detail-value"><?php echo htmlspecialchars($booking['train_number']); ?></span>
                </div>
                <?php endif; ?>
                <?php if ($booking['train_name']): ?>
                <div class="detail-item">
                    <span class="detail-label">Train Name:</span>
                    <span class="detail-value"><?php echo htmlspecialchars($booking['train_name']); ?></span>
                </div>
                <?php endif; ?>
                <?php if ($booking['source_station']): ?>
                <div class="detail-item">
                    <span class="detail-label">From:</span>
                    <span class="detail-value"><?php echo htmlspecialchars($booking['source_station']); ?></span>
                </div>
                <?php endif; ?>
                <?php if ($booking['destination_station']): ?>
                <div class="detail-item">
                    <span class="detail-label">To:</span>
                    <span class="detail-value"><?php echo htmlspecialchars($booking['destination_station']); ?></span>
                </div>
                <?php endif; ?>
                <?php if ($booking['departure_time']): ?>
                <div class="detail-item">
                    <span class="detail-label">Departure Time:</span>
                    <span class="detail-value"><?php echo htmlspecialchars(date('h:i A', strtotime($booking['departure_time']))); ?></span>
                </div>
                <?php endif; ?>
                <?php if ($booking['arrival_time']): ?>
                <div class="detail-item">
                    <span class="detail-label">Arrival Time:</span>
                    <span class="detail-value"><?php echo htmlspecialchars(date('h:i A', strtotime($booking['arrival_time']))); ?></span>
                </div>
                <?php endif; ?>
                <?php if ($booking['journey_date']): ?>
                <div class="detail-item">
                    <span class="detail-label">Journey Date:</span>
                    <span class="detail-value"><?php echo htmlspecialchars(date('d M Y', strtotime($booking['journey_date']))); ?></span>
                </div>
                <?php endif; ?>
                <?php if ($booking['seat_type']): ?>
                <div class="detail-item">
                    <span class="detail-label">Seat Type:</span>
                    <span class="detail-value"><?php echo htmlspecialchars($booking['seat_type']); ?></span>
                </div>
                <?php endif; ?>
                <?php if ($booking['seat_count']): ?>
                <div class="detail-item">
                    <span class="detail-label">Number of Seats:</span>
                    <span class="detail-value"><?php echo htmlspecialchars($booking['seat_count']); ?></span>
                </div>
                <?php endif; ?>
                <?php if ($booking['fare']): ?>
                <div class="detail-item">
                    <span class="detail-label">Total Fare:</span>
                    <span class="detail-value">₹<?php echo number_format($booking['fare'], 2); ?></span>
                </div>
                <?php endif; ?>
                <div class="detail-item">
                    <span class="detail-label">Booking Date:</span>
                    <span class="detail-value"><?php echo htmlspecialchars(date('d M Y', strtotime($booking['booking_date']))); ?></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Status:</span>
                    <span class="detail-value"><?php echo ucfirst(htmlspecialchars($booking['status'] ?? 'N/A')); ?></span>
                </div>
            <?php else: ?>
                <div class="error-message" style="color: red; padding: 10px; background: #ffebee; border-radius: 5px; margin: 10px 0;">
                    Unable to retrieve booking details. Please contact support.
                </div>
            <?php endif; ?>
        </div>

        <div class="action-buttons">
            <a href="index.php" class="btn btn-primary">Book Another Trip</a>
            <a href="contact.php" class="btn btn-secondary">Contact Support</a>
        </div>
    </div>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <!-- Scripts -->
    <script src="js/script.js"></script>
</body>
</html> 