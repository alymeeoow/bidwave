<?php

include_once "dbConnection.php";

if(isset($_POST['product_id'])) {

    $product_id = $_POST['product_id'];


    $query = "SELECT bid_amount FROM bidwave_bids WHERE product_id = ? ORDER BY bid_timestamp DESC LIMIT 1";

    if ($stmt = $conn->prepare($query)) {
        $stmt->bind_param('i', $product_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
       
            $row = $result->fetch_assoc();
            echo $row['bid_amount'];
        } else {
           
            $startingPriceQuery = "SELECT starting_price FROM bidwave_products WHERE product_id = ?";
            if ($startingPriceStmt = $conn->prepare($startingPriceQuery)) {
                $startingPriceStmt->bind_param('i', $product_id);
                $startingPriceStmt->execute();
                $startingPriceResult = $startingPriceStmt->get_result();
                if ($startingPriceResult->num_rows > 0) {
                    $startingPriceRow = $startingPriceResult->fetch_assoc();
                    echo $startingPriceRow['starting_price'];
                } else {
                    echo '0'; 
                }
            } else {
                echo "Failed to prepare starting price SQL statement: " . $conn->error;
            }
        }
    } else {
        echo "Failed to prepare SQL statement: " . $conn->error;
    }
} else {
    echo "Product ID is not set.";
}
?>
