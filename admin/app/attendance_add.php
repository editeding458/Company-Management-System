<?php
session_start();
if (isset($_SESSION['role']) && $_SESSION['role'] == "admin") {
    // Use absolute path for DB connection
    $dbPath = dirname(__DIR__) . '/DB_connection.php';
    if (file_exists($dbPath)) {
        include $dbPath;
    } else {
        header("Location: ../add_attendance.php?error=Database configuration error");
        exit;
    }
    
    // Check if database connection was established
    if (!isset($conn)) {
        header("Location: ../add_attendance.php?error=Could not connect to database");
        exit;
    }
    
    // Validate required fields
    if (empty($_POST['user_id']) || empty($_POST['date']) || empty($_POST['status'])) {
        header("Location: ../add_attendance.php?error=All required fields must be filled");
        exit;
    }
    
    // Sanitize inputs
    $user_id = filter_var($_POST['user_id'], FILTER_SANITIZE_NUMBER_INT);
    $date = filter_var($_POST['date'], FILTER_SANITIZE_STRING);
    $status = filter_var($_POST['status'], FILTER_SANITIZE_STRING);
    $check_in = isset($_POST['check_in']) ? filter_var($_POST['check_in'], FILTER_SANITIZE_STRING) : null;
    $check_out = isset($_POST['check_out']) ? filter_var($_POST['check_out'], FILTER_SANITIZE_STRING) : null;
    $notes = isset($_POST['notes']) ? filter_var($_POST['notes'], FILTER_SANITIZE_STRING) : null;
    
    try {
        $sql = "INSERT INTO attendance (user_id, date, status, check_in, check_out, notes) 
                VALUES (:user_id, :date, :status, :check_in, :check_out, :notes)";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->bindParam(':date', $date);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':check_in', $check_in);
        $stmt->bindParam(':check_out', $check_out);
        $stmt->bindParam(':notes', $notes);
        $stmt->execute();
        
        header("Location: ../attendance.php?success=Attendance record added successfully");
        exit;
    } catch(PDOException $e) {
        error_log("Attendance add error: " . $e->getMessage());
        header("Location: ../add_attendance.php?error=Error adding attendance record");
        exit;
    }
} else {
    header("Location: ../../admin_login.php");
    exit;
}
?>