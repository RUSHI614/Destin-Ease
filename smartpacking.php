<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="css/travelindia.css" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
    />
    <title>Destin-Ease.com</title>
  </head>
  <body>
    <!-- Header -->
    <?php include 'includes/header.php'; ?>

    <!-- Video background -->

    <div class="video-background">
      <video loading="lazy" autoplay muted loop playsinline>
        <source src="Images/airportr-web-ba-v2-4k.mp4" type="video/mp4" />
      </video>
    </div>

    <!-- Smart Packing User Input and Quote -->
    <div class="getinfo">
      <h2>
        Pack Smart, Travel
        <span>Worry-Free!</span>
      </h2>
      <form class="fromto" action="">
        <div class="fromto1">
          <div class="input-box first">
            <i class="fa-solid fa-location-dot"></i>
            <input 
              type="text" 
              id="city" 
              name="city" 
              placeholder="Enter destination city" 
              autocomplete="address-level2"
              required
            />
          </div>
          <div class="input-box">
            <i class="fa-regular fa-calendar-days"></i>
            <input 
              type="text" 
              id="customDate" 
              name="customDate" 
              placeholder="Travel Date" 
              autocomplete="off"
              required
            />
          </div>
        </div>
        <button type="button" id="getPackingList" name="getPackingList">Get Weather Zone</button>
      </form>

      <!-- Weather Zone Display -->
      <div id="weatherZone" class="weather-zone hidden">
        <div class="weather-info">
          <div class="weather-card">
            <h2 id="cityName"></h2>
            <div id="zoneBox" class="zone-box">
              <!-- Zone info will be inserted here by JavaScript -->
            </div>
            <div class="zone-details">
              <div class="zone-detail-item">
                <i class="fa-solid fa-temperature-high"></i>
                <span>Temperature:</span> <span id="temperature"></span>°C
              </div>
              <div class="zone-detail-item">
                <i class="fa-solid fa-droplet"></i>
                <span>Humidity:</span> <span id="humidity"></span>%
              </div>
              <div class="zone-detail-item">
                <i class="fa-solid fa-wind"></i>
                <span>Wind Speed:</span> <span id="wind"></span> m/s
              </div>
            </div>
            <button type="button" id="generateList" class="generate-list-btn">Generate Packing List</button>
          </div>
        </div>
      </div>

      <!-- Packing List Display -->
      <div id="packingList" class="packing-info hidden">
        <div class="packing-card">
          <h2>Your Smart Packing List</h2>
          <div class="packing-details">
            <div class="packing-section">
              <h3><i class="fa-solid fa-shirt"></i> Clothing</h3>
              <ul id="clothingList"></ul>
            </div>
            <div class="packing-section">
              <h3><i class="fa-solid fa-kit-medical"></i> Essentials</h3>
              <ul id="essentialsList"></ul>
            </div>
            <div class="packing-section">
              <h3><i class="fa-solid fa-briefcase"></i> Accessories</h3>
              <ul id="accessoriesList"></ul>
            </div>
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
              ><a href="#">Contect Form</a>
            </li>
            <li><i class="fa-solid fa-headset"></i><a href="#">Support</a></li>
          </ul>
        </div>
        <div class="about-section followus">
          <h2>Follow Us</h2>
          <ul>
            <li>
              <a href="https://www.linkedin.com/in/chirag-chaudhary" target="_blank"><i class="fa-brands fa-linkedin fa-xl"></i></a>
            </li>
            <li>
              <a href="https://www.instagram.com/patelkalp__?igsh=MXJjNHN0Z3B1bDh5dA==" target="_blank"><i class="fa-brands fa-instagram fa-xl"></i></a>
            </li>
            <li>
              <a href="https://www.facebook.com/share/1BQvhGc3bu/" target="_blank"><i class="fa-brands fa-facebook fa-xl"></i></a>
            </li>
            <li>
              <a href="https://x.com/KalpPatel2305?t=9-uwe7Wq5jKhzDy-tgZdlQ&s=09" target="_blank"><i class="fa-brands fa-twitter fa-xl"></i></a>
            </li>
          </ul>
        </div>
      </div>
      <hr />
      <div class="rights">
        <p>@All Rights Riserved 2025</p>
      </div>
    </footer>

    <!-- Scripts -->
    <script src="js/weatherModule.js?v=<?php echo time(); ?>"></script>
    <script src="js/smartpacking.js?v=<?php echo time(); ?>"></script>
    <script src="js/script.js"></script>
    <script src="js/validation.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
      // Initialize flatpickr
      flatpickr("#customDate", {
        dateFormat: "Y-m-d",
        minDate: "today",
        appendTo: document.querySelector('.input-box'),
        static: true
      });

      // Add debugging
      console.log('Scripts loaded, checking module availability...');
      if (typeof WeatherModule === 'undefined') {
        console.error('WeatherModule is not defined!');
      } else {
        console.log('WeatherModule is available');
      }
      if (typeof SmartPackingModule === 'undefined') {
        console.error('SmartPackingModule is not defined!');
      } else {
        console.log('SmartPackingModule is available');
      }
    </script>
  </body>
</html>
