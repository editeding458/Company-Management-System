<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../admin_login.php");
    exit();
}

if (isset($_GET['id'])) {
    include "DB_connection.php";
    
    $id = $_GET['id'];
    $sql = "UPDATE contact_messages SET status='read' WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
}

header("Location: contact_messages.php");
exit();
?>