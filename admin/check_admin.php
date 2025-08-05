<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../includes/db_connect.php';

// Check if admin_users table exists
$table_check = $conn->query("SHOW TABLES LIKE 'admin_users'");
if ($table_check->num_rows == 0) {
    die("admin_users table does not exist. Please run setup.php first.");
}

// Check admin user
$sql = "SELECT id, username, email, role, status FROM admin_users WHERE username = 'admin'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $admin = $result->fetch_assoc();
    echo "Admin user found:<br>";
    echo "Username: " . htmlspecialchars($admin['username']) . "<br>";
    echo "Email: " . htmlspecialchars($admin['email']) . "<br>";
    echo "Role: " . htmlspecialchars($admin['role']) . "<br>";
    echo "Status: " . htmlspecialchars($admin['status']) . "<br>";
    
    // Create a new admin user with a known password
    $new_password = password_hash('admin123', PASSWORD_DEFAULT);
    $update_sql = "UPDATE admin_users SET password = ? WHERE username = 'admin'";
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("s", $new_password);
    
    if ($stmt->execute()) {
        echo "<br>Admin password has been reset to: admin123";
    } else {
        echo "<br>Error resetting password: " . $stmt->error;
    }
} else {
    // Create admin user if not exists
    $password = password_hash('admin123', PASSWORD_DEFAULT);
    $sql = "INSERT INTO admin_users (username, password, email, role, status) VALUES ('admin', ?, 'admin@destin-ease.com', 'super_admin', 'active')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $password);
    
    if ($stmt->execute()) {
        echo "Admin user created successfully!<br>";
        echo "Username: admin<br>";
        echo "Password: admin123";
    } else {
        echo "Error creating admin user: " . $stmt->error;
    }
}
?> 