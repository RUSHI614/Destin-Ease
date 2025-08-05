<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once '../includes/db_connect.php';
require_once 'includes/admin_auth.php';

// Get dashboard statistics
$stats = [
    'users' => 0,
    'active_trips' => 0,
    'bookings' => 0,
    'feedback' => 0
];

try {
    // Total registered users
    $sql = "SELECT COUNT(*) as count FROM users";
    $result = $conn->query($sql);
    if ($result) {
        $stats['users'] = $result->fetch_assoc()['count'];
    }

    // Active trips
    $sql = "SELECT COUNT(*) as count FROM bookings WHERE status = 'active'";
    $result = $conn->query($sql);
    if ($result) {
        $stats['active_trips'] = $result->fetch_assoc()['count'];
    }

    // Total bookings
    $sql = "SELECT COUNT(*) as count FROM bookings";
    $result = $conn->query($sql);
    if ($result) {
        $stats['bookings'] = $result->fetch_assoc()['count'];
    }

    // Recent feedback
    $sql = "SELECT COUNT(*) as count FROM feedback WHERE status = 'pending'";
    $result = $conn->query($sql);
    if ($result) {
        $stats['feedback'] = $result->fetch_assoc()['count'];
    }

    // Get recent bookings
    $sql = "SELECT b.*, u.username 
            FROM bookings b 
            JOIN users u ON b.user_id = u.id 
            ORDER BY b.created_at DESC 
            LIMIT 5";
    $recent_bookings = $conn->query($sql);

    // Get recent feedback
    $sql = "SELECT f.*, u.username 
            FROM feedback f 
            JOIN users u ON f.user_id = u.id 
            ORDER BY f.created_at DESC 
            LIMIT 5";
    $recent_feedback = $conn->query($sql);
} catch (Exception $e) {
    // Log error and show user-friendly message
    error_log("Dashboard Error: " . $e->getMessage());
    $error_message = "An error occurred while loading the dashboard. Please try again later.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Destin-ease</title>
    <link rel="stylesheet" href="./css/admin.css">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="admin-container">
        <?php include './includes/admin_sidebar.php'; ?>
        
        <div class="admin-content">
            <div class="admin-header">
                <h1>Dashboard</h1>
                <div class="admin-user">
                    Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>
                    <a href="logout.php" class="btn btn-danger">Logout</a>
                </div>
            </div>

            <?php if (isset($error_message)): ?>
                <div class="alert alert-danger">
                    <?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>

            <div class="dashboard-cards">
                <div class="card">
                    <div class="card-header">
                        <span class="card-title">Total Users</span>
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="card-value"><?php echo $stats['users']; ?></div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <span class="card-title">Active Trips</span>
                        <i class="fas fa-plane"></i>
                    </div>
                    <div class="card-value"><?php echo $stats['active_trips']; ?></div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <span class="card-title">Total Bookings</span>
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="card-value"><?php echo $stats['bookings']; ?></div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <span class="card-title">Pending Feedback</span>
                        <i class="fas fa-comments"></i>
                    </div>
                    <div class="card-value"><?php echo $stats['feedback']; ?></div>
                </div>
            </div>

            <div class="dashboard-sections">
                <div class="section">
                    <h2>Recent Bookings</h2>
                    <div class="table-responsive">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($recent_bookings && $recent_bookings->num_rows > 0): ?>
                                    <?php while ($booking = $recent_bookings->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($booking['username']); ?></td>
                                        <td><?php echo htmlspecialchars($booking['booking_type']); ?></td>
                                        <td>
                                            <span class="status-badge status-<?php echo $booking['status']; ?>">
                                                <?php echo ucfirst($booking['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('M d, Y', strtotime($booking['created_at'])); ?></td>
                                        <td>
                                            <a href="view_booking.php?id=<?php echo $booking['id']; ?>" class="btn btn-primary btn-sm">View</a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center">No recent bookings found</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="section">
                    <h2>Recent Feedback</h2>
                    <div class="table-responsive">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Subject</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($recent_feedback && $recent_feedback->num_rows > 0): ?>
                                    <?php while ($feedback = $recent_feedback->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($feedback['username']); ?></td>
                                        <td><?php echo htmlspecialchars($feedback['subject']); ?></td>
                                        <td>
                                            <span class="status-badge status-<?php echo $feedback['status']; ?>">
                                                <?php echo ucfirst($feedback['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('M d, Y', strtotime($feedback['created_at'])); ?></td>
                                        <td>
                                            <a href="view_feedback.php?id=<?php echo $feedback['id']; ?>" class="btn btn-primary btn-sm">View</a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center">No recent feedback found</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html> 