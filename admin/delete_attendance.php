<?php
session_start();
if (isset($_SESSION['role']) && $_SESSION['role'] == "admin") {
    include "DB_connection.php";

    // Check if ID is provided
    if (!isset($_GET['id'])) {
        header("Location: attendance.php?error=Invalid attendance ID");
        exit;
    }

    $attendance_id = $_GET['id'];

    // Verify record exists
    $sql = "SELECT id FROM attendance WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$attendance_id]);
    
    if ($stmt->rowCount() == 0) {
        header("Location: attendance.php?error=Attendance record not found");
        exit;
    }

    // Delete record
    try {
        $sql = "DELETE FROM attendance WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$attendance_id]);
        
        header("Location: attendance.php?success=Attendance record deleted successfully");
        exit;
    } catch(PDOException $e) {
        error_log("Attendance delete error: " . $e->getMessage());
        header("Location: attendance.php?error=Error deleting attendance record");
        exit;
    }
} else {
    header("Location: admin_login.php");
    exit;
}