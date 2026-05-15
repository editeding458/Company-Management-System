<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include "DB_connection.php";
    
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $message = $_POST['message'] ?? '';
    
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        header("Location: ../homeindex.php?contact_error=All fields are required");
        exit();
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: ../homeindex.php?contact_error=Invalid email format");
        exit();
    }
    
    try {
        $sql = "INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$name, $email, $subject, $message]);
        
        header("Location: ../homeindex.php?contact_success=Your message has been sent successfully");
        exit();
    } catch (PDOException $e) {
        header("Location: ../homeindex.php?contact_error=Error sending message");
        exit();
    }
} else {
    header("Location: ../homeindex.php");
    exit();
}
?>