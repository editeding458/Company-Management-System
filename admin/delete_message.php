<?php
session_start();
if (!isset($_SESSION['role'])) {
    header("Location: ../admin_login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: contact_messages.php");
    exit();
}

include "DB_connection.php";

$id = $_GET['id'];

// Delete the message
$sql = "DELETE FROM contact_messages WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$id]);

header("Location: contact_messages.php");
exit();
?>