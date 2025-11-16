<?php
require 'dbConnection.php'; 

if (isset($_GET['email'])) {
    $email = $_GET['email'];

    $query = "SELECT * FROM temporary_users WHERE email = ? AND confirmed = 'pending'";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
       
        $user = $result->fetch_assoc();
        $username = $user['username']; 
        $email = $user['email'];
        $password = $user['password'];

        $insertQuery = "INSERT INTO bidwave_users (username, email, password) VALUES (?, ?, ?)";
        $insertStmt = $conn->prepare($insertQuery);
        $insertStmt->bind_param("sss", $username, $email, $password);
        
        if ($insertStmt->execute()) {
            $deleteQuery = "DELETE FROM temporary_users WHERE email = ?";
            $deleteStmt = $conn->prepare($deleteQuery);
            $deleteStmt->bind_param("s", $email);
            if ($deleteStmt->execute()) {
                
                header("Location: ../templates/html/user/confirm_message.html");
                exit();
            } else {
                echo "Error deleting user from temporary_users table: " . $conn->error;
            }
        } else {
            echo "Error inserting user into bidwaveusers table: " . $conn->error;
        }
        
    } else {
        echo "Invalid confirmation link or user already confirmed.";
     
        $deleteInvalidQuery = "DELETE FROM temporary_users WHERE email = ?";
        $deleteInvalidStmt = $conn->prepare($deleteInvalidQuery);
        $deleteInvalidStmt->bind_param("s", $email);
        $deleteInvalidStmt->execute();
        $deleteInvalidStmt->close();
    }

    $stmt->close();
    if(isset($insertStmt)) $insertStmt->close(); 
    if(isset($deleteStmt)) $deleteStmt->close(); 
} else {
    echo "Invalid confirmation link.";
}
?>
