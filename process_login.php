<?php
// Initialize the session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set header to return JSON
header('Content-Type: application/json');

// Include config file
require_once "includes/db_connect.php";

// Define variables and initialize with empty values
$username = $password = "";
$username_err = $password_err = $login_err = "";

// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $response = array('success' => false, 'message' => '');
 
    // Check if username is empty
    if(empty(trim($_POST["username"]))){
        $response['message'] = "Please enter username.";
        echo json_encode($response);
        exit;
    } else{
        $username = trim($_POST["username"]);
    }
    
    // Check if password is empty
    if(empty(trim($_POST["password"]))){
        $response['message'] = "Please enter your password.";
        echo json_encode($response);
        exit;
    } else{
        $password = trim($_POST["password"]);
    }
    
    // Validate credentials
    if(empty($username_err) && empty($password_err)){
        // First, check if it's an admin login
        $admin_sql = "SELECT id, username, password, role, status FROM admin_users WHERE username = ?";
        if($admin_stmt = mysqli_prepare($conn, $admin_sql)){
            mysqli_stmt_bind_param($admin_stmt, "s", $param_username);
            $param_username = $username;
            
            if(mysqli_stmt_execute($admin_stmt)){
                mysqli_stmt_store_result($admin_stmt);
                
                if(mysqli_stmt_num_rows($admin_stmt) == 1){
                    mysqli_stmt_bind_result($admin_stmt, $admin_id, $admin_username, $admin_password, $admin_role, $admin_status);
                    if(mysqli_stmt_fetch($admin_stmt)){
                        if(password_verify($password, $admin_password)){
                            if($admin_status === 'active') {
                                // Admin login successful
                                $_SESSION["admin_id"] = $admin_id;
                                $_SESSION["admin_username"] = $admin_username;
                                $_SESSION["admin_role"] = $admin_role;
                                
                                // Update last login
                                $update_sql = "UPDATE admin_users SET last_login = CURRENT_TIMESTAMP WHERE id = ?";
                                $update_stmt = mysqli_prepare($conn, $update_sql);
                                mysqli_stmt_bind_param($update_stmt, "i", $admin_id);
                                mysqli_stmt_execute($update_stmt);
                                
                                // Log the login
                                $log_sql = "INSERT INTO admin_logs (admin_id, action, ip_address) VALUES (?, 'login', ?)";
                                $log_stmt = mysqli_prepare($conn, $log_sql);
                                $ip = $_SERVER['REMOTE_ADDR'];
                                mysqli_stmt_bind_param($log_stmt, "is", $admin_id, $ip);
                                mysqli_stmt_execute($log_stmt);
                                
                                $response['success'] = true;
                                $response['redirect'] = 'admin/dashboard.php';
                                echo json_encode($response);
                                exit;
                            } else {
                                $response['message'] = "Your admin account is inactive.";
                                echo json_encode($response);
                                exit;
                            }
                        } else {
                            $response['message'] = "Invalid username or password.";
                            echo json_encode($response);
                            exit;
                        }
                    }
                } else {
                    // Not an admin, check regular user
                    $user_sql = "SELECT id, username, email, mobile, password FROM users WHERE username = ?";
                    if($user_stmt = mysqli_prepare($conn, $user_sql)){
                        mysqli_stmt_bind_param($user_stmt, "s", $param_username);
                        
                        if(mysqli_stmt_execute($user_stmt)){
                            mysqli_stmt_store_result($user_stmt);
                            
                            if(mysqli_stmt_num_rows($user_stmt) == 1){
                                mysqli_stmt_bind_result($user_stmt, $user_id, $user_username, $user_email, $user_mobile, $user_password);
                                if(mysqli_stmt_fetch($user_stmt)){
                                    if(password_verify($password, $user_password)){
                                        // Regular user login successful
                                        $_SESSION["loggedin"] = true;
                                        $_SESSION["id"] = $user_id;
                                        $_SESSION["username"] = $user_username;
                                        $_SESSION["email"] = $user_email;
                                        $_SESSION["mobile"] = $user_mobile;
                                        
                                        $response['success'] = true;
                                        
                                        // Check if there's a pending search
                                        if(isset($_SESSION['pending_search']) && $_SESSION['pending_search'] === true) {
                                            unset($_SESSION['pending_search']); // Clear the pending search flag
                                            $response['redirect'] = 'booking_details.php';
                                        }
                                        // Check if there's a redirect URL stored in session
                                        else if(isset($_SESSION['redirect_after_login'])) {
                                            $response['redirect'] = $_SESSION['redirect_after_login'];
                                            unset($_SESSION['redirect_after_login']); // Clear the redirect URL
                                        } else {
                                            $response['redirect'] = 'index.php';
                                        }
                                        
                                        echo json_encode($response);
                                        exit;
                                    } else {
                                        $response['message'] = "Invalid username or password.";
                                        echo json_encode($response);
                                        exit;
                                    }
                                }
                            } else {
                                $response['message'] = "Invalid username or password.";
                                echo json_encode($response);
                                exit;
                            }
                        } else {
                            $response['message'] = "Oops! Something went wrong. Please try again later.";
                            echo json_encode($response);
                            exit;
                        }
                        mysqli_stmt_close($user_stmt);
                    }
                }
            } else {
                $response['message'] = "Oops! Something went wrong. Please try again later.";
                echo json_encode($response);
                exit;
            }
            mysqli_stmt_close($admin_stmt);
        }
    }
    
    // Close connection
    mysqli_close($conn);
    
    // If we get here, something went wrong
    $response['message'] = "An unexpected error occurred.";
    echo json_encode($response);
    exit;
}
?> 