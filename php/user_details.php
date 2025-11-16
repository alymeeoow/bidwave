<?php
require 'dbConnection.php'; 
session_start();

$successBannerMessage = "";
$errorBannerMessage = "";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $first_name = $_POST["first_name"];
    $last_name = $_POST["last_name"];
    $birthdate = $_POST["birthdate"];
    $age = $_POST["age"];
    $facebook_link = $_POST["facebook_link"];
    $tiktok_link = $_POST["tiktok_link"];
    $twitter_link = $_POST["twitter_link"];
    $instagram_link = $_POST["instagram_link"];

    $stmt = $conn->prepare("INSERT INTO bidwave_user_details (user_id, first_name, last_name, birthday, age, facebook_link, tiktok_link, twitter_link, instagram_link) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

    if (!$stmt) {
        $errorBannerMessage = "Prepare statement failed: " . $conn->error;
    } else {
        $stmt->bind_param("isssissss", $user_id, $first_name, $last_name, $birthdate, $age, $facebook_link, $tiktok_link, $twitter_link, $instagram_link);
        if ($stmt->execute()) {
            $successBannerMessage = "User details saved successfully.";
            header("Location: ../user/landing.php");
        } else {
            $errorBannerMessage = "Error executing statement: " . $conn->error;
        }
        $stmt->close();
    }
}

$conn->close();
?>
