<?php
// Include database configuration
require_once 'includes/config.php';

// Initialize variables
$row = [
    'id' => '',
    'username' => '',
    'mobile' => '',
    'email' => '',
    'created_at' => ''
];

// Check if user is logged in and fetch their data
session_start();
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT id, username, mobile, email, created_at FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="css/travelindia.css" />
  <link rel="stylesheet" href="css/notification.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Platypi:ital,wght@0,300..800;1,300..800&family=Kanit:wght@400;500;700&display=swap" rel="stylesheet">
  <title>Destin-Ease.com</title>
  <style>
    /* Force correct font-family for navbar, header, and footer and all their children */
    .nav-container, .nav-container *,
    .Footer, .Footer *,
    .about, .about *,
    .about-section, .about-section *,
    .rights, .rights * {
      font-family: "Platypi", serif !important;
    }
    .logo p, .about-section h2 {
      font-family: "Kanit", sans-serif !important;
      font-weight: 500;
    }
    body {
      font-family: "Platypi", serif;
    }
    /* Restore Font Awesome icon font-family */
    .fa, .fas, .fa-solid, .fa-brands, .fa-regular, .fa-light, .fa-duotone, .fab {
      font-family: "Font Awesome 6 Free", "Font Awesome 6 Brands", "FontAwesome", sans-serif !important;
      font-weight: 900 !important;
    }
  </style>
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

  <!-- Main User Input form and Quote -->
  <div class="getinfo">
    <h2>
      Plan, Pack and Explore
      <span>With Ease!</span>
    </h2>
    <form class="fromto" action="process_search.php" method="POST" id="searchForm">
      <div class="fromto1">
        <div class="input-box first">
          <i class="fa-solid fa-plane-departure"></i>
          <input type="text" name="from" placeholder="I'm Going From" required />
        </div>
        <div class="input-box">
          <i class="fa-solid fa-plane-arrival"></i>
          <input type="text" id="destination" name="to" placeholder="I'm Going To" required />
        </div>
        <div class="input-box">
          <i class="fa-regular fa-calendar-days"></i>
          <input type="text" id="customDate" name="departure_date" placeholder="Departure Date" required readonly />
        </div>
        <div class="input-box">
          <i class="fa-regular fa-calendar-days"></i>
          <input type="text" id="customDate2" name="return_date" placeholder="Return Date" required readonly />
        </div>
        <div class="input-box last">
          <i class="fa-solid fa-user-group"></i>
          <input type="number" id="members" name="members" min="1" max="100" placeholder="Members" required />
        </div>
      </div>
      <button type="submit">Search</button>
    </form>
  </div>

  <!-- Packages -->
  <?php include 'includes/packages.php'; ?>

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
  <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Add notification container -->
  <div id="notification" class="notification">
    <i class="fas fa-info-circle"></i>
    <div class="notification-content">
      <div class="notification-title">Login Required</div>
      <div class="notification-message">Please log in to complete your booking.</div>
    </div>
    <button class="notification-close" onclick="hideNotification()">&times;</button>
  </div>

  <!-- Add notification script -->
  <script>
    // Function to show notification
    function showNotification() {
      const notification = document.getElementById('notification');
      notification.classList.add('show');
      
      // Auto hide after 5 seconds
      setTimeout(() => {
        hideNotification();
      }, 5000);
    }

    // Function to hide notification
    function hideNotification() {
      const notification = document.getElementById('notification');
      notification.classList.remove('show');
    }

    // Check if we should show the notification
    document.addEventListener('DOMContentLoaded', function() {
      const urlParams = new URLSearchParams(window.location.search);
      if (urlParams.get('show_login') === '1') {
        showNotification();
      }
    });
  </script>

  <script>
    // Initialize date pickers
    document.addEventListener('DOMContentLoaded', function() {
        flatpickr("#customDate", {
            dateFormat: "Y-m-d",
            minDate: "today",
            allowInput: false,
            clickOpens: true,
            disableMobile: false,
            appendTo: document.querySelector('.input-box'),
            static: true
        });

        flatpickr("#customDate2", {
            dateFormat: "Y-m-d",
            minDate: "today",
            allowInput: false,
            clickOpens: true,
            disableMobile: false,
            appendTo: document.querySelector('.input-box'),
            static: true
        });
    });

    // Search form handling
    document.getElementById('searchForm').addEventListener('submit', function(e) {
      e.preventDefault();
      
      // Check if user is logged in
      fetch('check_login.php')
        .then(response => response.json())
        .then(data => {
          if (data.logged_in) {
            // If logged in, submit the form
            this.submit();
          } else {
            // If not logged in, show login modal and notification
            const loginModal = document.getElementById('loginModal');
            if (loginModal) {
              // Show modal using vanilla JavaScript
              loginModal.style.display = 'block';
              // Add click event to close button
              const closeBtn = loginModal.querySelector('.close');
              if (closeBtn) {
                closeBtn.onclick = function() {
                  loginModal.style.display = 'none';
                }
              }
              // Close modal when clicking outside
              window.onclick = function(event) {
                if (event.target == loginModal) {
                  loginModal.style.display = 'none';
                }
              }
            }
            showNotification();
            
            // Store form data in session storage
            const formData = new FormData(this);
            for (let [key, value] of formData.entries()) {
              sessionStorage.setItem(key, value);
            }
          }
        })
        .catch(error => {
          console.error('Error:', error);
          // If there's an error, submit the form anyway
          this.submit();
        });
    });
  </script>

  <script src="js/weatherModule.js"></script>
  <script>
    const weatherModule = new WeatherModule();
  </script>
</body>
</html>
<?php
// Close database connection after all operations are complete
$conn->close();
?> 