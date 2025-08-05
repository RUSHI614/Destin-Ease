<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="css/travelindia.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
  <title>Destin-Ease.com</title>
</head>

<body>
  <!-- Header -->
  <?php include 'includes/header.php'; ?>

  <!-- Destinations Packages -->
  <div class="Packages">
    <h2>Top Destinations In India</h2>
    <div>
      <?php
      require_once 'config.php';
      
      // Fetch active destinations from database
      $sql = "SELECT * FROM destinations WHERE status = 'active' ORDER BY name";
      $result = mysqli_query($conn, $sql);
      $destinations = mysqli_fetch_all($result, MYSQLI_ASSOC);
      
      // First row: One large + two small + two small
      if (count($destinations) > 0) {
        // First large destination
        echo '<div class="package p-first" id="' . htmlspecialchars($destinations[0]['name']) . 'show">';
        echo '<a href="destination-details.php?name=' . urlencode($destinations[0]['name']) . '">';
        echo '<img src="Images/' . htmlspecialchars($destinations[0]['image']) . '" alt="' . htmlspecialchars($destinations[0]['name']) . '">';
        echo '<p>' . htmlspecialchars($destinations[0]['name']) . '</p>';
        echo '</a>';
        echo '</div>';
        
        // First set of two small destinations
        if (count($destinations) > 1) {
          echo '<div class="p-second">';
          echo '<div class="package p-second-first" id="' . htmlspecialchars($destinations[1]['name']) . 'show">';
          echo '<a href="destination-details.php?name=' . urlencode($destinations[1]['name']) . '">';
          echo '<img src="Images/' . htmlspecialchars($destinations[1]['image']) . '" alt="' . htmlspecialchars($destinations[1]['name']) . '">';
          echo '<p>' . htmlspecialchars($destinations[1]['name']) . '</p>';
          echo '</a>';
          echo '</div>';
          
          if (count($destinations) > 2) {
            echo '<div class="package p-second-second" id="' . htmlspecialchars($destinations[2]['name']) . 'show">';
            echo '<a href="destination-details.php?name=' . urlencode($destinations[2]['name']) . '">';
            echo '<img src="Images/' . htmlspecialchars($destinations[2]['image']) . '" alt="' . htmlspecialchars($destinations[2]['name']) . '">';
            echo '<p>' . htmlspecialchars($destinations[2]['name']) . '</p>';
            echo '</a>';
            echo '</div>';
          }
          echo '</div>';
        }
        
        // Second set of two small destinations
        if (count($destinations) > 3) {
          echo '<div class="p-second">';
          echo '<div class="package p-second-first" id="' . htmlspecialchars($destinations[3]['name']) . 'show">';
          echo '<a href="destination-details.php?name=' . urlencode($destinations[3]['name']) . '">';
          echo '<img src="Images/' . htmlspecialchars($destinations[3]['image']) . '" alt="' . htmlspecialchars($destinations[3]['name']) . '">';
          echo '<p>' . htmlspecialchars($destinations[3]['name']) . '</p>';
          echo '</a>';
          echo '</div>';
          
          if (count($destinations) > 4) {
            echo '<div class="package p-second-second" id="' . htmlspecialchars($destinations[4]['name']) . 'show">';
            echo '<a href="destination-details.php?name=' . urlencode($destinations[4]['name']) . '">';
            echo '<img src="Images/' . htmlspecialchars($destinations[4]['image']) . '" alt="' . htmlspecialchars($destinations[4]['name']) . '">';
            echo '<p>' . htmlspecialchars($destinations[4]['name']) . '</p>';
            echo '</a>';
            echo '</div>';
          }
          echo '</div>';
        }
      }
      ?>
    </div>

    <div>
      <?php
      // Second row: Two small + two small + one large
      if (count($destinations) > 5) {
        // First set of two small destinations
        echo '<div class="p-second">';
        echo '<div class="package p-second-first" id="' . htmlspecialchars($destinations[5]['name']) . 'show">';
        echo '<a href="destination-details.php?name=' . urlencode($destinations[5]['name']) . '">';
        echo '<img src="Images/' . htmlspecialchars($destinations[5]['image']) . '" alt="' . htmlspecialchars($destinations[5]['name']) . '">';
        echo '<p>' . htmlspecialchars($destinations[5]['name']) . '</p>';
        echo '</a>';
        echo '</div>';
        
        if (count($destinations) > 6) {
          echo '<div class="package p-second-second" id="' . htmlspecialchars($destinations[6]['name']) . 'show">';
          echo '<a href="destination-details.php?name=' . urlencode($destinations[6]['name']) . '">';
          echo '<img src="Images/' . htmlspecialchars($destinations[6]['image']) . '" alt="' . htmlspecialchars($destinations[6]['name']) . '">';
          echo '<p>' . htmlspecialchars($destinations[6]['name']) . '</p>';
          echo '</a>';
          echo '</div>';
        }
        echo '</div>';
        
        // Second set of two small destinations
        if (count($destinations) > 7) {
          echo '<div class="p-second">';
          echo '<div class="package p-second-first" id="' . htmlspecialchars($destinations[7]['name']) . 'show">';
          echo '<a href="destination-details.php?name=' . urlencode($destinations[7]['name']) . '">';
          echo '<img src="Images/' . htmlspecialchars($destinations[7]['image']) . '" alt="' . htmlspecialchars($destinations[7]['name']) . '">';
          echo '<p>' . htmlspecialchars($destinations[7]['name']) . '</p>';
          echo '</a>';
          echo '</div>';
          
          if (count($destinations) > 8) {
            echo '<div class="package p-second-second" id="' . htmlspecialchars($destinations[8]['name']) . 'show">';
            echo '<a href="destination-details.php?name=' . urlencode($destinations[8]['name']) . '">';
            echo '<img src="Images/' . htmlspecialchars($destinations[8]['image']) . '" alt="' . htmlspecialchars($destinations[8]['name']) . '">';
            echo '<p>' . htmlspecialchars($destinations[8]['name']) . '</p>';
            echo '</a>';
            echo '</div>';
          }
          echo '</div>';
        }
        
        // Large destination at the end
        if (count($destinations) > 9) {
          echo '<div class="package p-first" id="' . htmlspecialchars($destinations[9]['name']) . 'show">';
          echo '<a href="destination-details.php?name=' . urlencode($destinations[9]['name']) . '">';
          echo '<img src="Images/' . htmlspecialchars($destinations[9]['image']) . '" alt="' . htmlspecialchars($destinations[9]['name']) . '">';
          echo '<p>' . htmlspecialchars($destinations[9]['name']) . '</p>';
          echo '</a>';
          echo '</div>';
        }
      }
      ?>
    </div>

    <div>
      <?php
      // Third row: One large + two small + two small
      if (count($destinations) > 10) {
        // Large destination first
        echo '<div class="package p-first" id="' . htmlspecialchars($destinations[10]['name']) . 'show">';
        echo '<a href="destination-details.php?name=' . urlencode($destinations[10]['name']) . '">';
        echo '<img src="Images/' . htmlspecialchars($destinations[10]['image']) . '" alt="' . htmlspecialchars($destinations[10]['name']) . '">';
        echo '<p>' . htmlspecialchars($destinations[10]['name']) . '</p>';
        echo '</a>';
        echo '</div>';
        
        // First set of two small destinations
        if (count($destinations) > 11) {
          echo '<div class="p-second">';
          echo '<div class="package p-second-first" id="' . htmlspecialchars($destinations[11]['name']) . 'show">';
          echo '<a href="destination-details.php?name=' . urlencode($destinations[11]['name']) . '">';
          echo '<img src="Images/' . htmlspecialchars($destinations[11]['image']) . '" alt="' . htmlspecialchars($destinations[11]['name']) . '">';
          echo '<p>' . htmlspecialchars($destinations[11]['name']) . '</p>';
          echo '</a>';
          echo '</div>';
          
          if (count($destinations) > 12) {
            echo '<div class="package p-second-second" id="' . htmlspecialchars($destinations[12]['name']) . 'show">';
            echo '<a href="destination-details.php?name=' . urlencode($destinations[12]['name']) . '">';
            echo '<img src="Images/' . htmlspecialchars($destinations[12]['image']) . '" alt="' . htmlspecialchars($destinations[12]['name']) . '">';
            echo '<p>' . htmlspecialchars($destinations[12]['name']) . '</p>';
            echo '</a>';
            echo '</div>';
          }
          echo '</div>';
        }
        
        // Second set of two small destinations
        if (count($destinations) > 13) {
          echo '<div class="p-second">';
          echo '<div class="package p-second-first" id="' . htmlspecialchars($destinations[13]['name']) . 'show">';
          echo '<a href="destination-details.php?name=' . urlencode($destinations[13]['name']) . '">';
          echo '<img src="Images/' . htmlspecialchars($destinations[13]['image']) . '" alt="' . htmlspecialchars($destinations[13]['name']) . '">';
          echo '<p>' . htmlspecialchars($destinations[13]['name']) . '</p>';
          echo '</a>';
          echo '</div>';
          
          if (count($destinations) > 14) {
            echo '<div class="package p-second-second" id="' . htmlspecialchars($destinations[14]['name']) . 'show">';
            echo '<a href="destination-details.php?name=' . urlencode($destinations[14]['name']) . '">';
            echo '<img src="Images/' . htmlspecialchars($destinations[14]['image']) . '" alt="' . htmlspecialchars($destinations[14]['name']) . '">';
            echo '<p>' . htmlspecialchars($destinations[14]['name']) . '</p>';
            echo '</a>';
            echo '</div>';
          }
          echo '</div>';
        }
      }
      ?>
    </div>
  </div>

  <!-- Video Background -->
  <div class="video-background">
    <video loading="lazy" autoplay muted loop playsinline>
      <source src="Images/airportr-web-ba-v2-4k.mp4" type="video/mp4" />
    </video>
  </div>

  <!-- Login Modal -->
  <?php include 'includes/login_modal.php'; ?>

  <!-- Footer -->
  <?php include 'includes/footer.php'; ?>

  <!-- Scripts -->
  <script src="js/script.js"></script>
</body>

</html>