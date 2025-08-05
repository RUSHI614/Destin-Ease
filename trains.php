<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="css/travelindia.css" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css"
    />
    <title>Destin-Ease.com</title>
  </head>

  <body class="body">
    <!-- Header -->
    <?php include 'includes/header.php'; ?>

    <!-- Video Background -->

    <div class="video-background">
      <video loading="lazy" autoplay muted loop playsinline>
        <source src="Images/airportr-web-ba-v2-4k.mp4" type="video/mp4" />
      </video>
    </div>

    <!-- Train User input Form and Quote -->

    <div class="getinfo">
      <h2>
        Train Tickets at Best
        <span>Prices!</span>
      </h2>
      <form class="fromto" action="train_booking.php" method="POST">
        <div class="fromto1">
          <div class="input-box first">
            <i class="fa-solid fa-train"></i>
            <input type="text" name="from" placeholder="I'm Going From" required />
          </div>
          <div class="input-box">
            <i class="fa-solid fa-train-subway"></i>
            <input type="text" name="to" placeholder="I'm Going To" required />
          </div>
          <div class="input-box">
            <i class="fa-solid fa-calendar"></i>
            <input type="text" id="customDate" name="departure_date" placeholder="Departure Date" required readonly />
          </div>
          <div class="input-box last">
            <i class="fa-solid fa-user-group"></i>
            <input type="number" name="passengers" min="1" max="6" placeholder="Passengers" required />
          </div>
        </div>
        <button type="submit">Search Trains</button>
      </form>
    </div>

    <!-- Login Modal -->
    <?php include 'includes/login_modal.php'; ?>

    <!-- Signin Modal -->
    <?php include 'includes/signin_modal.php'; ?>

    <!-- Forgot Password Modal -->
    <?php include 'includes/forgot_password_modal.php'; ?>

    <!-- footer -->

    <footer class="Footer">
      <div class="about">
        <div class="about-section quicklinks">
          <h2>Quick Links</h2>
          <ul>
            <li><i class="fa-solid fa-house"></i><a href="index.php">Home</a></li>
            <li>
              <i class="fas fa-map-marked-alt"></i><a href="destinations.php">Destinations</a>
            </li>
            <li>
              <i class="fas fa-train"></i>
              <a href="trains.php">Trains</a>
            </li>
            <li>
              <i class="fas fa-hotel"></i>
              <a href="hotels.php">Hotels</a>
            </li>
            <li>
              <i class="fas fa-suitcase"></i>
              <a href="smartpacking.php">Smart Packing</a>
            </li>
          </ul>
        </div>
        <div class="about-section customerservice">
          <h2>Customer Services</h2>
          <ul>
            <li>
              <i class="fa-solid fa-circle-question"></i><a href="#">FAQs</a>
            </li>
            <li>
              <i class="fa-solid fa-handshake-angle"></i
              ><a href="#">Help Center</a>
            </li>
            <li>
              <i class="fa-solid fa-id-card-clip"></i
              ><a href="#">Contact Form</a>
            </li>
            <li><i class="fa-solid fa-headset"></i><a href="#">Support</a></li>
          </ul>
        </div>
        <div class="about-section followus">
          <h2>Follow Us</h2>
          <ul>
            <li>
              <a
                href="https://www.linkedin.com/in/chirag-chaudhary"
                target="_blank"
                ><i class="fa-brands fa-linkedin fa-xl"></i
              ></a>
            </li>
            <li>
              <a
                href="https://www.instagram.com/patelkalp__?igsh=MXJjNHN0Z3B1bDh5dA=="
                target="_blank"
                ><i class="fa-brands fa-instagram fa-xl"></i
              ></a>
            </li>
            <li>
              <a
                href="https://www.facebook.com/share/1BQvhGc3bu/"
                target="_blank"
                ><i class="fa-brands fa-facebook fa-xl"></i
              ></a>
            </li>
            <li>
              <a
                href="https://x.com/KalpPatel2305?t=9-uwe7Wq5jKhzDy-tgZdlQ&s=09"
                target="_blank"
                ><i class="fa-brands fa-twitter fa-xl"></i
              ></a>
            </li>
          </ul>
        </div>
      </div>
      <hr />
      <div class="rights">
        <p>@All Rights Reserved 2025</p>
      </div>
    </footer>

    <!-- Scripts -->
    <script src="js/script.js"></script>
    <script src="js/validation.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
      // Initialize date picker when the document is ready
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
      });
    </script>
  </body>
</html>
