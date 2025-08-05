<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../includes/db_connect.php';

// Read and execute the SQL file
$sql_file = file_get_contents('database/admin_tables.sql');

// Split the SQL file into individual statements
$statements = array_filter(array_map('trim', explode(';', $sql_file)));

$success = true;
$errors = [];

foreach ($statements as $statement) {
    if (!empty($statement)) {
        if (!$conn->query($statement)) {
            $success = false;
            $errors[] = "Error executing statement: " . $conn->error;
        }
    }
}

if ($success) {
    echo "Database tables created successfully!<br>";
    echo "You can now <a href='index.php'>login to the admin panel</a>.";
} else {
    echo "Errors occurred while creating tables:<br>";
    foreach ($errors as $error) {
        echo "- " . $error . "<br>";
    }
}
?> 