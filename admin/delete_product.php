<?php
session_start();
// Ensure the admin is logged in
if (!isset($_SESSION['admin_loggedin']) || $_SESSION['admin_loggedin'] !== true) {
    header('location: login.php');
    exit;
}

include '../db_connect.php';

// Check if an ID is provided in the URL
if (isset($_GET['id'])) {
    $product_id = $_GET['id'];

    // Prepare a delete statement to prevent SQL injection
    $sql = "DELETE FROM products WHERE id = ?";

    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("i", $product_id);

        // Attempt to execute the prepared statement
        if ($stmt->execute()) {
            // Redirect to admin index page with a success message
            header("location: index.php?status=deleted");
        } else {
            echo "Oops! Something went wrong. Please try again later.";
        }
        // Close statement
        $stmt->close();
    }
}

// Close connection
$conn->close();
?>