<?php
require 'dbConnection.php'; 

session_start();

$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id) {
    header("Location: login.php");
    exit();
}


function getUserDetails($conn, $user_id) {
    $query = "SELECT * FROM bidwave_user_details WHERE user_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        return $result->fetch_assoc();
    } else {
        return false; 
    }
}


function updateUserDetails($conn, $user_id, $first_name, $last_name, $birthdate, $age, $facebook_link, $tiktok_link, $twitter_link, $instagram_link) {
    $query = "UPDATE bidwave_user_details SET first_name=?, last_name=?, birthday=?, age=?, facebook_link=?, tiktok_link=?, twitter_link=?, instagram_link=? WHERE user_id=?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sssissssi", $first_name, $last_name, $birthdate, $age, $facebook_link, $tiktok_link, $twitter_link, $instagram_link, $user_id);
    return $stmt->execute();
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $birthdate = $_POST['birthdate'];
    $age = $_POST['age'];
    $facebook_link = $_POST['facebook_link'] ?? "";
    $tiktok_link = $_POST['tiktok_link'] ?? "";
    $twitter_link = $_POST['twitter_link'] ?? "";
    $instagram_link = $_POST['instagram_link'] ?? "";

    if (updateUserDetails($conn, $user_id, $first_name, $last_name, $birthdate, $age, $facebook_link, $tiktok_link, $twitter_link, $instagram_link)) {
   
        header("Location: profile.php");
        exit();
    } else {
     
        echo "Failed to update user details.";
    }
}


$userDetails = getUserDetails($conn, $user_id);
if (!$userDetails) {
    
    echo "User details not found.";
    exit();
}

$first_name = $userDetails['first_name'];
$last_name = $userDetails['last_name'];
$birthdate = $userDetails['birthday'];
$age = $userDetails['age'];
$facebook_link = $userDetails['facebook_link'];
$tiktok_link = $userDetails['tiktok_link'];
$twitter_link = $userDetails['twitter_link'];
$instagram_link = $userDetails['instagram_link'];
?>


