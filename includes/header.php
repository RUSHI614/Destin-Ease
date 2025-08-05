<?php
// Include config file for database connection
require_once __DIR__ . "/config.php";

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get user's first letter if logged in
$userInitial = '';
if(isset($_SESSION['id'])) {
    $sql = "SELECT username FROM users WHERE id = ?";
    if($stmt = mysqli_prepare($conn, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $_SESSION["id"]);
        if(mysqli_stmt_execute($stmt)) {
            $result = mysqli_stmt_get_result($stmt);
            if($user = mysqli_fetch_assoc($result)) {
                $userInitial = strtoupper(substr($user['username'], 0, 1));
            }
        }
    }
}
?>
<header>
  <nav class="nav-container">
    <div class="logo">
      <img src="Images/logo3 - Copy.png" alt="logo" />
      <a href="index.php">
        <p>Destin-Ease</p>
      </a>
    </div>
    <div class="nav">
      <a href="destinations.php" class="navlist">
        <i class="fa-solid fa-map-location-dot"></i>
        <span>Destinations</span>
      </a>
      <a href="trains.php" class="navlist">
        <i class="fa-solid fa-train"></i>
        <span>Trains</span>
      </a>
      <a href="hotels.php" class="navlist">
        <i class="fa-solid fa-hotel"></i>
        <span>Hotels</span>
      </a>
      <a href="weather.php" class="navlist">
        <i class="fa-solid fa-smog"></i>
        <span>Weather Forcasting</span>
      </a>
      <a href="smartpacking.php" class="navlist">
        <i class="fa-solid fa-suitcase-rolling"></i>
        <span>Smart Packing</span>
      </a>
    </div>
    <?php if(isset($_SESSION['id'])): ?>
      <a href="profile.php" class="user-initial" title="Profile">
        <?php echo htmlspecialchars($userInitial); ?>
      </a>
    <?php else: ?>
      <a href="#" class="navlist" id="loginLink">
        <i class="fa-solid fa-circle-user"></i>
        <span>Login</span>
      </a>
    <?php endif; ?>
  </nav>
</header> 