<?php


include_once "dbConnection.php";
// Function to update user status to "offline"
function updateUserStatusOffline($conn) {
    // Ensure session is started
    session_start();

    // Check if user is logged in
    if (isset($_SESSION['user_id'])) {
        // Retrieve user ID from session
        $userId = $_SESSION['user_id'];
        $status = "offline";

        // Prepare SQL statement
        $query = "UPDATE bidwave_users SET status = ? WHERE user_id = ?";
        $stmt = $conn->prepare($query);

        // Check if preparation of SQL statement succeeded
        if (!$stmt) {
            die("Error preparing statement: " . $conn->error);
        }

        // Bind parameters and execute statement
        $stmt->bind_param('si', $status, $userId);
        $stmt->execute();

        // Check if execution of SQL statement succeeded
        if ($stmt->error) {
            die("Error executing statement: " . $stmt->error);
        }

        // Close statement
        $stmt->close();
    }
}
?>
