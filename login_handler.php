<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start output buffering to prevent headers already sent issues
ob_start();

// Set secure headers
header("Content-Security-Policy: default-src 'self' https: 'unsafe-inline'; script-src 'self' https: 'unsafe-inline'; style-src 'self' https: 'unsafe-inline' fonts.googleapis.com; font-src 'self' fonts.gstatic.com;");

require_once "connect.php";
require_once "Session.php";

if(isset($_POST["submit"])){
    $username = mysqli_real_escape_string($conn, $_POST["username"]);
    $password = $_POST["password"];
    
    $sql = "SELECT Id as user_id, username, Email, FirstName, LastName, Password, role_id, profile_picture 
            FROM users 
            WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $row = $result->fetch_assoc();
        
        if(password_verify($password, $row["Password"])){
            // Clear any existing session data
            session_unset();
            
            // Set session variables
            $_SESSION['user_id'] = (int)$row['user_id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role_id'] = (int)$row['role_id'];
            $_SESSION['email'] = $row['Email'];
            $_SESSION['firstName'] = $row['FirstName'];
            $_SESSION['lastName'] = $row['LastName'];
            $_SESSION['profile_picture'] = !empty($row['profile_picture']) ? $row['profile_picture'] : null;
            $_SESSION['login_timestamp'] = time();

            // Clear all output buffers
            while (ob_get_level()) {
                ob_end_clean();
            }

            // Redirect based on role
            switch ($_SESSION['role_id']) {
                case 4: // Customer
                    header("Location: index.php");
                    exit();
                case 3: // Crew
                    header("Location: kfood_crew/dashboard.php");
                    exit();
                case 2: // Admin
                    header("Location: kfood_admin/admin_pg.php");
                    exit();
                case 1: // Super Admin
                    header("Location: kfood_admin/SA_login.php");
                    exit();
                default:
                    $error = "Invalid user role";
            }
        } else {
            $error = "Invalid password";
        }
    } else {
        $error = "Username not found";
    }
}

// If we get here, either there was no submission or there was an error
?>
<!DOCTYPE html>
<html lang="en">
<!-- Rest of your HTML code remains the same -->