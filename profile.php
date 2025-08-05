<?php
// Include config file
require_once "includes/config.php";

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: index.php");
    exit;
}

// Initialize variables
$username = '';
$email = '';
$mobile = '';
$user_details = [
    'full_name' => '',
    'email' => '',
    'phone' => '',
    'gender' => '',
    'date_of_birth' => '',
    'street_address' => '',
    'city' => '',
    'state' => '',
    'zip_code' => ''
];

// Debug: Print session variables
echo "<!-- Debug: Session variables -->\n";
echo "<!-- SESSION ID: " . (isset($_SESSION['id']) ? $_SESSION['id'] : 'not set') . " -->\n";
echo "<!-- SESSION Username: " . (isset($_SESSION['username']) ? $_SESSION['username'] : 'not set') . " -->\n";
echo "<!-- SESSION Email: " . (isset($_SESSION['email']) ? $_SESSION['email'] : 'not set') . " -->\n";
echo "<!-- SESSION Mobile: " . (isset($_SESSION['mobile']) ? $_SESSION['mobile'] : 'not set') . " -->\n";

// Get user information from database
$sql = "SELECT username, email, mobile FROM users WHERE id = ?";
if($stmt = mysqli_prepare($conn, $sql)) {
    mysqli_stmt_bind_param($stmt, "i", $_SESSION["id"]);
    if(mysqli_stmt_execute($stmt)) {
        $result = mysqli_stmt_get_result($stmt);
        if($row = mysqli_fetch_assoc($result)) {
            // Debug: Print database values
            echo "<!-- Debug: Database values -->\n";
            echo "<!-- DB Username: " . ($row['username'] ?? 'null') . " -->\n";
            echo "<!-- DB Email: " . ($row['email'] ?? 'null') . " -->\n";
            echo "<!-- DB Mobile: " . ($row['mobile'] ?? 'null') . " -->\n";
            
            // Set variables directly
            $username = $row['username'];
            $email = $row['email'];
            $mobile = $row['mobile'];
            
            // Update session variables
            $_SESSION['username'] = $username;
            $_SESSION['email'] = $email;
            $_SESSION['mobile'] = $mobile;
        } else {
            echo "<!-- Debug: No user found in database -->\n";
        }
    } else {
        echo "<!-- Debug: Database query failed -->\n";
    }
    mysqli_stmt_close($stmt);
} else {
    echo "<!-- Debug: Failed to prepare statement -->\n";
}

// Debug: Print final user array
echo "<!-- Debug: Final user array -->\n";
echo "<!-- User Username: " . ($username ?? 'null') . " -->\n";
echo "<!-- User Email: " . ($email ?? 'null') . " -->\n";
echo "<!-- User Mobile: " . ($mobile ?? 'null') . " -->\n";

// Get user's bookings
$sql = "SELECT * FROM bookings WHERE user_id = ? ORDER BY booking_date DESC";
if($stmt = mysqli_prepare($conn, $sql)) {
    mysqli_stmt_bind_param($stmt, "i", $_SESSION["id"]);
    if(mysqli_stmt_execute($stmt)) {
        $bookings = mysqli_stmt_get_result($stmt);
    }
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $_SESSION['booking_user_details'] = [
        'full_name' => $_POST['full_name'] ?? '',
        'email' => $_POST['email'] ?? '',
        'phone' => $_POST['phone'] ?? '',
        'gender' => $_POST['gender'] ?? '',
        'date_of_birth' => $_POST['date_of_birth'] ?? '',
        'street_address' => $_POST['street_address'] ?? '',
        'city' => $_POST['city'] ?? '',
        'state' => $_POST['state'] ?? '',
        'zip_code' => $_POST['zip_code'] ?? ''
    ];
    
    // Redirect to prevent form resubmission
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Get user details from session if they exist
if (isset($_SESSION['booking_user_details'])) {
    $user_details = $_SESSION['booking_user_details'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Destin-Ease</title>
    <link rel="stylesheet" href="css/travelindia.css">
    <link rel="stylesheet" href="css/profile.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Header -->
    <?php include 'includes/header.php'; ?>

    <div class="profile-container">
        <div class="profile-header">
            <div class="profile-avatar">
                <i class="fas fa-user-circle"></i>
            </div>
            <div class="profile-info">
                <h1><?php echo htmlspecialchars($username); ?></h1>
                <p><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($email); ?></p>
                <p><i class="fas fa-phone"></i> <?php echo htmlspecialchars($mobile); ?></p>
                <a href="process_logout.php" class="logout-btn" onclick="return confirm('Are you sure you want to logout?');">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>

        <div class="profile-content">
            <div class="profile-section">
                <h2><i class="fas fa-history"></i> Booking History</h2>
                <div class="bookings-list">
                    <?php if(isset($bookings) && mysqli_num_rows($bookings) > 0): ?>
                        <?php while($booking = mysqli_fetch_assoc($bookings)): ?>
                            <div class="booking-card">
                                <div class="booking-header">
                                    <h3>
                                        <?php echo ucfirst(htmlspecialchars($booking['booking_type'])); ?> Booking (ID: <?php echo htmlspecialchars($booking['booking_id']); ?>)
                                    </h3>
                                    <span class="booking-date"><?php echo date('d M Y', strtotime($booking['booking_date'])); ?></span>
                                </div>
                                <div class="booking-details">
                                    <p><i class="fas fa-info-circle"></i> Status: <?php echo htmlspecialchars($booking['status']); ?></p>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p class="no-bookings">No bookings found.</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="profile-section">
                <h2><i class="fas fa-user-edit"></i> Edit Profile</h2>
                <form class="edit-profile-form" action="process_update_profile.php" method="POST">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="mobile">Mobile</label>
                        <input type="tel" id="mobile" name="mobile" value="<?php echo htmlspecialchars($mobile); ?>" required>
                    </div>
                    <button type="submit" class="update-btn">Update Profile</button>
                </form>
            </div>
        </div>
    </div>

    <script src="js/profile.js"></script>
</body>
</html> 