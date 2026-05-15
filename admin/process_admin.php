<?php
session_start();
require_once 'db_connection.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if(empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        header("Location: add_admin.php?error=All fields are required");
        exit();
    }

    if($password !== $confirm_password) {
        header("Location: add_admin.php?error=Passwords do not match");
        exit();
    }

    if(strlen($password) < 4) {
        header("Location: add_admin.php?error=Password must be at least 4 characters long");
        exit();
    }

    try {
        // Check if username/email exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = :username OR email = :email");
        $stmt->execute([':username' => $username, ':email' => $email]);
        if($stmt->rowCount() > 0) {
            header("Location: add_admin.php?error=Username or email already exists");
            exit();
        }

        // Insert admin
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (:username, :email, :password, 'admin')");
        $stmt->execute([':username' => $username, ':email' => $email, ':password' => $hashed_password]);

        header("Location: add_admin.php?success=Admin added successfully");
        exit();

    } catch(PDOException $e) {
        header("Location: add_admin.php?error=Database error: ".$e->getMessage());
        exit();
    }
} else {
    header("Location: add_admin.php?error=Invalid request");
    exit();
}
?>
