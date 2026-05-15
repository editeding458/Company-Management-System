<?php 
session_start();
// Prevent caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if (isset($_SESSION['role']) && isset($_SESSION['id'])) {
    include "DB_connection.php";

?>
<!DOCTYPE html>
<html>
<head>
    <title>Employee Dashboard</title>
    <link rel="stylesheet" href="../css/font-awesome.min.css">
    <link rel="stylesheet" href="main/style.css">
</head>
<body>
    <input type="checkbox" id="checkbox">
    <?php include "inc/header.php" ?>
    <div class="body">
        <?php include "inc/nav.php" ?>
        <section class="section-1">
            <h1 class="title">Employee Dashboard</h1>
            <?php
// Get leave data for the employee
if (isset($_SESSION['id'])) {
    $employee_id = $_SESSION['id'];
    $leave_query = "SELECT COUNT(*) as total_leaves, 
                    SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved_leaves,
                    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_leaves,
                    SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected_leaves
                    FROM leave_applications WHERE employee_id = ?";
    $stmt = $conn->prepare($leave_query);
    $stmt->execute([$employee_id]);
    $leave_stats = $stmt->fetch();
    
    // Get upcoming leave if any
    $upcoming_query = "SELECT * FROM leave_applications 
                      WHERE employee_id = ? AND status = 'approved' AND start_date >= CURDATE()
                      ORDER BY start_date ASC LIMIT 1";
    $stmt = $conn->prepare($upcoming_query);
    $stmt->execute([$employee_id]);
    $upcoming_leave = $stmt->fetch();
}
?>

<div class="dashboard">
    <div class="dashboard-item">
        <i class="fa fa-calendar"></i>
        <span><?php echo $leave_stats['total_leaves'] ?? 0; ?></span>
        <span>Total Leaves</span>
    </div>
    <div class="dashboard-item">
        <i class="fa fa-check-circle"></i>
        <span><?php echo $leave_stats['approved_leaves'] ?? 0; ?></span>
        <span>Approved</span>
    </div>
    <div class="dashboard-item">
        <i class="fa fa-hourglass-half"></i>
        <span><?php echo $leave_stats['pending_leaves'] ?? 0; ?></span>
        <span>Pending</span>
    </div>
    <div class="dashboard-item">
        <i class="fa fa-times-circle"></i>
        <span><?php echo $leave_stats['rejected_leaves'] ?? 0; ?></span>
        <span>Rejected</span>
    </div>
</div>


          
        </section>
    </div>

        <script src="leave script/index script.js" type="text/javascript"></script>

</body>
</html>


<?php } else { 
    $em = "First login";
    header("Location: employee_login.php?error=$em");
    exit();
} ?>

