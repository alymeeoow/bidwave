<?php
include_once("dbConnection.php");

function transferAndDelete() {
    global $conn;

    $conn->begin_transaction();

    if (isset($_POST['product_id']) && filter_var($_POST['product_id'], FILTER_VALIDATE_INT)) {
        $product_id = $_POST['product_id'];

        $transferSql = "INSERT INTO bidwave_product_history (product_id, start_time, end_time, photo_path, name, description, category, highest_bidder, bid_amount)
                        SELECT p.product_id, p.start_time, p.end_time, p.photo_path, p.name, p.description, p.category, b.user_id AS highest_bidder, b.bid_amount
                        FROM bidwave_products p
                        LEFT JOIN bidwave_bids b ON p.product_id = b.product_id
                        WHERE p.product_id = ?";
        
        $transferStmt = $conn->prepare($transferSql);
        $transferStmt->bind_param("i", $product_id);

        if ($transferStmt->execute()) {
            echo "Product details transferred successfully for product with ID: $product_id";

      
            $deleteBidsSql = "DELETE FROM bidwave_bids WHERE product_id = ?";
            $deleteStmt = $conn->prepare($deleteBidsSql);
            $deleteStmt->bind_param("i", $product_id);

            if ($deleteStmt->execute()) {
                echo "Bids deleted successfully for product with ID: $product_id";
                $conn->commit();
            } else {
                echo "Error deleting bids: " . $conn->error;
                $conn->rollback();
            }
        } else {
            echo "Error transferring product details for product with ID: $product_id. Error: " . $conn->error;
            $conn->rollback();
        }

        $transferStmt->close();
        $deleteStmt->close();
    } else {
        echo "Invalid product ID";
        $conn->rollback();
    }

    $conn->close();
}

transferAndDelete();
?>
