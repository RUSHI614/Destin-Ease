<?php
// Prevent caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT"); // Date in the past

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    $_SESSION['booking_error'] = "Please log in to complete your booking.";
    $_SESSION['redirect_after_login'] = 'booking_details.php';
    header("location: index.php?show_login=1");
    exit();
}

// Regenerate session ID periodically to prevent session fixation
if (!isset($_SESSION['last_regeneration']) || 
    time() - $_SESSION['last_regeneration'] > 1800) { // 30 minutes
    session_regenerate_id(true);
    $_SESSION['last_regeneration'] = time();
}

// Debug: Print session status and data
echo "<!-- Debug: Session status: " . session_status() . " -->\n";
echo "<!-- Debug: Session ID: " . session_id() . " -->\n";
echo "<!-- Debug: Session data: " . print_r($_SESSION, true) . " -->\n";

// Check if search parameters exist in session
if (!isset($_SESSION["search_from"]) || !isset($_SESSION["search_to"])) {
    echo "<!-- Debug: Missing session data, redirecting to index.php -->\n";
    header("location: index.php");
    exit();
}

// Set content type and character encoding
header("Content-Type: text/html; charset=UTF-8");

// At the top of the file, after session_start()
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    error_log("Form submitted with data: " . print_r($_POST, true));
    error_log("Session data: " . print_r($_SESSION, true));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
    <meta http-equiv="Pragma" content="no-cache" />
    <meta http-equiv="Expires" content="0" />
    <link rel="stylesheet" href="css/travelindia.css" />
    <link rel="stylesheet" href="css/booking.css?v=<?php echo time(); ?>" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" />
    <title>Booking Details - Destin-Ease.com</title>
    <script>
        // Debug CSS loading
        window.addEventListener('load', function() {
            const styles = document.styleSheets;
            console.log('Loaded stylesheets:', styles);
            for (let i = 0; i < styles.length; i++) {
                try {
                    console.log('Stylesheet ' + i + ':', styles[i].href);
                } catch (e) {
                    console.log('Error accessing stylesheet ' + i + ':', e);
                }
            }
        });
    </script>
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

    <div class="booking-details-form">
        <h2>Complete Your Booking</h2>

        <!-- Booking Summary -->
        <div class="booking-summary">
            <h3>Booking Summary</h3>
            <div class="summary-item">
                <span>From:</span>
                <strong><?php echo htmlspecialchars($_SESSION["search_from"]); ?></strong>
            </div>
            <div class="summary-item">
                <span>To:</span>
                <strong><?php echo htmlspecialchars($_SESSION["search_to"]); ?></strong>
            </div>
            <div class="summary-item">
                <span>Departure:</span>
                <strong><?php echo htmlspecialchars($_SESSION["search_departure_date"]); ?></strong>
            </div>
            <div class="summary-item">
                <span>Return:</span>
                <strong><?php echo htmlspecialchars($_SESSION["search_return_date"]); ?></strong>
            </div>
            <div class="summary-item">
                <span>Travelers:</span>
                <strong><?php echo htmlspecialchars($_SESSION["search_members"]); ?></strong>
            </div>
        </div>

        <form action="process_booking.php" method="POST" id="bookingForm" class="booking-form" autocomplete="on">
            <!-- Personal Information Section -->
            <div class="form-section">
                <h3>Personal Information</h3>
                
                <div class="form-group">
                    <label for="full_name">Full Name</label>
                    <div class="input-icon">
                        <i class="fas fa-user"></i>
                        <input type="text" 
                               id="full_name" 
                               name="full_name" 
                               autocomplete="name" 
                               required 
                               aria-required="true"
                               aria-label="Full Name"
                               placeholder="Enter your full name">
                    </div>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <div class="input-icon">
                        <i class="fas fa-envelope"></i>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               autocomplete="email" 
                               required 
                               aria-required="true"
                               aria-label="Email Address"
                               placeholder="Enter your email address">
                    </div>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <div class="input-icon">
                        <i class="fas fa-phone"></i>
                        <input type="tel" 
                               id="phone" 
                               name="phone" 
                               autocomplete="tel" 
                               required 
                               aria-required="true"
                               aria-label="Phone Number"
                               pattern="[0-9]{10}"
                               placeholder="Enter your 10-digit phone number">
                    </div>
                </div>

                <div class="form-group">
                    <label for="gender">Gender</label>
                    <div class="input-icon">
                        <i class="fas fa-venus-mars"></i>
                        <select id="gender" 
                                name="gender" 
                                required 
                                aria-required="true"
                                aria-label="Gender"
                                autocomplete="sex">
                            <option value="">Select Gender</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                            <option value="prefer_not_to_say">Prefer not to say</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="dob">Date of Birth</label>
                    <div class="input-icon">
                        <i class="fas fa-calendar"></i>
                        <input type="text" 
                               id="dob" 
                               name="dob" 
                               autocomplete="bday" 
                               required 
                               aria-required="true"
                               aria-label="Date of Birth"
                               readonly
                               placeholder="Select your date of birth">
                    </div>
                </div>
            </div>

            <!-- Address Section -->
            <div class="form-section">
                <h3>Address Information</h3>
                
                <div class="form-group">
                    <label for="street">Street Address</label>
                    <div class="input-icon">
                        <i class="fas fa-home"></i>
                        <input type="text" 
                               id="street" 
                               name="street" 
                               autocomplete="street-address" 
                               required 
                               aria-required="true"
                               aria-label="Street Address"
                               placeholder="Enter your street address">
                    </div>
                </div>

                <div class="form-group">
                    <label for="city">City</label>
                    <div class="input-icon">
                        <i class="fas fa-city"></i>
                        <input type="text" 
                               id="city" 
                               name="city" 
                               autocomplete="address-level2" 
                               required 
                               aria-required="true"
                               aria-label="City"
                               placeholder="Enter your city">
                    </div>
                </div>

                <div class="form-group">
                    <label for="state">State/Province</label>
                    <div class="input-icon">
                        <i class="fas fa-map-marker-alt"></i>
                        <input type="text" 
                               id="state" 
                               name="state" 
                               autocomplete="address-level1" 
                               required 
                               aria-required="true"
                               aria-label="State/Province"
                               placeholder="Enter your state/province">
                    </div>
                </div>

                <div class="form-group">
                    <label for="zip">ZIP/Postal Code</label>
                    <div class="input-icon">
                        <i class="fas fa-map-pin"></i>
                        <input type="text" 
                               id="zip" 
                               name="zip" 
                               autocomplete="postal-code" 
                               required 
                               aria-required="true"
                               aria-label="ZIP/Postal Code"
                               pattern="[0-9]{6}"
                               placeholder="Enter your 6-digit ZIP code">
                    </div>
                </div>
            </div>

            <!-- Additional Services Section -->
            <div class="additional-services">
                <div class="service-buttons">
                    <button type="button" id="checkWeatherBtn" class="service-btn">
                        <i class="fas fa-cloud-sun"></i> Check Weather Zone
                    </button>
                </div>
                <div id="zoneBoxContainer"></div>
                <div class="service-buttons">
                    <button type="button" id="getPackingListBtn" class="service-btn" style="display:none;">
                        <i class="fas fa-suitcase"></i> Packing Suggestions
                    </button>
                </div>
                <div class="packing-list" style="display: none;">
                    <h3><i class="fas fa-suitcase"></i> Recommended Packing List</h3>
                    <div class="packing-items">
                        <!-- Packing items will be dynamically added here -->
                    </div>
                </div>
                <div class="service-buttons">
                    <button type="button" id="bookTrainBtn" class="service-btn">
                        <i class="fas fa-train"></i> Book Train
                    </button>
                </div>
            </div>

            <!-- Add this right before the form to show any error messages -->
            <?php if (isset($_SESSION['booking_error'])): ?>
                <div style="color: red; background: #ffebee; padding: 10px; margin: 10px 0; border-radius: 5px;">
                    <?php 
                    echo htmlspecialchars($_SESSION['booking_error']);
                    unset($_SESSION['booking_error']); // Clear the error after displaying
                    ?>
                </div>
            <?php endif; ?>
        </form>
    </div>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <!-- Scripts -->
    <script src="js/script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM Content Loaded - Initializing form...');

            // Initialize date picker
            flatpickr("#dob", {
                dateFormat: "Y-m-d",
                maxDate: "today",
                yearRange: [1920, new Date().getFullYear()],
                allowInput: false,
                clickOpens: true,
                disableMobile: false,
                appendTo: document.querySelector('.form-group .input-icon'),
                static: true,
                defaultHour: 0,
                defaultMinute: 0,
                time_24hr: true,
                onChange: function(selectedDates, dateStr, instance) {
                    console.log('Date selected:', dateStr);
                    if (dateStr) {
                        instance.input.classList.add('valid');
                    } else {
                        instance.input.classList.remove('valid');
                    }
                }
            });

            // Form validation
            const bookingForm = document.querySelector('form[action="process_booking.php"]');
            console.log('Form element found:', bookingForm ? 'Yes' : 'No');

            if (bookingForm) {
                // Add error message container
                const errorContainer = document.createElement('div');
                errorContainer.id = 'formErrors';
                errorContainer.style.cssText = 'color: #dc3545; background: #f8d7da; padding: 10px; margin: 10px 0; border-radius: 5px; display: none;';
                bookingForm.insertBefore(errorContainer, bookingForm.firstChild);

                // Function to show error message
                function showError(message) {
                    errorContainer.textContent = message;
                    errorContainer.style.display = 'block';
                    // Scroll to error message
                    errorContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }

                // Function to clear error message
                function clearError() {
                    errorContainer.textContent = '';
                    errorContainer.style.display = 'none';
                }

                // Function to validate a single field
                function validateField(field, value) {
                    const fieldId = field.id;
                    let isValid = true;
                    let errorMessage = '';

                    switch(fieldId) {
                        case 'full_name':
                            if (!value) {
                                errorMessage = 'Please enter your full name';
                                isValid = false;
                            }
                            break;
                        case 'email':
                            if (!value) {
                                errorMessage = 'Please enter your email address';
                                isValid = false;
                            } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
                                errorMessage = 'Please enter a valid email address';
                                isValid = false;
                            }
                            break;
                        case 'phone':
                            if (!value) {
                                errorMessage = 'Please enter your phone number';
                                isValid = false;
                            } else if (!/^[0-9]{10}$/.test(value)) {
                                errorMessage = 'Please enter a valid 10-digit phone number';
                                isValid = false;
                            }
                            break;
                        case 'gender':
                            if (!value) {
                                errorMessage = 'Please select your gender';
                                isValid = false;
                            }
                            break;
                        case 'dob':
                            if (!value) {
                                errorMessage = 'Please select your date of birth';
                                isValid = false;
                            }
                            break;
                        case 'street':
                            if (!value) {
                                errorMessage = 'Please enter your street address';
                                isValid = false;
                            }
                            break;
                        case 'city':
                            if (!value) {
                                errorMessage = 'Please enter your city';
                                isValid = false;
                            }
                            break;
                        case 'state':
                            if (!value) {
                                errorMessage = 'Please enter your state/province';
                                isValid = false;
                            }
                            break;
                        case 'zip':
                            if (!value) {
                                errorMessage = 'Please enter your ZIP/postal code';
                                isValid = false;
                            } else if (!/^[0-9]{6}$/.test(value)) {
                                errorMessage = 'Please enter a valid 6-digit ZIP code';
                                isValid = false;
                            }
                            break;
                    }

                    // Update field styling
                    if (!isValid) {
                        field.classList.add('error');
                        field.setAttribute('aria-invalid', 'true');
                    } else {
                        field.classList.remove('error');
                        field.setAttribute('aria-invalid', 'false');
                    }

                    return { isValid, errorMessage, fieldId };
                }

                // Define the order of fields to validate
                const validationOrder = [
                    'full_name',
                    'email',
                    'gender',
                    'dob',
                    'phone',
                    'street',
                    'city',
                    'state',
                    'zip'
                ];

                // Add input event listeners to all form fields
                const formFields = bookingForm.querySelectorAll('input, select');
                formFields.forEach(field => {
                    // Remove any existing event listeners
                    field.removeEventListener('input', validateOnInput);
                    field.removeEventListener('blur', validateOnBlur);

                    // Add new event listeners
                    field.addEventListener('input', validateOnInput);
                    field.addEventListener('blur', validateOnBlur);
                });

                function validateOnInput(e) {
                    const validation = validateField(this, this.value.trim());
                    if (validation.isValid) {
                        clearError();
                    }
                }

                function validateOnBlur(e) {
                    validateField(this, this.value.trim());
                }

                bookingForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    console.log('Form submit event triggered');
                    console.log('Form data:', new FormData(this));
                    
                    // Log all form field values
                    const formData = new FormData(this);
                    for (let pair of formData.entries()) {
                        console.log(pair[0] + ': ' + pair[1]);
                    }
                    
                    clearError();

                    let isValid = true;
                    let firstInvalidField = null;
                    let errorMessages = [];

                    // Validate fields in the specified order
                    for (const fieldId of validationOrder) {
                        const field = document.getElementById(fieldId);
                        if (field) {
                            const validation = validateField(field, field.value.trim());
                            if (!validation.isValid) {
                                isValid = false;
                                errorMessages.push(validation.errorMessage);
                                if (!firstInvalidField) {
                                    firstInvalidField = field;
                                }
                                // Break after finding the first invalid field
                                break;
                            }
                        }
                    }

                    if (!isValid) {
                        // Show error message
                        showError(errorMessages[0]); // Only show the first error
                        
                        // Focus the first invalid field without scrolling
                        if (firstInvalidField) {
                            // Prevent default focus behavior
                            firstInvalidField.addEventListener('focus', function preventFocus(e) {
                                e.preventDefault();
                                firstInvalidField.removeEventListener('focus', preventFocus);
                            }, { once: true });
                            
                            // Use setTimeout to delay focus
                            setTimeout(() => {
                                firstInvalidField.focus({ preventScroll: true });
                            }, 100);
                        }
                        return false;
                    }

                    // If all validation passes, submit the form
                    console.log('Form is valid, submitting...');
                    try {
                        this.submit();
                        console.log('Form submitted successfully');
                    } catch (error) {
                        console.error('Error submitting form:', error);
                        showError('An error occurred while submitting the form. Please try again.');
                    }
                });
            }
        });

        // Weather and Train Booking functionality
        document.getElementById('checkWeatherBtn').addEventListener('click', async function() {
            const fromDate = '<?php echo $_SESSION["search_departure_date"]; ?>';
            const toDate = '<?php echo $_SESSION["search_return_date"]; ?>';
            const destination = '<?php echo $_SESSION["search_to"]; ?>';

            // Show loading state
            const weatherButton = this;
            const originalText = weatherButton.innerHTML;
            weatherButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Checking Weather...';
            weatherButton.disabled = true;

            try {
                const response = await fetch('get_weather_zone.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        destination: destination,
                        from_date: fromDate,
                        to_date: toDate
                    })
                });

                const data = await response.json();
                if (data.success) {
                    // Determine zone info as in js/weather.js
                    let avgTemperature = data.average_temperature;
                    let zoneInfo;
                    if (avgTemperature >= 30) zoneInfo = { label: "HOT ZONE", class: "hot", icon: "<i class='fa-solid fa-sun'></i>" };
                    else if (avgTemperature >= 25) zoneInfo = { label: "WARM ZONE", class: "warm", icon: "<i class='fa-solid fa-temperature-three-quarters'></i>" };
                    else if (avgTemperature >= 20) zoneInfo = { label: "MILD ZONE", class: "mild", icon: "<i class='fa-solid fa-cloud-sun'></i>" };
                    else if (avgTemperature >= 15) zoneInfo = { label: "COOL ZONE", class: "cool", icon: "<i class='fa-solid fa-wind'></i>" };
                    else if (avgTemperature >= 10) zoneInfo = { label: "COLD ZONE", class: "cold", icon: "<i class='fa-solid fa-snowflake'></i>" };
                    else zoneInfo = { label: "FREEZING ZONE", class: "freezing", icon: "<i class='fa-solid fa-icicles'></i>" };
                    document.getElementById('zoneBoxContainer').innerHTML = `<div class="zone-box ${zoneInfo.class}">${zoneInfo.icon} ${zoneInfo.label} <span style='margin-left:10px;'>(${Math.round(avgTemperature)}°C)</span></div>`;
                    document.getElementById('getPackingListBtn').style.display = 'inline-block';
                } else {
                    document.getElementById('zoneBoxContainer').innerHTML = '';
                    document.getElementById('getPackingListBtn').style.display = 'none';
                }
            } catch (error) {
                console.error('Error:', error);
                // Show error in a styled alert
                const errorDiv = document.createElement('div');
                errorDiv.className = 'alert alert-error';
                errorDiv.innerHTML = `
                    <i class="fas fa-exclamation-circle"></i>
                    Failed to connect to weather service. Please try again later.
                `;
                document.querySelector('.weather-result').innerHTML = '';
                document.querySelector('.weather-result').appendChild(errorDiv);
                document.querySelector('.weather-result').style.display = 'block';
                document.getElementById('getPackingListBtn').style.display = 'none';
            } finally {
                // Reset button state
                weatherButton.innerHTML = originalText;
                weatherButton.disabled = false;
            }
        });

        document.getElementById('getPackingListBtn').addEventListener('click', async function() {
            // Get the zone label from the zone-box
            const zoneBox = document.querySelector('.zone-box');
            if (!zoneBox) {
                console.error('Zone box not found');
                return;
            }
            
            // Extract zone label and temperature
            const zoneText = zoneBox.textContent.trim();
            console.log('Original zone text:', zoneText);
            
            // Extract just the zone name (e.g., "HOT ZONE" from "HOT ZONE (30°C)")
            const zoneMatch = zoneText.match(/([A-Z\s]+)\s*\(/);
            let zoneLabel = zoneMatch ? zoneMatch[1].trim() : '';
            console.log('Extracted zone label:', zoneLabel);
            
            // Map the zone labels to match the server's expected format
            const zoneMapping = {
                'HOT ZONE': 'HOT',
                'WARM ZONE': 'WARM',
                'MILD ZONE': 'COOL',
                'COOL ZONE': 'COOL',
                'COLD ZONE': 'COLD',
                'FREEZING ZONE': 'EXTREME COLD'
            };
            
            // Convert the zone label to match the server's format
            zoneLabel = zoneMapping[zoneLabel];
            console.log('Mapped zone label:', zoneLabel);
            
            if (!zoneLabel) {
                console.error('Invalid zone label:', zoneLabel);
                document.querySelector('.packing-items').innerHTML = '<li>Invalid weather zone. Please check the weather zone first.</li>';
                document.querySelector('.packing-list').style.display = 'block';
                return;
            }

            try {
                console.log('Sending request with zone:', zoneLabel);
                const response = await fetch('get_packing_list.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        zone: zoneLabel
                    })
                });
                const data = await response.json();
                console.log('Server response:', data);
                
                if (data.success) {
                    document.querySelector('.packing-items').innerHTML =
                        data.items.map(item => `<li><i class='fa fa-check' style='color:#4CAF50;margin-right:8px;'></i>${item}</li>`).join('');
                    document.querySelector('.packing-list').style.display = 'block';
                } else {
                    document.querySelector('.packing-items').innerHTML = `<li>${data.message || 'Failed to get packing list.'}</li>`;
                    document.querySelector('.packing-list').style.display = 'block';
                }
            } catch (error) {
                console.error('Error:', error);
                document.querySelector('.packing-items').innerHTML = '<li>Failed to get packing list. Please try again.</li>';
                document.querySelector('.packing-list').style.display = 'block';
            }
        });

        document.getElementById('bookTrainBtn').addEventListener('click', function() {
            const fromStation = '<?php echo $_SESSION["search_from"]; ?>';
            const toStation = '<?php echo $_SESSION["search_to"]; ?>';
            const journeyDate = '<?php echo $_SESSION["search_departure_date"]; ?>';
            
            window.location.href = `train_booking.php?from=${encodeURIComponent(fromStation)}&to=${encodeURIComponent(toStation)}&date=${encodeURIComponent(journeyDate)}`;
        });
    </script>

    <!-- Add this at the bottom of the page to show debug info -->
    <?php if (isset($_SESSION['debug_info'])): ?>
        <div style="background: #f5f5f5; padding: 10px; margin: 10px 0; border-radius: 5px; font-family: monospace;">
            <h3>Debug Information:</h3>
            <pre><?php print_r($_SESSION['debug_info']); ?></pre>
        </div>
        <?php unset($_SESSION['debug_info']); ?>
    <?php endif; ?>
</body>
</html>