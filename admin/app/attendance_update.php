<?php
session_start();
if (isset($_SESSION['role']) && $_SESSION['role'] == "admin") {
    // Use absolute path for DB connection
    $dbPath = dirname(__DIR__) . '/DB_connection.php';
    if (file_exists($dbPath)) {
        include $dbPath;
    } else {
        header("Location: ../edit_attendance.php?error=Database configuration error");
        exit;
    }
    
    // Check if database connection was established
    if (!isset($conn)) {
        header("Location: ../edit_attendance.php?error=Could not connect to database");
        exit;
    }
    
    // Validate required fields and ID
    if (empty($_POST['id']) || empty($_POST['user_id']) || empty($_POST['date']) || empty($_POST['status'])) {
        header("Location: ../edit_attendance.php?id=".$_POST['id']."&error=All required fields must be filled");
        exit;
    }
    
    // Sanitize inputs
    $id = filter_var($_POST['id'], FILTER_SANITIZE_NUMBER_INT);
    $user_id = filter_var($_POST['user_id'], FILTER_SANITIZE_NUMBER_INT);
    $date = filter_var($_POST['date'], FILTER_SANITIZE_STRING);
    $status = filter_var($_POST['status'], FILTER_SANITIZE_STRING);
    $check_in = isset($_POST['check_in']) ? filter_var($_POST['check_in'], FILTER_SANITIZE_STRING) : null;
    $check_out = isset($_POST['check_out']) ? filter_var($_POST['check_out'], FILTER_SANITIZE_STRING) : null;
    $notes = isset($_POST['notes']) ? filter_var($_POST['notes'], FILTER_SANITIZE_STRING) : null;
    
    try {
        // First verify the record exists
        $sql_check = "SELECT id FROM attendance WHERE id = ?";
        $stmt_check = $conn->prepare($sql_check);
        $stmt_check->execute([$id]);
        
        if ($stmt_check->rowCount() == 0) {
            header("Location: ../attendance.php?error=Attendance record not found");
            exit;
        }
        
        // Update the record
        $sql = "UPDATE attendance 
                SET user_id = :user_id, 
                    date = :date, 
                    status = :status, 
                    check_in = :check_in, 
                    check_out = :check_out, 
                    notes = :notes 
                WHERE id = :id";
        
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->bindParam(':date', $date);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':check_in', $check_in);
        $stmt->bindParam(':check_out', $check_out);
        $stmt->bindParam(':notes', $notes);
        $stmt->execute();
        
        header("Location: ../attendance.php?success=Attendance record updated successfully");
        exit;
    } catch(PDOException $e) {
        error_log("Attendance update error: " . $e->getMessage());
        header("Location: ../edit_attendance.php?id=".$id."&error=Error updating attendance record");
        exit;
    }
} else {
    header("Location: ../../admin_login.php");
    exit;
}
?>