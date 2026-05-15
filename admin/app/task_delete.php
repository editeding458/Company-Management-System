<?php
session_start();
if (isset($_SESSION['role']) && $_SESSION['role'] == "admin") {
    include "../DB_connection.php";
    
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        
        try {
            // Begin transaction
            $conn->beginTransaction();
            
            // First delete submissions
            $sql = "DELETE FROM task_submissions WHERE task_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$id]);
            
            // Then delete the task
            $sql = "DELETE FROM tasks WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$id]);
            
            // Commit transaction
            $conn->commit();
            
            header("Location: ../tasks.php?success=Task deleted successfully");
            exit;
        } catch(PDOException $e) {
            // Rollback transaction on error
            $conn->rollBack();
            error_log("Task delete error: " . $e->getMessage());
            header("Location: ../tasks.php?error=Error deleting task");
            exit;
        }
    } else {
        header("Location: ../tasks.php");
        exit;
    }
} else {
    header("Location: ../admin_login.php");
    exit;
}
?>