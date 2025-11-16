<?php

include_once "dbConnection.php";

function fetchUserBidHistoryByUserId($userId, $conn) {
    $bidHistory = array();

    $sql = "SELECT * FROM bidwave_user_bids WHERE user_id = ?";
    $stmt = $conn->prepare($sql);

    
    $stmt->bind_param("i", $userId);

    $stmt->execute();

   
    $result = $stmt->get_result();


    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $bidHistory[] = $row;
        }
    } else {
       
        echo "No bid history found for the user.";
    }

    $stmt->close();

    return $bidHistory;
}
?>