<?php

require_once "dbConnection.php";


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username_or_email = $_POST["username_or_email"];
    $password = $_POST["password"];

  
    $sql = "SELECT * FROM bidwave_admin WHERE username = ? OR email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $username_or_email, $username_or_email);
    $stmt->execute();
    $result = $stmt->get_result();

  
    if ($result->num_rows === 1) {

        $admin = $result->fetch_assoc();

    
        if (password_verify($password, $admin["password"])) {
            
            session_start();

         
            $_SESSION["admin_id"] = $admin["admin_id"];

        
            header("Location: ../admin/admin.php");
            exit();
        } else {
            $errorBannerMessage = "Invalid username/email or password.";
        }
    } else {
        $errorBannerMessage = "Invalid username/email or password.";
    }

    $stmt->close();
}
?>
