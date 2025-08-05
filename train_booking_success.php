<?php
// train_booking_success.php
session_start();
require_once 'includes/db_connect.php';

function writeLog($message) {
    $logFile = __DIR__ . '/booking_debug.log';
    $timestamp = date('Y-m-d H:i:s');
    $logMessage = "[$timestamp] $message\n";
    file_put_contents($logFile, $logMessage, FILE_APPEND);
}

$booking_id = isset($_GET['booking_id']) ? intval($_GET['booking_id']) : 0;
$booking = null;
$error = null;

writeLog('train_booking_success.php loaded with booking_id: ' . $booking_id);

if ($booking_id > 0) {
    writeLog('Fetching booking details for ID: ' . $booking_id);
    $sql = "SELECT * FROM booking_details WHERE booking_id = ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $booking_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows > 0) {
        $booking = $result->fetch_assoc();
        writeLog('Booking details found: ' . json_encode($booking));
    } else {
        $error = "Booking not found.";
        writeLog('Booking not found for ID: ' . $booking_id);
    }
    $stmt->close();
} else {
    $error = "Invalid booking ID.";
    writeLog('Invalid booking ID received: ' . $booking_id);
}

// Check if booking details exist in session
if (!isset($_SESSION['booking_details'])) {
    header("Location: trains.php");
    exit;
}

$booking = $_SESSION['booking_details'];
$error = $_SESSION['booking_error'] ?? null;

// Clear booking details from session after displaying
unset($_SESSION['booking_details']);
unset($_SESSION['booking_error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmation - Destin-Ease</title>
    <link rel="stylesheet" href="css/travelindia.css">
    <link rel="stylesheet" href="css/train.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .confirmation-container {
            max-width: 800px;
            margin: 40px auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        .success-animation {
            margin: 20px auto;
            width: 80px;
            height: 80px;
        }
        .checkmark {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: block;
            stroke-width: 2;
            stroke: #4CAF50;
            stroke-miterlimit: 10;
            box-shadow: inset 0px 0px 0px #4CAF50;
            animation: fill .4s ease-in-out .4s forwards, scale .3s ease-in-out .9s both;
        }
        .checkmark circle {
            stroke-dasharray: 166;
            stroke-dashoffset: 166;
            stroke-width: 2;
            stroke-miterlimit: 10;
            stroke: #4CAF50;
            fill: none;
            animation: stroke 0.6s cubic-bezier(0.65, 0, 0.45, 1) forwards;
        }
        .checkmark path {
            transform-origin: 50% 50%;
            stroke-dasharray: 48;
            stroke-dashoffset: 48;
            animation: stroke 0.3s cubic-bezier(0.65, 0, 0.45, 1) 0.8s forwards;
        }
        @keyframes stroke {
            100% { stroke-dashoffset: 0; }
        }
        @keyframes scale {
            0%, 100% { transform: none; }
            50% { transform: scale3d(1.1, 1.1, 1); }
        }
        @keyframes fill {
            100% { box-shadow: inset 0px 0px 0px 30px #4CAF50; }
        }
        .confirmation-title {
            font-size: 2em;
            color: #333;
            margin: 20px 0;
        }
        .confirmation-details {
            text-align: left;
            margin: 30px 0;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .detail-label {
            color: #666;
            font-weight: 500;
        }
        .detail-value {
            color: #333;
            font-weight: 600;
        }
        .back-btn {
            display: inline-block;
            padding: 12px 24px;
            background: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .back-btn:hover {
            background: #45a049;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="confirmation-container">
        <div class="success-animation">
            <svg class="checkmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
                <circle cx="26" cy="26" r="25" fill="none"/>
                <path fill="none" stroke="#4CAF50" stroke-width="5" stroke-linecap="round" stroke-linejoin="round" d="M14 27l7 7 16-16"/>
            </svg>
        </div>
        
        <div class="confirmation-title">Booking Confirmed!</div>
        <p>Thank you for booking with Destin-Ease. Your train booking is successful.</p>

        <?php if ($error): ?>
            <div style="color: red; margin: 1rem 0; font-weight: bold;">Error: <?php echo htmlspecialchars($error); ?></div>
        <?php elseif ($booking): ?>
            <div class="confirmation-details">
                <h3>Booking Details</h3>
                <div class="detail-row">
                    <span class="detail-label">Booking ID:</span>
                    <span class="detail-value"><?php echo htmlspecialchars($booking['booking_id']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Full Name:</span>
                    <span class="detail-value"><?php echo htmlspecialchars($booking['full_name']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Email:</span>
                    <span class="detail-value"><?php echo htmlspecialchars($booking['email']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Phone:</span>
                    <span class="detail-value"><?php echo htmlspecialchars($booking['phone']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Train Number:</span>
                    <span class="detail-value"><?php echo htmlspecialchars($booking['train_number']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Train Name:</span>
                    <span class="detail-value"><?php echo htmlspecialchars($booking['train_name']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">From:</span>
                    <span class="detail-value"><?php echo htmlspecialchars($booking['source']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">To:</span>
                    <span class="detail-value"><?php echo htmlspecialchars($booking['destination']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Departure:</span>
                    <span class="detail-value"><?php echo htmlspecialchars($booking['departure_time']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Arrival:</span>
                    <span class="detail-value"><?php echo htmlspecialchars($booking['arrival_time']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Journey Date:</span>
                    <span class="detail-value"><?php echo htmlspecialchars($booking['journey_date']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Seat Type:</span>
                    <span class="detail-value"><?php echo htmlspecialchars($booking['seat_type']); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Fare:</span>
                    <span class="detail-value">₹<?php echo htmlspecialchars($booking['fare']); ?></span>
                </div>
            </div>
        <?php endif; ?>

        <a href="trains.php" class="back-btn">Book Another Train</a>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>
</html> 