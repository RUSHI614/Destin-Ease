<?php
session_start();
require_once 'includes/db_connect.php';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Get form data
$from = $_POST['from'] ?? '';
$to = $_POST['to'] ?? '';
$departure_date = $_POST['departure_date'] ?? '';
$passengers = $_POST['passengers'] ?? 1;

// Log the received data for debugging
error_log("Search parameters - From: $from, To: $to, Date: $departure_date, Passengers: $passengers");

// Validate inputs
if (empty($from) || empty($to) || empty($departure_date)) {
    error_log("Missing required fields");
    header('Location: trains.php?error=missing_fields');
    exit;
}

try {
    // First, let's check if the trains_1 table has any data
    $check_sql = "SELECT COUNT(*) as count FROM trains_1";
    $check_result = $conn->query($check_sql);
    $row = $check_result->fetch_assoc();
    error_log("Total trains in database: " . $row['count']);

    // Search for available trains with case-insensitive comparison
    $stmt = $conn->prepare("
        SELECT train_number, train_name, source, destination, 
               departure_time, arrival_time, available_seats 
        FROM trains_1 
        WHERE LOWER(source) = LOWER(?) 
        AND LOWER(destination) = LOWER(?) 
        AND available_seats >= ?
        ORDER BY departure_time
    ");
    
    if (!$stmt) {
        error_log("Prepare failed: " . $conn->error);
        throw new Exception("Database error: " . $conn->error);
    }
    
    $stmt->bind_param("ssi", $from, $to, $passengers);
    
    if (!$stmt->execute()) {
        error_log("Execute failed: " . $stmt->error);
        throw new Exception("Database error: " . $stmt->error);
    }
    
    $result = $stmt->get_result();
    $trains = $result->fetch_all(MYSQLI_ASSOC);
    
    // Log the query results for debugging
    error_log("Found " . count($trains) . " trains matching the criteria");
    if (count($trains) === 0) {
        error_log("No trains found for: From=$from, To=$to, Passengers=$passengers");
    }
    
} catch (Exception $e) {
    error_log("Error searching trains: " . $e->getMessage());
    header('Location: trains.php?error=search_failed');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Trains - Destin-Ease</title>
    <link rel="stylesheet" href="css/travelindia.css">
    <link rel="stylesheet" href="css/train.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Header -->
    <?php include 'includes/header.php'; ?>

    <!-- Video Background -->
    <div class="video-background">
        <video loading="lazy" autoplay muted loop playsinline>
            <source src="Images/airportr-web-ba-v2-4k.mp4" type="video/mp4">
        </video>
    </div>

    <!-- Available Trains Section -->
    <div class="getinfo">
        <h2>
            Available Trains
            <span>for Your Journey</span>
        </h2>
        
        <?php if (empty($trains)): ?>
            <div class="no-trains">
                <p>No trains found for this route. Please try different stations or date.</p>
                <p>Debug info: Searching from <?php echo htmlspecialchars($from); ?> to <?php echo htmlspecialchars($to); ?></p>
                <a href="trains.php" class="back-btn">Back to Search</a>
            </div>
        <?php else: ?>
            <div class="trains-container">
                <?php foreach ($trains as $train): ?>
                    <div class="train-card">
                        <div class="train-header">
                            <h4><?php echo htmlspecialchars($train['train_name']); ?></h4>
                            <span class="train-number">#<?php echo htmlspecialchars($train['train_number']); ?></span>
                        </div>
                        <div class="train-details">
                            <div class="route">
                                <div class="station">
                                    <span class="time"><?php echo htmlspecialchars($train['departure_time']); ?></span>
                                    <span class="city"><?php echo htmlspecialchars($train['source']); ?></span>
                                </div>
                                <div class="journey-line">
                                    <i class="fas fa-arrow-right"></i>
                                </div>
                                <div class="station">
                                    <span class="time"><?php echo htmlspecialchars($train['arrival_time']); ?></span>
                                    <span class="city"><?php echo htmlspecialchars($train['destination']); ?></span>
                                </div>
                            </div>
                            <div class="seats">
                                <i class="fas fa-chair"></i>
                                <span><?php echo htmlspecialchars($train['available_seats']); ?> seats available</span>
                            </div>
                            <form action="train_booking_form.php" method="POST" class="booking-form">
                                <input type="hidden" name="train_number" value="<?php echo htmlspecialchars($train['train_number']); ?>">
                                <input type="hidden" name="train_name" value="<?php echo htmlspecialchars($train['train_name']); ?>">
                                <input type="hidden" name="source" value="<?php echo htmlspecialchars($train['source']); ?>">
                                <input type="hidden" name="destination" value="<?php echo htmlspecialchars($train['destination']); ?>">
                                <input type="hidden" name="departure_time" value="<?php echo htmlspecialchars($train['departure_time']); ?>">
                                <input type="hidden" name="arrival_time" value="<?php echo htmlspecialchars($train['arrival_time']); ?>">
                                <input type="hidden" name="journey_date" value="<?php echo htmlspecialchars($departure_date); ?>">
                                <button type="submit" class="book-btn">Book Now</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="back-to-search">
                <a href="trains.php" class="back-btn" onclick="return confirm('Are you sure you want to go back to search?');">
                    <i class="fas fa-arrow-left"></i> Back to Search
                </a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <!-- Scripts -->
    <script src="js/script.js"></script>
    <script src="js/validation.js"></script>
    <script>
        // Add smooth scrolling for better UX
        document.querySelector('.back-btn').addEventListener('click', function(e) {
            e.preventDefault();
            const href = this.getAttribute('href');
            if (confirm('Are you sure you want to go back to search?')) {
                window.location.href = href;
            }
        });
    </script>
</body>
</html> 