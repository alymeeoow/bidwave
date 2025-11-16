<?php
session_start(); 

include "dbConnection.php";

function transferAndDelete() {
    global $conn;

    $conn->begin_transaction();

    $transferSql = "INSERT INTO bidwave_product_history (product_id, start_time, end_time, photo_path, name, description, category, highest_bidder, bid_amount)
                    SELECT product_id, start_time, end_time, photo_path, name, description, category, null AS highest_bidder, null AS bid_amount
                    FROM bidwave_products";
    if ($conn->query($transferSql) !== TRUE) {
        echo "Error transferring product details: " . $conn->error;
        $conn->rollback();
        return false;
    }

    $conn->commit();

    return true;
}
?>
