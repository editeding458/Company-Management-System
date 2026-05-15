<?php
session_start();
if (isset($_SESSION['role']) && $_SESSION['role'] == "admin") {
    include "../DB_connection.php";
    
    // Validate required fields
    if (empty($_POST['id']) || empty($_POST['user_id']) || empty($_POST['basic_salary']) || empty($_POST['payment_date'])) {
        header("Location: ../salary.php?error=All required fields must be filled");
        exit;
    }
    
    // Sanitize inputs
    $id = filter_var($_POST['id'], FILTER_SANITIZE_NUMBER_INT);
    $user_id = filter_var($_POST['user_id'], FILTER_SANITIZE_NUMBER_INT);
    $basic_salary = filter_var($_POST['basic_salary'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $allowances = filter_var($_POST['allowances'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $deductions = filter_var($_POST['deductions'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $bonus = filter_var($_POST['bonus'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $tax = filter_var($_POST['tax'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $payment_date = filter_var($_POST['payment_date'], FILTER_SANITIZE_STRING);
    $payment_method = filter_var($_POST['payment_method'], FILTER_SANITIZE_STRING);
    $status = filter_var($_POST['status'], FILTER_SANITIZE_STRING);
    $notes = filter_var($_POST['notes'], FILTER_SANITIZE_STRING);
    
    try {
        // Begin transaction
        $conn->beginTransaction();
        
        // First get the current values for history
        $sql = "SELECT * FROM salaries WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$id]);
        $old_salary = $stmt->fetch();
        
        if (!$old_salary) {
            header("Location: ../salary.php?error=Salary record not found");
            exit;
        }
        
        // Update salary record
        $sql = "UPDATE salaries 
                SET user_id = :user_id, 
                    basic_salary = :basic_salary, 
                    allowances = :allowances, 
                    deductions = :deductions, 
                    bonus = :bonus, 
                    tax = :tax, 
                    payment_date = :payment_date, 
                    payment_method = :payment_method, 
                    status = :status, 
                    notes = :notes 
                WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->bindParam(':basic_salary', $basic_salary);
        $stmt->bindParam(':allowances', $allowances);
        $stmt->bindParam(':deductions', $deductions);
        $stmt->bindParam(':bonus', $bonus);
        $stmt->bindParam(':tax', $tax);
        $stmt->bindParam(':payment_date', $payment_date);
        $stmt->bindParam(':payment_method', $payment_method);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':notes', $notes);
        $stmt->execute();
        
        // Log the change in history
        $changed_by = $_SESSION['id'];
        $changes = [
            'before' => [
                'basic_salary' => $old_salary['basic_salary'],
                'allowances' => $old_salary['allowances'],
                'deductions' => $old_salary['deductions'],
                'bonus' => $old_salary['bonus'],
                'tax' => $old_salary['tax'],
                'payment_date' => $old_salary['payment_date'],
                'status' => $old_salary['status']
            ],
            'after' => [
                'basic_salary' => $basic_salary,
                'allowances' => $allowances,
                'deductions' => $deductions,
                'bonus' => $bonus,
                'tax' => $tax,
                'payment_date' => $payment_date,
                'status' => $status
            ]
        ];
        
        $sql = "INSERT INTO salary_history (salary_id, changed_by, change_type, changes) 
                VALUES (:salary_id, :changed_by, 'updated', :changes)";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':salary_id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':changed_by', $changed_by, PDO::PARAM_INT);
        $stmt->bindParam(':changes', json_encode($changes));
        $stmt->execute();
        
        // Commit transaction
        $conn->commit();
        
        header("Location: ../salary.php?success=Salary record updated successfully");
        exit;
    } catch(PDOException $e) {
        // Rollback transaction on error
        $conn->rollBack();
        error_log("Salary update error: " . $e->getMessage());
        header("Location: ../edit_salary.php?id=$id&error=Error updating salary record");
        exit;
    }
} else {
    header("Location: ../admin_login.php");
    exit;
}
?>