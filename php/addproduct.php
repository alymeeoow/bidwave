<?php

include_once "dbConnection.php";

$errorBanner = "";
$successBanner = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $description = $_POST["description"];
    $start_time = $_POST["start_time"];
    $end_time = $_POST["end_time"];
    $starting_price = $_POST["starting_price"];
    $category = $_POST["category"];
    $targetDir = "../../static/images/products/";
    $targetFile = $targetDir . basename($_FILES["photo"]["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    if (is_writable($targetDir)) {
        $check = getimagesize($_FILES["photo"]["tmp_name"]);
        if ($check !== false) {
            $successBanner .= "File is an image - " . $check["mime"] . ".<br>";
            $uploadOk = 1;
        } else {
            $errorBanner .= "File is not an image.<br>";
            $uploadOk = 0;
        }

        if (file_exists($targetFile)) {
            $errorBanner .= "Sorry, file already exists.<br>";
            $uploadOk = 0;
        }

        if ($_FILES["photo"]["size"] > 999999999999999) {
            $errorBanner .= "Sorry, your file is too large.<br>";
            $uploadOk = 0;
        }

        if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
            $errorBanner .= "Sorry, only JPG, JPEG, PNG & GIF files are allowed.<br>";
            $uploadOk = 0;
        }

        if ($uploadOk == 1) {
            if (move_uploaded_file($_FILES["photo"]["tmp_name"], $targetFile)) {
                $successBanner .= "The file " . htmlspecialchars(basename($_FILES["photo"]["name"])) . " has been uploaded.<br>";

                $photo_path = $targetFile;

                $stmt = $conn->prepare("INSERT INTO bidwave_products (name, description, start_time, end_time, starting_price, category, photo_path) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("ssssdss", $name, $description, $start_time, $end_time, $starting_price, $category, $photo_path);

                if ($stmt->execute() === TRUE) {
                    $product_id = $conn->insert_id;

                    $stmt->close();

                    
                   
                } else {
                    $errorBanner .= "Error inserting record into bidwave_products table: " . $stmt->error . "<br>";
                }
            } else {
                $errorBanner .= "Sorry, there was an error uploading your file.<br>";
                $errorBanner .= "Target directory: " . $targetDir . "<br>";
                $errorBanner .= "Target file: " . $targetFile . "<br>";
                $errorBanner .= "Is writable: " . (is_writable($targetDir) ? 'Yes' : 'No') . "<br>";
            }
        } else {
            $errorBanner .= "Sorry, your file was not uploaded.<br>";
        }
    } else {
        $errorBanner .= "Target directory is not writable.<br>";
    }

    $conn->close();
}