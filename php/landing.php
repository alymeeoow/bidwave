<?php
session_start();
error_reporting(E_ALL);

include "dbConnection.php";

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT p.product_id, p.name AS item_name, p.description AS item_description, 
p.start_time, p.end_time, p.photo_path, p.name, p.description, p.category,
COALESCE(MAX(b.bid_amount), p.starting_price) AS current_bid,
COALESCE(MAX(b.user_id), 'No bidder') AS highest_bidder_id
FROM bidwave_products p
LEFT JOIN bidwave_bids b ON p.product_id = b.product_id
GROUP BY p.product_id";

$result = $conn->query($sql);

if (!$result) {
    die("Query failed: " . $conn->error);
}

$rows = array();
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        
        $productHistorySql = "SELECT * FROM bidwave_product_history WHERE product_id = '{$row['product_id']}'";
        $productHistoryResult = $conn->query($productHistorySql);
        if ($productHistoryResult && $productHistoryResult->num_rows > 0) {
 
            $updateStatusSql = "UPDATE bidwave_user_bids SET status = 'finished' WHERE product_id = '{$row['product_id']}'";
            if ($conn->query($updateStatusSql) !== TRUE) {
                echo "Error updating product status: " . $conn->error;
            }
            
   
            if ($row['highest_bidder_id'] == $_SESSION['user_id']) {
           
                $updateResultSql = "UPDATE bidwave_user_bids SET result = 'win' WHERE product_id = '{$row['product_id']}' AND user_id = '{$_SESSION['user_id']}'";
                if ($conn->query($updateResultSql) !== TRUE) {
                    echo "Error updating product result: " . $conn->error;
                }
            } else {
                $updateResultSql = "UPDATE bidwave_user_bids SET result = 'ongoing' WHERE product_id = '{$row['product_id']}' AND user_id = '{$_SESSION['user_id']}'";
                if ($conn->query($updateResultSql) !== TRUE) {
                    echo "Error updating product result: " . $conn->error;
                }
            }
        } else {
       
            $updateStatusSql = "UPDATE bidwave_user_bids SET status = 'ongoing' WHERE product_id = '{$row['product_id']}'";
            if ($conn->query($updateStatusSql) !== TRUE) {
                echo "Error updating product status: " . $conn->error;
            }
        }
        
        $rows[] = $row;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['product_id']) && isset($_POST['bid_amount'])) {

    if (!isset($_SESSION['user_id'])) {
        echo "User not logged in";
    } else {
        $userId = $_SESSION['user_id'];
        $productId = $_POST['product_id'];
        $bidAmount = $_POST['bid_amount'];

        if (!is_numeric($bidAmount) || $bidAmount <= 0) {
            echo "Invalid bid amount";
        } else {
          
            $deletePreviousBidsSql = "DELETE FROM bidwave_bids WHERE product_id = '$productId' AND user_id = '$userId'";
            if ($conn->query($deletePreviousBidsSql) === TRUE) {
                echo "Previous bids deleted successfully";
            } else {
                echo "Error deleting previous bids: " . $conn->error;
            }

         
            $deleteLowerBidsSql = "DELETE FROM bidwave_bids WHERE product_id = '$productId' AND bid_amount < '$bidAmount'";
            if ($conn->query($deleteLowerBidsSql) === TRUE) {
                echo "Lower bids deleted successfully";
            } else {
                echo "Error deleting lower bids: " . $conn->error;
            }

      
            $insertBidSql = "INSERT INTO bidwave_bids (product_id, bid_amount, user_id) VALUES ('$productId', '$bidAmount', '$userId')";
            if ($conn->query($insertBidSql) === TRUE) {
                echo "Bid placed successfully";

                $bidTimestamp = date('Y-m-d H:i:s');

                $productInfoSql = "SELECT name AS item_name, description AS item_description FROM bidwave_products WHERE product_id = '$productId'";
                $productInfoResult = $conn->query($productInfoSql);
                if ($productInfoResult && $productInfoResult->num_rows > 0) {
                    $productInfoRow = $productInfoResult->fetch_assoc();
                    $itemName = $productInfoRow['item_name'];
                    $itemDescription = $productInfoRow['item_description'];

                  
                    $insertUserBidSql = "INSERT INTO bidwave_user_bids (user_id, product_id, item_name, item_description, bid_amount, status, result, bid_timestamp)
                    VALUES ('$userId', '$productId', '$itemName', '$itemDescription', '$bidAmount', 'ongoing', 'ongoing', '$bidTimestamp')";
                
                    if ($conn->query($insertUserBidSql) === TRUE) {
                        echo "Bid details inserted into user bids successfully";
                    } else {
                        echo "Error inserting bid details into user bids: " . $conn->error;
                    }
                } else {
                    echo "Error fetching product information: " . $conn->error;
                }

            } else {
                echo "Error placing bid: " . $conn->error;
            }
        }
    }
}
?>
