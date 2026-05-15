<?php
session_start();
if (isset($_SESSION['role']) && $_SESSION['role'] == "admin") {
    include "../DB_connection.php";
    
    // Validate required fields
    if (empty($_POST['user_id']) || empty($_POST['basic_salary']) || empty($_POST['payment_date'])) {
        header("Location: ../add_salary.php?error=All required fields must be filled");
        exit;
    }
    
    // Sanitize inputs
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
        
        // Insert salary record
        $sql = "INSERT INTO salaries (user_id, basic_salary, allowances, deductions, bonus, tax, 
                                      payment_date, payment_method, status, notes) 
                VALUES (:user_id, :basic_salary, :allowances, :deductions, :bonus, :tax, 
                        :payment_date, :payment_method, :status, :notes)";
        $stmt = $conn->prepare($sql);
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
        
        // Get the inserted salary ID
        $salary_id = $conn->lastInsertId();
        
        // Log the change in history
        $change_by = $_SESSION['id'];
        $sql = "INSERT INTO salary_history (salary_id, changed_by, change_type, changes) 
                VALUES (:salary_id, :changed_by, 'created', :changes)";
        $stmt = $conn->prepare($sql);
        $changes = json_encode([
            'basic_salary' => $basic_salary,
            'allowances' => $allowances,
            'deductions' => $deductions,
            'bonus' => $bonus,
            'tax' => $tax,
            'payment_date' => $payment_date,
            'status' => $status
        ]);
        $stmt->bindParam(':salary_id', $salary_id, PDO::PARAM_INT);
        $stmt->bindParam(':changed_by', $change_by, PDO::PARAM_INT);
        $stmt->bindParam(':changes', $changes);
        $stmt->execute();
        
        // Commit transaction
        $conn->commit();
        
        header("Location: ../salary.php?success=Salary record added successfully");
        exit;
    } catch(PDOException $e) {
        // Rollback transaction on error
        $conn->rollBack();
        error_log("Salary add error: " . $e->getMessage());
        header("Location: ../add_salary.php?error=Error adding salary record");
        exit;
    }
} else {
    header("Location: ../admin_login.php");
    exit;
}
?>