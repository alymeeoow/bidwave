<?php
session_start(); 

include_once "DbConnection.php";


function checkAndUpdateProductStatus() {
    global $conn;

    $sql = "SELECT DISTINCT product_id FROM bidwave_user_bids";

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $productId = $row['product_id'];

            
            $productExistsSql = "SELECT product_id FROM bidwave_products WHERE product_id = $productId";
            $productExistsResult = $conn->query($productExistsSql);

            if ($productExistsResult->num_rows == 0) {
                
                $updateStatusSql = "UPDATE bidwave_user_bids SET status = 'finished' WHERE product_id = $productId";
                if ($conn->query($updateStatusSql) !== TRUE) {
                    echo "Error updating product status: " . $conn->error;
                }
            }
        }
    } else {
        echo "No products found in bidwave_user_bids table";
    }
}


function checkAndUpdateUserResult() {
    global $conn;

    if (!isset($_SESSION['user_id'])) {
        echo "User not logged in";
        return;
    }

    $userId = $_SESSION['user_id'];

    $sql = "SELECT DISTINCT product_id FROM bidwave_user_bids WHERE user_id = '$userId'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $productId = $row['product_id'];

            $checkStatusSql = "SELECT status FROM bidwave_user_bids WHERE product_id = $productId AND user_id = '$userId'";
            $statusResult = $conn->query($checkStatusSql);

            if ($statusResult->num_rows > 0) {
                $statusRow = $statusResult->fetch_assoc();
                $status = $statusRow['status'];

                if ($status == 'finished') {
                    $checkHighestBidderSql = "SELECT highest_bidder FROM bidwave_product_history WHERE product_id = $productId";
                    $highestBidderResult = $conn->query($checkHighestBidderSql);

                    if ($highestBidderResult->num_rows > 0) {
                        $highestBidderRow = $highestBidderResult->fetch_assoc();
                        $highestBidderId = $highestBidderRow['highest_bidder'];

                        if ($highestBidderId == $userId) {
                            $updateUserResultSql = "UPDATE bidwave_user_bids SET result = 'win' WHERE product_id = $productId AND user_id = '$userId'";
                        } else {
                            $updateUserResultSql = "UPDATE bidwave_user_bids SET result = 'lose' WHERE product_id = $productId AND user_id = '$userId'";
                        }
                        
                        if ($conn->query($updateUserResultSql) !== TRUE) {
                            echo "Error updating user result: " . $conn->error;
                        }
                    }
                }
            }
        }
    }


}



checkAndUpdateProductStatus();
checkAndUpdateUserResult();
?>
