<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: admin_login.php");
    exit;
}

include "DB_connection.php";

if (isset($_GET['file'])) {
    $file_name = basename($_GET['file']);
    
    // Verify the user has permission to download this file
    if ($_SESSION['role'] == "admin") {
        $sql = "SELECT ts.submission_file 
                FROM task_submissions ts
                WHERE ts.submission_file = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$file_name]);
    } else {
        $sql = "SELECT ts.submission_file 
                FROM task_submissions ts
                WHERE ts.submission_file = ? AND ts.user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$file_name, $_SESSION['id']]);
    }
    
    $file = $stmt->fetch();
    
    if ($file) {
        $file_path = '../employee/Task Management System/uploads/tasks/' . $file_name;
        
        if (file_exists($file_path)) {
            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="'.basename($file_path).'"');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            header('Content-Length: ' . filesize($file_path));
            readfile($file_path);
            exit;
        }
    }
}

header("Location: tasks.php?error=File not found or you don't have permission to download it");
exit;
?>