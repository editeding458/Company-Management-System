<?php
session_start();
require_once 'db_connection.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] != "admin") {
    header("Location: admin_login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: add_admin.php?error=Invalid admin ID");
    exit();
}

$admin_id = $_GET['id'];

// Prevent deleting current admin
if ($admin_id == $_SESSION['user_id']) {
    header("Location: add_admin.php?error=Cannot delete your own account");
    exit();
}

try {
    // Delete admin
    $stmt = $conn->prepare("DELETE FROM users WHERE id = :id AND role = 'admin'");
    $stmt->execute([':id' => $admin_id]);

    if ($stmt->rowCount() > 0) {
        header("Location: add_admin.php?success=Admin deleted successfully");
    } else {
        header("Location: add_admin.php?error=Admin not found or cannot be deleted");
    }
    exit();
} catch (PDOException $e) {
    header("Location: add_admin.php?error=Database error: ".$e->getMessage());
    exit();
}
?>