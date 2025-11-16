<?php

include_once '../../../php/dbConnection.php';
include_once 'config.php';

session_start();


$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : '';


if (!empty($user_id)) {

    $sql = "UPDATE bidwave_transactions SET payment_status = 'Paid' WHERE user_id = '$user_id' AND payment_method = 'Paypal' AND payment_status = 'Pending'";

    if ($conn->query($sql) === TRUE) {
        echo "Purchase Successful";
    } else {
        echo "Error updating payment status: " . $conn->error;
    }

    $conn->close();
} else {
  
    echo "User ID not found";
}

?>a
