<?php
require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/SMTP.php';
require 'PHPMailer-master/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$successBannerMessage = "";
$errorBannerMessage = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include_once 'dbConnection.php';

    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (strlen($password) < 8) {
        $errorBannerMessage = "Password must be at least 8 characters long.";
    } elseif (strtolower($password) === strtolower($email) || strtolower($password) === strtolower($username)) {
        $errorBannerMessage = "Password cannot be the same as your email or username.";
    } elseif ($password !== $confirm_password) {
        $errorBannerMessage = "Password and Confirm Password do not match.";
    } else {
        // Check if username or email already exists in bidwave_users table
        $checkUserQuery = "SELECT * FROM bidwave_users WHERE email = ? OR username = ?";
        $checkUserStmt = $conn->prepare($checkUserQuery);
        $checkUserStmt->bind_param("ss", $email, $username);
        $checkUserStmt->execute();
        $checkUserResult = $checkUserStmt->get_result();

        if ($checkUserResult->num_rows > 0) {
            $errorBannerMessage = "An account with the provided email or username already exists.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            $insertTempQuery = "INSERT INTO temporary_users (username, email, password) VALUES (?,?,?)";
            $insertTempStmt = $conn->prepare($insertTempQuery);
            
            if (!$insertTempStmt) {
                $errorBannerMessage = "Error: " . $conn->error;
            } else {
                $insertTempStmt->bind_param("sss", $username, $email, $hashed_password);
                
                if ($insertTempStmt->execute()) {
                    
                    $mail = new PHPMailer(true);
                    try {
                        $mail->isSMTP();
                        $mail->Host  = "smtp.gmail.com";
                        $mail->SMTPAuth = true;
                        $mail->Username = 'email@gmail.com'; 
                        $mail->Password = 'password
                        '; 
                        $mail->SMTPSecure = 'tls';
                        $mail->Port = 587;

                        $mail->setFrom('email@gmail.com', 'bidwave');
                        $mail->addAddress($email, $username);

                        $mail->isHTML(true);
                        $mail->Subject = 'Confirmation Link for Your Registration';
                        $mail->Body = 'Click on the following link to confirm your registration: <a href="http://localhost:3000/Bid/php/confirm.php?email=' . urlencode($email) . '">Confirm Registration</a>';
                        $mail->AltBody = 'Please click on the link to confirm you registration: http://localhost:3000/Bid/php/confirm.php';

                        $mail->send();
                        $successBannerMessage = "Registration successful. Please check your email for the confirmation link.";
                    } catch (Exception $e) {
                        $errorBannerMessage = "Error sending email: {$mail->ErrorInfo}";
                    }
                } else {
                    $errorBannerMessage = "Error executing statement: " . $insertTempStmt->error;
                }
                $insertTempStmt->close();
            }
        }
        $checkUserStmt->close();
    }
    $conn->close();
}
?>
