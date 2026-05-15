<?php
session_start();
if (isset($_SESSION['role']) && $_SESSION['role'] == "admin") {
    include "../DB_connection.php";
    
    // Validate required fields
    if (empty($_POST['id']) || empty($_POST['title']) || empty($_POST['description']) || 
        empty($_POST['assigned_to']) || empty($_POST['due_date'])) {
        header("Location: ../tasks.php?error=All required fields must be filled");
        exit;
    }
    
    // Sanitize inputs
    $id = filter_var($_POST['id'], FILTER_SANITIZE_NUMBER_INT);
    $title = filter_var($_POST['title'], FILTER_SANITIZE_STRING);
    $description = filter_var($_POST['description'], FILTER_SANITIZE_STRING);
    $assigned_to = filter_var($_POST['assigned_to'], FILTER_SANITIZE_NUMBER_INT);
    $due_date = filter_var($_POST['due_date'], FILTER_SANITIZE_STRING);
    $priority = filter_var($_POST['priority'], FILTER_SANITIZE_STRING);
    $status = filter_var($_POST['status'], FILTER_SANITIZE_STRING);
    
    try {
        $sql = "UPDATE tasks 
                SET title = :title,
                    description = :description,
                    assigned_to = :assigned_to,
                    due_date = :due_date,
                    priority = :priority,
                    status = :status
                WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':assigned_to', $assigned_to, PDO::PARAM_INT);
        $stmt->bindParam(':due_date', $due_date);
        $stmt->bindParam(':priority', $priority);
        $stmt->bindParam(':status', $status);
        $stmt->execute();
        
        header("Location: ../tasks.php?success=Task updated successfully");
        exit;
    } catch(PDOException $e) {
        error_log("Task update error: " . $e->getMessage());
        header("Location: ../edit_task.php?id=$id&error=Error updating task");
        exit;
    }
} else {
    header("Location: ../admin_login.php");
    exit;
}
?>