<?php
require_once 'config.php';

// Get destination name from URL
$destination_name = isset($_GET['name']) ? $_GET['name'] : '';

// Fetch destination details from database
$sql = "SELECT * FROM destinations WHERE name = ? AND status = 'active'";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $destination_name);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$destination = mysqli_fetch_assoc($result);

// If destination not found, redirect to destinations page
if (!$destination) {
    header("Location: destinations.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Destination Details - Destin-Ease</title>
    <link rel="stylesheet" href="css/travelindia.css">
    <link rel="stylesheet" href="css/destination-details.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Header -->
    <?php include 'includes/header.php'; ?>

    <!-- Destination Hero Section -->
    <div class="destination-hero">
        <img src="Images/<?php echo htmlspecialchars($destination['banner_image']); ?>" alt="<?php echo htmlspecialchars($destination['name']); ?>">
        <div class="destination-hero-overlay">
            <h1><?php echo htmlspecialchars($destination['name']); ?><?php echo $destination['state'] ? ' - ' . htmlspecialchars($destination['state']) : ''; ?></h1>
        </div>
    </div>

    <!-- Destination Content -->
    <div class="destination-content">
        <div class="destination-info">
            <div class="info-grid">
                <div class="info-item">
                    <i class="fas fa-calendar-alt"></i>
                    <h3>Best Time to Visit</h3>
                    <p><?php echo htmlspecialchars($destination['best_time']); ?></p>
                </div>
                <div class="info-item">
                    <i class="fas fa-clock"></i>
                    <h3>Recommended Duration</h3>
                    <p><?php echo htmlspecialchars($destination['duration']); ?></p>
                </div>
                <div class="info-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <h3>Location</h3>
                    <p><?php echo htmlspecialchars($destination['state']); ?></p>
                </div>
            </div>

            <div class="description">
                <?php echo nl2br(htmlspecialchars($destination['description'])); ?>
            </div>

            <div class="highlights-section">
                <h2>Trip Highlights</h2>
                <p><?php echo nl2br(htmlspecialchars($destination['highlights'])); ?></p>
            </div>

            <div class="places-section">
                <h2>Must Visit Places</h2>
                <ul class="places-list">
                    <?php
                    $places = explode(',', $destination['places']);
                    foreach ($places as $place) {
                        echo '<li>' . htmlspecialchars(trim($place)) . '</li>';
                    }
                    ?>
                </ul>
            </div>
        </div>

        <div class="book-now-section">
            <a href="index.php?location=<?php echo urlencode($destination['name']); ?>" class="book-now-button">Book Now</a>
        </div>
    </div>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <!-- Scripts -->
    <script src="js/script.js"></script>
</body>
</html> 