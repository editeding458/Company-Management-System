<?php
session_start();
if (isset($_SESSION['role']) && $_SESSION['role'] == "admin") {
    include "../DB_connection.php";
    
    // Validate required fields
    if (empty($_POST['title']) || empty($_POST['description']) || empty($_POST['assigned_to']) || empty($_POST['due_date'])) {
        header("Location: ../add_task.php?error=All required fields must be filled");
        exit;
    }
    
    // Sanitize inputs
    $title = filter_var($_POST['title'], FILTER_SANITIZE_STRING);
    $description = filter_var($_POST['description'], FILTER_SANITIZE_STRING);
    $assigned_to = filter_var($_POST['assigned_to'], FILTER_SANITIZE_NUMBER_INT);
    $assigned_by = $_SESSION['id'];
    $due_date = filter_var($_POST['due_date'], FILTER_SANITIZE_STRING);
    $priority = filter_var($_POST['priority'], FILTER_SANITIZE_STRING);
    
    try {
        $sql = "INSERT INTO tasks (title, description, assigned_to, assigned_by, due_date, priority) 
                VALUES (:title, :description, :assigned_to, :assigned_by, :due_date, :priority)";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':assigned_to', $assigned_to, PDO::PARAM_INT);
        $stmt->bindParam(':assigned_by', $assigned_by, PDO::PARAM_INT);
        $stmt->bindParam(':due_date', $due_date);
        $stmt->bindParam(':priority', $priority);
        $stmt->execute();
        
        header("Location: ../tasks.php?success=Task created successfully");
        exit;
    } catch(PDOException $e) {
        error_log("Task add error: " . $e->getMessage());
        header("Location: ../add_task.php?error=Error creating task");
        exit;
    }
} else {
    header("Location: ../admin_login.php");
    exit;
}
?>