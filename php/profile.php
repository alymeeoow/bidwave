<?php
require 'dbConnection.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_GET['user_id'] ?? $_SESSION['user_id'];

// Query to fetch user's profile information
$queryProfile = "SELECT email, age, birthday, first_name, last_name, facebook_link, tiktok_link, twitter_link, instagram_link, bio
                 FROM bidwave_users u
                 LEFT JOIN bidwave_user_details d ON u.user_id = d.user_id
                 WHERE u.user_id = ?";
$stmtProfile = $conn->prepare($queryProfile);
$stmtProfile->bind_param("i", $user_id); 
$stmtProfile->execute();
$stmtProfile->store_result();
$stmtProfile->bind_result($email, $age, $birthdate, $firstName, $lastName, $facebook, $tiktok, $twitter, $instagram, $bio);
$stmtProfile->fetch();
$stmtProfile->close();

// Query to fetch user's bid history
$queryBidHistory = "SELECT u.email, d.age, d.birthday, d.first_name, d.last_name, d.facebook_link, d.tiktok_link, d.twitter_link, d.instagram_link, d.bio,
                          b.history_bid_id, b.product_id, b.item_name, b.item_description, b.bid_amount, b.status, b.result, 
                          DATE_FORMAT(b.bid_timestamp, '%M %d, %Y %h:%i %p') AS formatted_bid_timestamp,
                          CASE 
                              WHEN b.status = 'ongoing' THEN p.photo_path
                              WHEN b.status = 'finished' THEN ph.photo_path
                          END AS photo_path,
                          t.payment_status
                  FROM bidwave_users u 
                  LEFT JOIN bidwave_user_details d ON u.user_id = d.user_id 
                  LEFT JOIN bidwave_user_bids b ON u.user_id = b.user_id
                  LEFT JOIN bidwave_products p ON b.product_id = p.product_id
                  LEFT JOIN bidwave_transactions t ON b.product_id = t.product_id
                  LEFT JOIN bidwave_product_history ph ON b.product_id = ph.product_id
                  WHERE u.user_id = ? 
                  AND b.product_id IN (SELECT DISTINCT product_id FROM bidwave_user_bids WHERE user_id = ?)
                  GROUP BY u.email, d.age, d.birthday, d.first_name, d.last_name, d.facebook_link, d.tiktok_link, d.twitter_link, d.instagram_link, d.bio, b.product_id
                  ORDER BY b.bid_timestamp DESC";

$stmtBidHistory = $conn->prepare($queryBidHistory);
$stmtBidHistory->bind_param("ii", $user_id, $user_id); 
$stmtBidHistory->execute();
$resultBidHistory = $stmtBidHistory->get_result();

// Fetch bid history
$userBidHistory = [];
while ($bid = $resultBidHistory->fetch_assoc()) {
    // Determine the payment status display value
    $payment_status_display = '';
    if ($bid['payment_status'] == 'Paid') {
        $payment_status_display = 'Paid';
    } elseif ($bid['payment_status'] == 'CashonDelivery') {
        $payment_status_display = 'Cash on Delivery';
    } else {
        $payment_status_display = 'Pending';
    }
    
    // Store the bid details in the userBidHistory array
    $userBidHistory[] = array(
        'history_bid_id' => $bid['history_bid_id'],
        'product_id' => $bid['product_id'],
        'item_name' => $bid['item_name'],
        'item_description' => $bid['item_description'],
        'bid_amount' => $bid['bid_amount'],
        'status' => $bid['status'],
        'result' => $bid['result'],
        'bid_timestamp' => $bid['formatted_bid_timestamp'],
        'photo_path' => $bid['photo_path'],
        'payment_status' => $payment_status_display
    );
}

$stmtBidHistory->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <link rel="stylesheet" href="../../../static/style/profile.css">
    <link rel="shortcut icon" href="../../../static/images/logo/b.jpg">
</head>

<body>
    <form
