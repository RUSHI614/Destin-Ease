<?php
// Include config file
require_once "includes/config.php";
require_once "includes/email_config.php";

// Define variables and initialize with empty values
$email = $otp = $new_password = $confirm_password = "";
$email_err = $otp_err = $password_err = $confirm_password_err = "";
$response = array('success' => false, 'message' => '', 'step' => 1);

// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST"){
    
    // Check which step of the process we're on
    if(isset($_POST["email"])) {
        // Step 1: Send OTP
        if(empty(trim($_POST["email"]))){
            $email_err = "Please enter your email.";
            $response['message'] = $email_err;
        } else{
            $email = trim($_POST["email"]);
            
            // Check if email exists
            $sql = "SELECT id FROM users WHERE email = ?";
            if($stmt = mysqli_prepare($conn, $sql)){
                mysqli_stmt_bind_param($stmt, "s", $param_email);
                $param_email = $email;
                
                if(mysqli_stmt_execute($stmt)){
                    mysqli_stmt_store_result($stmt);
                    if(mysqli_stmt_num_rows($stmt) == 1){
                        // Generate OTP
                        $otp = rand(100000, 999999);
                        
                        // Store OTP in session with expiration
                        session_start();
                        $_SESSION["reset_otp"] = $otp;
                        $_SESSION["reset_email"] = $email;
                        $_SESSION["reset_otp_time"] = time();
                        
                        // Send OTP via email
                        if(sendOTPEmail($email, $otp)) {
                            $response['success'] = true;
                            $response['message'] = "OTP has been sent to your email.";
                            $response['step'] = 2;
                        } else {
                            $response['message'] = "Failed to send OTP. Please try again.";
                        }
                    } else{
                        $response['message'] = "No account found with that email.";
                    }
                } else{
                    $response['message'] = "Oops! Something went wrong. Please try again later.";
                }
                mysqli_stmt_close($stmt);
            }
        }
    }
    elseif(isset($_POST["otp"])) {
        // Step 2: Verify OTP
        if(empty(trim($_POST["otp"]))){
            $otp_err = "Please enter the OTP.";
            $response['message'] = $otp_err;
        } else{
            $otp = trim($_POST["otp"]);
            
            session_start();
            if(!isset($_SESSION["reset_otp"]) || !isset($_SESSION["reset_email"]) || !isset($_SESSION["reset_otp_time"])){
                $response['message'] = "Invalid OTP request.";
            } elseif(time() - $_SESSION["reset_otp_time"] > 600) { // 10 minutes expiration
                $response['message'] = "OTP has expired. Please request a new one.";
                unset($_SESSION["reset_otp"]);
                unset($_SESSION["reset_email"]);
                unset($_SESSION["reset_otp_time"]);
            } elseif($otp != $_SESSION["reset_otp"]){
                $response['message'] = "Invalid OTP.";
            } else {
                $response['success'] = true;
                $response['message'] = "OTP verified successfully.";
                $response['step'] = 3;
            }
        }
    }
    elseif(isset($_POST["new_password"])) {
        // Step 3: Reset Password
        if(empty(trim($_POST["new_password"]))){
            $password_err = "Please enter a new password.";     
        } elseif(strlen(trim($_POST["new_password"])) < 6){
            $password_err = "Password must have at least 6 characters.";
        } else{
            $new_password = trim($_POST["new_password"]);
        }
        
        if(empty(trim($_POST["confirm_password"]))){
            $confirm_password_err = "Please confirm password.";     
        } else{
            $confirm_password = trim($_POST["confirm_password"]);
            if(empty($password_err) && ($new_password != $confirm_password)){
                $confirm_password_err = "Password did not match.";
            }
        }
        
        if(empty($password_err) && empty($confirm_password_err)){
            session_start();
            if(!isset($_SESSION["reset_email"])){
                $response['message'] = "Invalid password reset request.";
            } else {
                $sql = "UPDATE users SET password = ? WHERE email = ?";
                if($stmt = mysqli_prepare($conn, $sql)){
                    mysqli_stmt_bind_param($stmt, "ss", $param_password, $param_email);
                    
                    $param_password = password_hash($new_password, PASSWORD_DEFAULT);
                    $param_email = $_SESSION["reset_email"];
                    
                    if(mysqli_stmt_execute($stmt)){
                        // Clear session variables
                        unset($_SESSION["reset_otp"]);
                        unset($_SESSION["reset_email"]);
                        unset($_SESSION["reset_otp_time"]);
                        
                        $response['success'] = true;
                        $response['message'] = "Password has been reset successfully.";
                        $response['redirect'] = "index.php";
                    } else{
                        $response['message'] = "Oops! Something went wrong. Please try again later.";
                    }
                    mysqli_stmt_close($stmt);
                }
            }
        } else {
            $response['message'] = $password_err ?: $confirm_password_err;
        }
    }
    
    // Send JSON response
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
    
    // Close connection
    mysqli_close($conn);
}
?> 