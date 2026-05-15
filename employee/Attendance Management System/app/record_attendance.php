<?php
session_start();
header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['id']) || !isset($_SESSION['role'])) {
    echo json_encode(['success' => false, 'error' => 'Unauthorized access. Please login.']);
    exit;
}

// Include database connection
require_once '../DB_connection.php';

// Validate action
if (!isset($_POST['action']) || !in_array($_POST['action'], ['check_in', 'check_out'])) {
    echo json_encode(['success' => false, 'error' => 'Invalid action requested.']);
    exit;
}

$user_id = $_SESSION['id'];
$action = $_POST['action'];
$current_datetime = new DateTime('now', new DateTimeZone('Asia/Kolkata'));
$today = $current_datetime->format('Y-m-d');
$current_time = $current_datetime->format('H:i:s');
$response = [];

// Define time thresholds
$late_threshold_time = '09:00:00'; // After this time is late
$absent_threshold_time = '17:00:00'; // No check-in by this time = absent (5:00 PM)

try {
    // Check if today's record exists
    $sql = "SELECT * FROM attendance WHERE user_id = ? AND date = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$user_id, $today]);
    $record = $stmt->fetch(PDO::FETCH_ASSOC);

    // Check if it's past the absent threshold time (5:00 PM)
    if ($current_time > $absent_threshold_time && !$record) {
        // Create absent record if doesn't exist
        $sql = "INSERT INTO attendance (user_id, date, status) VALUES (?, ?, 'absent')";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$user_id, $today]);
        
        // Update the record variable
        $stmt->execute([$user_id, $today]);
        $record = $stmt->fetch(PDO::FETCH_ASSOC);
    }

    if ($action === 'check_in') {
        // Check if it's past the absent threshold time (5:00 PM)
        if ($current_time > $absent_threshold_time) {
            $response = ['success' => false, 'error' => 'Cannot check in after 5:00 PM. You are marked absent for today.'];
            echo json_encode($response);
            exit;
        }

        // Check-in logic
        if ($record) {
            if ($record['check_in']) {
                $response = ['success' => false, 'error' => 'You have already checked in today at ' . $record['check_in']];
            } else if ($record['status'] === 'absent') {
                // Update absent record to present/late with check-in time
                $status = ($current_time > $late_threshold_time) ? 'late' : 'present';
                $sql = "UPDATE attendance SET check_in = ?, status = ? WHERE id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->execute([$current_time, $status, $record['id']]);
                $response = ['success' => true, 'message' => 'Checked in successfully at ' . $current_time, 'status' => $status];
            } else {
                $response = ['success' => false, 'error' => 'Invalid attendance record state'];
            }
        } else {
            // Create new record with check-in time
            $status = ($current_time > $late_threshold_time) ? 'late' : 'present';
            $sql = "INSERT INTO attendance (user_id, date, status, check_in) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$user_id, $today, $status, $current_time]);
            $response = ['success' => true, 'message' => 'Checked in successfully at ' . $current_time, 'status' => $status];
        }
    } elseif ($action === 'check_out') {
        // Check-out logic
        if (!$record) {
            // If no record exists by check-out time, mark as absent
            $sql = "INSERT INTO attendance (user_id, date, status) VALUES (?, ?, 'absent')";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$user_id, $today]);
            $response = ['success' => false, 'error' => 'You were marked absent for today (no check-in)'];
        } elseif ($record['status'] === 'absent') {
            $response = ['success' => false, 'error' => 'You were marked absent for today (no check-in before 5:00 PM)'];
        } elseif ($record['check_out']) {
            $response = ['success' => false, 'error' => 'You have already checked out today at ' . $record['check_out']];
        } else {
            // Update record with check-out time
            $sql = "UPDATE attendance SET check_out = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$current_time, $record['id']]);
            
            // Calculate working hours
            $working_hours = calculateWorkingHours($record['check_in'], $current_time);
            $response = [
                'success' => true, 
                'message' => 'Checked out successfully at ' . $current_time,
                'working_hours' => $working_hours
            ];
        }
    }
} catch(PDOException $e) {
    error_log("Attendance Error: " . $e->getMessage());
    $response = ['success' => false, 'error' => 'Database error occurred. Please try again.'];
}

echo json_encode($response);

// Helper function to calculate working hours
function calculateWorkingHours($check_in, $check_out) {
    try {
        $check_in_time = new DateTime($check_in);
        $check_out_time = new DateTime($check_out);
        
        if ($check_out_time < $check_in_time) {
            return '00:00:00';
        }
        
        $interval = $check_in_time->diff($check_out_time);
        return $interval->format('%H:%I:%S');
    } catch (Exception $e) {
        error_log("Time calculation error: " . $e->getMessage());
        return '00:00:00';
    }
}
?>