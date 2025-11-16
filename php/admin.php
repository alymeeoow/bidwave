<?php
session_start(); 

include "dbConnection.php";

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$sqlTotalUsers = "SELECT COUNT(*) AS total_users FROM bidwave_users";
$resultTotalUsers = $conn->query($sqlTotalUsers);

$totalUsers = 0;
if ($resultTotalUsers->num_rows > 0) {
    $rowTotalUsers = $resultTotalUsers->fetch_assoc();
    $totalUsers = $rowTotalUsers['total_users'];
}


$sqlUsers = "SELECT * FROM bidwave_users ORDER by  username ASC ";
$resultUsers = $conn->query($sqlUsers);

$conn->close();
?>