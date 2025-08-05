<?php
require_once 'config.php';

// Fetch specific top 5 destinations in the specified order
$top_destinations = ['Mumbai', 'Ayodhya', 'Shimla', 'Manali', 'Rishikesh'];
$placeholders = str_repeat('?,', count($top_destinations) - 1) . '?';
$sql = "SELECT * FROM destinations WHERE status = 'active' AND name IN ($placeholders) 
        ORDER BY CASE name 
            WHEN 'Mumbai' THEN 1 
            WHEN 'Ayodhya' THEN 2 
            WHEN 'Shimla' THEN 3 
            WHEN 'Manali' THEN 4 
            WHEN 'Rishikesh' THEN 5 
        END";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, str_repeat('s', count($top_destinations)), ...$top_destinations);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$destinations = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<div class="Packages">
  <h2>Top Destinations In India</h2>
  <div>
    <?php
    if (count($destinations) > 0) {
      // First large destination (Mumbai)
      echo '<div class="package p-first" id="' . htmlspecialchars($destinations[0]['name']) . 'show">';
      echo '<a href="destination-details.php?name=' . urlencode($destinations[0]['name']) . '">';
      echo '<img src="Images/' . htmlspecialchars($destinations[0]['image']) . '" alt="' . htmlspecialchars($destinations[0]['name']) . '">';
      echo '<p>' . htmlspecialchars($destinations[0]['name']) . '</p>';
      echo '</a>';
      echo '</div>';
      
      // Two small destinations (Ayodhya and Shimla)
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
      
      // Two more small destinations (Manali and Rishikesh)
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
  
  <!-- Add a "View All Destinations" button -->
  <div style="text-align: center; margin-top: 2vh;">
    <a href="destinations.php" class="view-all-button">View All Destinations</a>
  </div>
</div>

<style>
.view-all-button {
  padding: 10px 25px;
  background: linear-gradient(90deg, #007bff -26.47%, #003566 97.77%);
  color: white;
  border: none;
  border-radius: 20px;
  font-size: 0.95rem;
  cursor: pointer;
  transition: all 0.3s ease;
  white-space: nowrap;
  min-width: 120px;
  max-width: 200px;
  text-decoration: none;
  display: inline-block;
}

.view-all-button:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 15px rgba(0, 123, 255, 0.2);
}
</style> 