<?php
session_start();

$successBanner = "";
$errorBannerMessage = "";

require 'dbConnection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username_or_email = $_POST['username_or_email']; 
    $password = $_POST['password'];

    $query = "SELECT * FROM bidwave_users WHERE (username = ? OR email = ?)";
    $stmt = $conn->prepare($query);

    if (!$stmt) {
        $errorBannerMessage = "Prepare statement failed: " . $conn->error;
    } else {
        $stmt->bind_param("ss", $username_or_email, $username_or_email);
        $stmt->execute();

        if ($stmt->errno) {
            $errorBannerMessage = "Query execution failed: " . $stmt->error;
        } else {
            $result = $stmt->get_result();

            if (!$result) {
                $errorBannerMessage = "Getting result set failed: " . $stmt->error;
            } else {
                if ($result->num_rows === 1) {
                    $user = $result->fetch_assoc();

                    if (password_verify($password, $user['password'])) {
                        $_SESSION['user_id'] = $user['user_id'];
                        $_SESSION['email'] = $user['email'];

                    
                        $query_details = "SELECT * FROM bidwave_user_Details WHERE user_id = ?";
                        $stmt_details = $conn->prepare($query_details);
                        $stmt_details->bind_param("i", $_SESSION['user_id']);
                        $stmt_details->execute();
                        $result_details = $stmt_details->get_result();

                        if ($result_details->num_rows === 0) {
                           
                            header("Location: ../user/user_details.php");
                            exit;
                        } else {
                          
                            header("Location: ../user/landing.php");
                            exit;
                        }
                    } else {
                        $errorBannerMessage = "Incorrect email or password.";
                    }
                } else {
                    $errorBannerMessage = "Incorrect email or password.";
                }
            }
        }
        
        $stmt->close();
    }
}
?>
