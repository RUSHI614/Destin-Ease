<?php include 'includes/header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Train Search - Destin-Ease</title>
    <link rel="stylesheet" href="css/travelindia.css">
    <link rel="stylesheet" href="css/train.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Video Background -->
    <div class="video-background">
        <video loading="lazy" autoplay muted loop playsinline>
            <source src="Images/airportr-web-ba-v2-4k.mp4" type="video/mp4">
        </video>
    </div>

    <!-- Train Search Form -->
    <div class="getinfo">
        <h2>
            Find Your Perfect
            <span>Train Journey!</span>
        </h2>
        <form class="fromto" action="javascript:void(0);">
            <div class="fromto1">
                <div class="input-box first">
                    <i class="fa-solid fa-train"></i>
                    <input type="text" id="source" placeholder="From Station" required>
                </div>
                <div class="input-box">
                    <i class="fa-solid fa-train"></i>
                    <input type="text" id="destination" placeholder="To Station" required>
                </div>
            </div>
            <button type="button" id="searchTrains">Search Trains</button>
        </form>

        <!-- Train Search Results -->
        <div id="trainResults" class="train-results"></div>
    </div>

    <!-- Confirmation Modal -->
    <div id="confirmationModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Confirm Your Booking</h2>
            <div class="confirmation-details">
                <div class="train-info">
                    <h3 id="confirmTrainName"></h3>
                    <p id="confirmTrainNumber"></p>
                </div>
                <div class="journey-info">
                    <div class="route">
                        <div class="station">
                            <span class="city" id="confirmSource"></span>
                            <span class="time" id="confirmDeparture"></span>
                        </div>
                        <div class="journey-line">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                        <div class="station">
                            <span class="city" id="confirmDestination"></span>
                            <span class="time" id="confirmArrival"></span>
                        </div>
                    </div>
                </div>
                <div class="confirmation-message">
                    <p>Are you sure you want to book this train?</p>
                </div>
                <div class="confirmation-buttons">
                    <button id="confirmBooking" class="confirm-btn">Yes, Book Now</button>
                    <button id="cancelBooking" class="cancel-btn">Cancel</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Login Modal -->
    <?php include 'includes/login_modal.php'; ?>

    <!-- Signin Modal -->
    <?php include 'includes/signin_modal.php'; ?>

    <!-- Forgot Password Modal -->
    <?php include 'includes/forgot_password_modal.php'; ?>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <!-- Scripts -->
    <script src="js/script.js"></script>
    <script src="js/validation.js"></script>
    <script src="js/trainModule.js"></script>
</body>
</html> 