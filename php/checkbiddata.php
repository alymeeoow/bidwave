<?php

include_once "dbConnection.php";


if(isset($_POST['product_id'])) {

    $productId = $_POST['product_id'];


    $checkBidDataQuery = "SELECT COUNT(*) AS bid_count FROM bidwave_bids WHERE product_id = ?";
    $stmt = $conn->prepare($checkBidDataQuery);
    $stmt->bind_param("i", $productId);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

  
    if($row['bid_count'] > 0) {
      
        echo 'data_exists';
    } else {
       
        echo 'no_data';
    }
    $stmt->close();
} else {
    
    echo 'product_id_not_provided';
}


$conn->close();
?>
