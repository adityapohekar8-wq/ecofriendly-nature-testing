<?php
/**
 * EcoLife Contact Form Processor
 */

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize input
    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $message = filter_var($_POST['message'], FILTER_SANITIZE_STRING);

    // Basic Validation (already handled by JS, but good for security)
    if (empty($name) || empty($email) || empty($message) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: ../contact.php?status=error");
        exit;
    }

    /* 
    Optional: Store in MySQL Database
    
    $conn = new mysqli("localhost", "username", "password", "database");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    $stmt = $conn->prepare("INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $message);
    $stmt->execute();
    $stmt->close();
    $conn->close();
    */

    // Redirect back with success message
    header("Location: ../contact.php?status=success");
    exit;
} else {
    // If not POST, redirect to contact page
    header("Location: ../contact.php");
    exit;
}
?>
