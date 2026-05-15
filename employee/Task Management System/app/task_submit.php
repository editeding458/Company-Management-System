<?php
session_start();
if (!isset($_SESSION['role'])) {
    header("Location: ../employee_login.php");
    exit;
}

include "../DB_connection.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $task_id = $_POST['task_id'];
    $user_id = $_POST['user_id'];
    $submission_text = $_POST['submission_text'];
    
    // Verify task is assigned to this user
    $sql = "SELECT id FROM tasks WHERE id = ? AND assigned_to = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$task_id, $user_id]);
    $task = $stmt->fetch();
    
    if (!$task) {
        header("Location: ../tasks.php?error=Task not found or not assigned to you");
        exit;
    }
    
    // Handle file upload
    $file_name = null;
    if (isset($_FILES['submission_file']) && $_FILES['submission_file']['error'] == UPLOAD_ERR_OK) {
        // Check file size (1GB = 1073741824 bytes)
        if ($_FILES['submission_file']['size'] > 1073741824) {
            header("Location: ../submit_task.php?id=$task_id&error=File size exceeds 1GB limit");
            exit;
        }
        
        $upload_dir = '../uploads/tasks/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_ext = pathinfo($_FILES['submission_file']['name'], PATHINFO_EXTENSION);
        $allowed_ext = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'php', 'html', 'css', 'zip', 'js', 'sql', 'py', 'text', 'c++', 'c#', 'mp4', 'mp3', 'rar', 'rar4', 'md', 'exe', 'file folder'];
        
        if (in_array(strtolower($file_ext), $allowed_ext)) {
            $file_name = 'task_' . $task_id . '_user_' . $user_id . '_' . time() . '.' . $file_ext;
            $file_path = $upload_dir . $file_name;
            
            if (move_uploaded_file($_FILES['submission_file']['tmp_name'], $file_path)) {
                // File uploaded successfully
            } else {
                header("Location: ../submit_task.php?id=$task_id&error=File upload failed");
                exit;
            }
        } else {
            header("Location: ../submit_task.php?id=$task_id&error=Invalid file type");
            exit;
        }
    }
    
    // Insert submission into database
    $sql = "INSERT INTO task_submissions (task_id, user_id, submission_text, submission_file) 
            VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$task_id, $user_id, $submission_text, $file_name]);
    
    // Update task status to "in_progress" if it was "pending"
    $sql = "UPDATE tasks SET status = 'in_progress' WHERE id = ? AND status = 'pending'";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$task_id]);
    
    header("Location: ../tasks.php?success=Task submitted successfully");
    exit;
} else {
    header("Location: ../tasks.php");
    exit;
}