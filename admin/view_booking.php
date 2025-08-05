<?php
session_start();
require_once '../includes/db_connect.php';
require_once 'includes/admin_auth.php';

// Check if booking ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: dashboard.php');
    exit;
}

$booking_id = $_GET['id'];
$booking = null;
$error = null;

try {
    // Get booking details with user information
    $sql = "SELECT b.*, u.username, u.email 
            FROM bookings b 
            JOIN users u ON b.user_id = u.id 
            WHERE b.id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $booking_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $booking = $result->fetch_assoc();
    } else {
        $error = "Booking not found.";
    }
} catch (Exception $e) {
    $error = "An error occurred while fetching booking details.";
    error_log($e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Booking - Admin Dashboard</title>
    <link rel="stylesheet" href="./css/admin.css">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="admin-container">
        <?php include './includes/admin_sidebar.php'; ?>
        
        <div class="admin-content">
            <div class="admin-header">
                <h1>Booking Details</h1>
                <div class="admin-user">
                    Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>
                    <a href="logout.php" class="btn btn-danger">Logout</a>
                </div>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php elseif ($booking): ?>
                <div class="booking-details">
                    <div class="detail-card">
                        <h2>Booking Information</h2>
                        <div class="detail-row">
                            <span class="detail-label">Booking ID:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($booking['id']); ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Booking Type:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($booking['booking_type']); ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Status:</span>
                            <span class="status-badge status-<?php echo $booking['status']; ?>">
                                <?php echo ucfirst($booking['status']); ?>
                            </span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Created At:</span>
                            <span class="detail-value"><?php echo date('F d, Y H:i', strtotime($booking['created_at'])); ?></span>
                        </div>
                    </div>

                    <div class="detail-card">
                        <h2>User Information</h2>
                        <div class="detail-row">
                            <span class="detail-label">Username:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($booking['username']); ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Email:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($booking['email']); ?></span>
                        </div>
                    </div>

                    <div class="detail-card">
                        <h2>Personal Information</h2>
                        <div class="detail-row">
                            <span class="detail-label">Full Name:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($booking['full_name'] ?? 'N/A'); ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Email:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($booking['email'] ?? 'N/A'); ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Phone:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($booking['phone'] ?? 'N/A'); ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Gender:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($booking['gender'] ?? 'N/A'); ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Date of Birth:</span>
                            <span class="detail-value"><?php echo $booking['date_of_birth'] ? date('F d, Y', strtotime($booking['date_of_birth'])) : 'N/A'; ?></span>
                        </div>
                    </div>

                    <div class="detail-card">
                        <h2>Address Information</h2>
                        <div class="detail-row">
                            <span class="detail-label">Street Address:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($booking['street_address'] ?? 'N/A'); ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">City:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($booking['city'] ?? 'N/A'); ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">State:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($booking['state'] ?? 'N/A'); ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">ZIP Code:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($booking['zip_code'] ?? 'N/A'); ?></span>
                        </div>
                    </div>

                    <div class="detail-card">
                        <h2>Train Journey Details</h2>
                        <div class="detail-row">
                            <span class="detail-label">Train Number:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($booking['train_number'] ?? 'N/A'); ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Train Name:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($booking['train_name'] ?? 'N/A'); ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">From Station:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($booking['source_station'] ?? 'N/A'); ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">To Station:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($booking['destination_station'] ?? 'N/A'); ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Departure Time:</span>
                            <span class="detail-value"><?php echo $booking['departure_time'] ? date('h:i A', strtotime($booking['departure_time'])) : 'N/A'; ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Arrival Time:</span>
                            <span class="detail-value"><?php echo $booking['arrival_time'] ? date('h:i A', strtotime($booking['arrival_time'])) : 'N/A'; ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Journey Date:</span>
                            <span class="detail-value"><?php echo $booking['journey_date'] ? date('F d, Y', strtotime($booking['journey_date'])) : 'N/A'; ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Number of Seats:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($booking['seat_count'] ?? 'N/A'); ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Seat Type:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($booking['seat_type'] ?? 'N/A'); ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Fare:</span>
                            <span class="detail-value">₹<?php echo number_format($booking['fare'] ?? 0, 2); ?></span>
                        </div>
                    </div>

                    <div class="action-buttons">
                        <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
                        <?php if ($booking['status'] === 'pending'): ?>
                            <form action="update_booking_status.php" method="POST" style="display: inline;">
                                <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                <input type="hidden" name="status" value="confirmed">
                                <button type="submit" class="btn btn-success">Confirm Booking</button>
                            </form>
                            <form action="update_booking_status.php" method="POST" style="display: inline;">
                                <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                <input type="hidden" name="status" value="cancelled">
                                <button type="submit" class="btn btn-danger">Cancel Booking</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>

<style>
.booking-details {
    padding: 20px;
}

.detail-card {
    background: white;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.detail-card h2 {
    margin-top: 0;
    margin-bottom: 20px;
    color: #333;
    font-size: 1.5em;
}

.detail-row {
    display: flex;
    margin-bottom: 15px;
    padding-bottom: 15px;
    border-bottom: 1px solid #eee;
}

.detail-row:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

.detail-label {
    font-weight: 600;
    width: 150px;
    color: #666;
}

.detail-value {
    flex: 1;
    color: #333;
}

.action-buttons {
    margin-top: 20px;
    display: flex;
    gap: 10px;
}

.btn {
    padding: 8px 16px;
    border-radius: 4px;
    text-decoration: none;
    font-weight: 500;
    cursor: pointer;
    border: none;
}

.btn-secondary {
    background: #6c757d;
    color: white;
}

.btn-success {
    background: #28a745;
    color: white;
}

.btn-danger {
    background: #dc3545;
    color: white;
}

.status-badge {
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 0.9em;
    font-weight: 500;
}

.status-pending {
    background: #fff3cd;
    color: #856404;
}

.status-confirmed {
    background: #d4edda;
    color: #155724;
}

.status-cancelled {
    background: #f8d7da;
    color: #721c24;
}
</style> 