<?php
require_once "DbConnection.php"; 
session_start(); 

$errorBannerMessage = "";


function fetchUserBio($conn, $user_id) {
    $bio = "";
    $sql = "SELECT bio FROM bidwave_user_details WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        $stmt->bind_param("i", $user_id); 
        $stmt->execute();
        $stmt->bind_result($bio);
        $stmt->fetch();
        $stmt->close();
    }
    
    return $bio;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_SESSION["user_id"])) {
        header("Location: login.php");
        exit();
    }

    $bio = isset($_POST['bio']) ? $_POST['bio'] : '';

    $user_id = $_SESSION["user_id"]; 
    $sql = "UPDATE bidwave_user_details SET bio = ? WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        $errorBannerMessage = "Prepare statement failed: " . $conn->error;
    } else {
        $stmt->bind_param("si", $bio, $user_id); 
        $stmt->execute();
        
        if ($stmt->errno) {
            $errorBannerMessage = "Execution failed: " . $stmt->error;
        } else {
            header("Location: profile.php");
            exit();
        }
        
        $stmt->close();
    }
}


$user_id = $_SESSION["user_id"] ?? null;
if ($user_id) {
    $bio = fetchUserBio($conn, $user_id);
} else {
   
    header("Location: login.php");
    exit();
}
?>