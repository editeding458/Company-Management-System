<?php 
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'employee') {
    header("Location: employee_login.php");
    exit();
}

include "DB_connection.php";

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $leave_type = $_POST['leave_type'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $reason = $_POST['reason'];
    $employee_id = $_SESSION['id'];

    // Validate inputs
    if (empty($leave_type) || empty($start_date) || empty($end_date) || empty($reason)) {
        $error = "All fields are required";
    } else if (strtotime($start_date) > strtotime($end_date)) {
        $error = "End date must be after start date";
    } else {
        try {
            $sql = "INSERT INTO leave_applications (employee_id, leave_type_id, start_date, end_date, reason) 
                    VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$employee_id, $leave_type, $start_date, $end_date, $reason]);
            
            $success = "Leave application submitted successfully!";
        } catch (PDOException $e) {
            $error = "Error submitting leave application: " . $e->getMessage();
        }
    }
}

// Get leave types
$leave_types = [];
try {
    $stmt = $conn->query("SELECT * FROM leave_types");
    $leave_types = $stmt->fetchAll();
} catch (PDOException $e) {
    $error = "Error fetching leave types: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Apply for Leave</title>
    <link rel="stylesheet" href="../css/font-awesome.min.css">
    <link rel="stylesheet" href="main/style.css">
</head>
<body>
    <input type="checkbox" id="checkbox">
    <?php include "inc/header.php" ?>
    <div class="body">
        <?php include "inc/nav.php" ?>
        <section class="section-1">
            <h1 class="title">Apply for Leave</h1>
            
            <?php if ($error): ?>
                <div class="danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <div class="form-1">
                <form method="POST" action="apply_leave.php">
                    <div class="input-holder">
                        <label>Leave Type</label>
                        <select class="input-1" name="leave_type" required>
                            <option value="">Select Leave Type</option>
                            <?php foreach ($leave_types as $type): ?>
                                <option value="<?php echo $type['id']; ?>">
                                    <?php echo htmlspecialchars($type['name']); ?> 
                                    (Max <?php echo $type['max_days']; ?> days)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="input-holder">
                        <label>Start Date</label>
                        <input type="date" class="input-1" name="start_date" required>
                    </div>
                    
                    <div class="input-holder">
                        <label>End Date</label>
                        <input type="date" class="input-1" name="end_date" required>
                    </div>
                    
                    <div class="input-holder">
                        <label>Reason</label>
                        <textarea class="input-1" name="reason" rows="4" required></textarea>
                    </div>
                    
                    <button type="submit" class="edit-btn">Submit Application</button>
                </form>
            </div>
        </section>
    </div>
</body>
</html>