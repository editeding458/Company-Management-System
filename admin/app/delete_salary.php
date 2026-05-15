<?php
session_start();
if (isset($_SESSION['role']) && $_SESSION['role'] == "admin") {
    include "../DB_connection.php";
    
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        
        try {
            // Begin transaction
            $conn->beginTransaction();
            
            // First get the salary record for history
            $sql = "SELECT * FROM salaries WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$id]);
            $salary = $stmt->fetch();
            
            if (!$salary) {
                header("Location: ../salary.php?error=Salary record not found");
                exit;
            }
            
            // Log the change in history before deleting
            $changed_by = $_SESSION['id'];
            $changes = json_encode([
                'basic_salary' => $salary['basic_salary'],
                'allowances' => $salary['allowances'],
                'deductions' => $salary['deductions'],
                'bonus' => $salary['bonus'],
                'tax' => $salary['tax'],
                'payment_date' => $salary['payment_date'],
                'status' => $salary['status']
            ]);
            
            $sql = "INSERT INTO salary_history (salary_id, changed_by, change_type, changes) 
                    VALUES (:salary_id, :changed_by, 'deleted', :changes)";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':salary_id', $id, PDO::PARAM_INT);
            $stmt->bindParam(':changed_by', $changed_by, PDO::PARAM_INT);
            $stmt->bindParam(':changes', $changes);
            $stmt->execute();
            
            // Now delete the salary record
            $sql = "DELETE FROM salaries WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$id]);
            
            // Commit transaction
            $conn->commit();
            
            header("Location: ../salary.php?success=Salary record deleted successfully");
            exit;
        } catch(PDOException $e) {
            // Rollback transaction on error
            $conn->rollBack();
            error_log("Salary delete error: " . $e->getMessage());
            header("Location: ../salary.php?error=Error deleting salary record");
            exit;
        }
    } else {
        header("Location: ../salary.php");
        exit;
    }
} else {
    header("Location: ../admin_login.php");
    exit;
}
?>