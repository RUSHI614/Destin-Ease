<?php
session_start();
require_once 'includes/db_connect.php';

// Check if user is logged in
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}

// Get train details from POST data
$train_number = $_POST['train_number'] ?? '';
$train_name = $_POST['train_name'] ?? '';
$source = $_POST['source'] ?? '';
$destination = $_POST['destination'] ?? '';
$departure_time = $_POST['departure_time'] ?? '';
$arrival_time = $_POST['arrival_time'] ?? '';
$journey_date = $_POST['journey_date'] ?? '';

// Store train details in session for later use
$_SESSION['train_details'] = [
    'train_number' => $train_number,
    'train_name' => $train_name,
    'source' => $source,
    'destination' => $destination,
    'departure_time' => $departure_time,
    'arrival_time' => $arrival_time,
    'journey_date' => $journey_date
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete Your Booking - Destin-Ease</title>
    <link rel="stylesheet" href="css/travelindia.css">
    <link rel="stylesheet" href="css/train.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .booking-form-container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #333;
            font-weight: 500;
        }
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1em;
        }
        .train-summary {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .submit-btn {
            background: #4CAF50;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1.1em;
            width: 100%;
            transition: background-color 0.2s ease;
        }
        .submit-btn:hover {
            background: #45a049;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="booking-form-container">
        <h2>Complete Your Booking</h2>
        
        <?php if (isset($_SESSION['booking_error'])): ?>
            <div class="alert alert-danger">
                <?php 
                echo $_SESSION['booking_error'];
                unset($_SESSION['booking_error']);
                ?>
            </div>
        <?php endif; ?>

        <div class="train-summary">
            <h3>Train Details</h3>
            <p><strong>Train:</strong> <?php echo htmlspecialchars($train_name); ?> (#<?php echo htmlspecialchars($train_number); ?>)</p>
            <p><strong>From:</strong> <?php echo htmlspecialchars($source); ?> (<?php echo htmlspecialchars($departure_time); ?>)</p>
            <p><strong>To:</strong> <?php echo htmlspecialchars($destination); ?> (<?php echo htmlspecialchars($arrival_time); ?>)</p>
            <p><strong>Date:</strong> <?php echo htmlspecialchars($journey_date); ?></p>
        </div>

        <form action="process_train_booking.php" method="POST" id="bookingForm">
            <input type="hidden" name="train_number" value="<?php echo htmlspecialchars($train_number); ?>">
            <input type="hidden" name="train_name" value="<?php echo htmlspecialchars($train_name); ?>">
            <input type="hidden" name="source" value="<?php echo htmlspecialchars($source); ?>">
            <input type="hidden" name="destination" value="<?php echo htmlspecialchars($destination); ?>">
            <input type="hidden" name="departure_time" value="<?php echo htmlspecialchars($departure_time); ?>">
            <input type="hidden" name="arrival_time" value="<?php echo htmlspecialchars($arrival_time); ?>">
            <input type="hidden" name="journey_date" value="<?php echo htmlspecialchars($journey_date); ?>">

            <div class="form-group">
                <label for="seat_type">Select Seat Type</label>
                <select name="seat_type" id="seat_type" required>
                    <option value="">Select a seat type</option>
                    <option value="AC First Class">AC First Class</option>
                    <option value="AC 2 Tier">AC 2 Tier</option>
                    <option value="AC 3 Tier">AC 3 Tier</option>
                    <option value="Sleeper Class">Sleeper Class</option>
                    <option value="Second Sitting">Second Sitting</option>
                </select>
            </div>

            <div class="form-group">
                <label for="full_name">Full Name</label>
                <input type="text" id="full_name" name="full_name" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone" required>
            </div>

            <div class="form-group">
                <label for="gender">Gender</label>
                <select name="gender" id="gender" required>
                    <option value="">Select gender</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                    <option value="other">Other</option>
                    <option value="prefer_not_to_say">Prefer not to say</option>
                </select>
            </div>

            <div class="form-group">
                <label for="date_of_birth">Date of Birth</label>
                <input type="date" id="date_of_birth" name="date_of_birth" required>
            </div>

            <div class="form-group">
                <label for="street_address">Street Address</label>
                <input type="text" id="street_address" name="street_address" required>
            </div>

            <div class="form-group">
                <label for="city">City</label>
                <input type="text" id="city" name="city" required>
            </div>

            <div class="form-group">
                <label for="state">State</label>
                <input type="text" id="state" name="state" required>
            </div>

            <div class="form-group">
                <label for="zip_code">ZIP Code</label>
                <input type="text" id="zip_code" name="zip_code" required>
            </div>

            <button type="submit" class="submit-btn">Proceed to Payment</button>
        </form>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script>
        document.getElementById('bookingForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Basic form validation
            const requiredFields = this.querySelectorAll('[required]');
            let isValid = true;
            let firstInvalidField = null;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.style.borderColor = 'red';
                    if (!firstInvalidField) {
                        firstInvalidField = field;
                    }
                } else {
                    field.style.borderColor = '#ddd';
                }
            });
            
            if (isValid) {
                // If all fields are valid, submit the form
                this.submit();
            } else {
                alert('Please fill in all required fields.');
                if (firstInvalidField) {
                    firstInvalidField.focus();
                }
            }
        });
    </script>
</body>
</html> 