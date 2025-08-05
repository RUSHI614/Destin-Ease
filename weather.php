<?php include 'includes/header.php'; ?>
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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
      /* Only keep custom styles for weather results, not the form */
      .zone-box {
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 24px auto;
        padding: 18px 0;
        border-radius: 14px;
        font-size: 1.15em;
        font-weight: 700;
        color: #fff;
        background: #ff5722;
        width: 100%;
        max-width: 100%;
        min-width: 220px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.10);
        letter-spacing: 1px;
        text-transform: uppercase;
      }
      .zone-box.hot { background: #ff5722; }
      .zone-box.warm { background: #ff9800; }
      .zone-box.mild { background: #ffc107; color: #333; }
      .zone-box.cool { background: #03a9f4; }
      .zone-box.cold { background: #2196f3; }
      .zone-box.freezing { background: #607d8b; }
      .zone-box i { margin-right: 12px; font-size: 1.3em; }
      .zone-details {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        gap: 16px;
        margin-bottom: 10px;
        width: 100%;
      }
      .zone-detail-item {
        background: #f8f9fa;
        border-radius: 12px;
        box-shadow: 0 1px 6px rgba(0,0,0,0.04);
        padding: 14px 18px;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 1.08em;
        color: #003566;
        width: 100%;
        font-family: 'Platypi', serif;
      }
      .zone-detail-item i {
        font-size: 1.25em;
        color: #007bff;
        min-width: 24px;
      }
      .zone-detail-item span:first-of-type {
        font-weight: 600;
        margin-right: 4px;
      }
      .zone-detail-item span:last-of-type {
        font-weight: 400;
        color: #444;
        margin-left: 2px;
      }
      @media (max-width: 600px) {
        .zone-details { flex-direction: column; gap: 8px; }
      }
      .weather-info {
        width: 100%;
        max-width: 600px;
        margin: 24px auto 0 auto;
        padding: 32px 24px 24px 24px;
        background: #fff;
        border-radius: 28px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.10);
        display: flex;
        flex-direction: column;
        align-items: center;
        box-sizing: border-box;
      }
      .weather-card {
        text-align: center;
        width: 50vw;
        max-width: 100%;
        min-width: 220px;
        box-sizing: border-box;
        margin: 0 auto;
        background: transparent !important;
      }
      .weather-card h2 {
        font-family: 'Kanit', sans-serif;
        font-size: 2rem;
        font-weight: 700;
        color: #003566;
        margin-bottom: 18px;
        letter-spacing: 1px;
      }
    </style>
    <title>Destin-Ease.com</title>
  </head>
  <body>
    <!-- Video Backround -->

    <div class="video-background">
      <video loading="lazy" autoplay muted loop playsinline>
        <source src="Images/airportr-web-ba-v2-4k.mp4" type="video/mp4" />
      </video>
    </div>

    <!-- Weather User Input and Quote -->
    <div class="getinfo">
      <h2>
        Weather Forecasting Made
        <span>Easy!</span>
      </h2>
      <form class="fromto" action="javascript:void(0);">
        <div class="fromto1">
          <div class="input-box first">
            <i class="fa-solid fa-location-dot"></i>
            <input type="text" id="city" placeholder="Enter city name" />
          </div>
          <div class="input-box">
            <i class="fa-regular fa-calendar-days"></i>
            <input type="text" id="customDate" placeholder="Select Date" />
          </div>
          <div class="input-box last">
            <i class="fa-solid fa-user-group"></i>
            <input type="number" id="members" min="1" max="100" placeholder="Members" />
          </div>
        </div>
        <button type="button" id="getWeather">Search</button>
      </form>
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
    <script src="js/weather.js?v=<?php echo time(); ?>"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
      flatpickr("#customDate", {
        dateFormat: "Y-m-d",
        minDate: "today",
        appendTo: document.querySelector('.input-box'),
        static: true,
        disableMobile: true,
        monthSelectorType: "static",
        yearSelectorType: "static",
        prevArrow: "<i class='fa fa-chevron-left'></i>",
        nextArrow: "<i class='fa fa-chevron-right'></i>"
      });
    </script>
  </body>
</html>
