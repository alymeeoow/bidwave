<?php

function updateUserStatusOnline($conn) {

   
    
    if (isset($_SESSION['user_id'])) {
    
        $userId = $_SESSION['user_id'];
        $status = "online";

        
        $query = "UPDATE bidwave_users SET status = ? WHERE user_id = ?";
        $stmt = $conn->prepare($query);

      
        if (!$stmt) {
            die("Error preparing statement: " . $conn->error);
        }

     
        $stmt->bind_param('si', $status, $userId);
        $stmt->execute();

 
        if ($stmt->error) {
            die("Error executing statement: " . $stmt->error);
        }

      
        $stmt->close();
    }
}
?>
