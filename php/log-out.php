<?php
session_start(); 

include_once "dbConnection.php"; 
include_once "OfflineStatus.php"; 


updateUserStatusOffline($conn);


$_SESSION = array();

// Destroy the session
session_destroy();


header("Location: ../templates/html/user/login.php");
exit;
?>
