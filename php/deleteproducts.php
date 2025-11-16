<?php
session_start(); 

include "dbConnection.php";

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$productId = $_POST['product_id'];

$deleteSql = "DELETE FROM bidwave_products WHERE product_id = ?";
$stmt = $conn->prepare($deleteSql);
$stmt->bind_param("i", $productId);

if ($stmt->execute()) {
    echo "Product deleted successfully";
} else {
    echo "Error deleting product: " . $conn->error;
}

$stmt->close();
$conn->close();
?>
