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
    <title>Dashboard</title>
  <link rel="stylesheet" href="../css/font-awesome.min.css">

    <link rel="stylesheet" href="main/style.css">
</head>
<body>
    <input type="checkbox" id="checkbox">
    <?php include "inc/header.php" ?>
    <div class="body">
        <?php include "inc/nav.php"?>
        <section class="section-1">
            <h1 class="title">Employee Dashboard</h1>
            
            <?php
            // Get task statistics for the current user
            $user_id = $_SESSION['id'];
            
            // Count all tasks
            $sql = "SELECT COUNT(*) as total FROM tasks WHERE assigned_to = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$user_id]);
            $total_tasks = $stmt->fetch()['total'];
            
            // Count pending tasks
            $sql = "SELECT COUNT(*) as count FROM tasks WHERE assigned_to = ? AND status = 'pending'";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$user_id]);
            $pending_tasks = $stmt->fetch()['count'];
            
            // Count in-progress tasks
            $sql = "SELECT COUNT(*) as count FROM tasks WHERE assigned_to = ? AND status = 'in_progress'";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$user_id]);
            $in_progress_tasks = $stmt->fetch()['count'];
            
            // Count completed tasks
            $sql = "SELECT COUNT(*) as count FROM tasks WHERE assigned_to = ? AND status = 'completed'";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$user_id]);
            $completed_tasks = $stmt->fetch()['count'];
            ?>
            
            <div class="task-stats-container">
                <div class="task-stat-card">
                    <div class="stat-icon">
                        <i class="fa fa-tasks"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Total Tasks</h3>
                        <span class="stat-number"><?php echo $total_tasks; ?></span>
                    </div>
                </div>
                
                <div class="task-stat-card pending">
                    <div class="stat-icon">
                        <i class="fa fa-clock-o"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Pending</h3>
                        <span class="stat-number"><?php echo $pending_tasks; ?></span>
                    </div>
                </div>
                
                <div class="task-stat-card in-progress">
                    <div class="stat-icon">
                        <i class="fa fa-spinner"></i>
                    </div>
                    <div class="stat-info">
                        <h3>In Progress</h3>
                        <span class="stat-number"><?php echo $in_progress_tasks; ?></span>
                    </div>
                </div>
                
                <div class="task-stat-card completed">
                    <div class="stat-icon">
                        <i class="fa fa-check-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Completed</h3>
                        <span class="stat-number"><?php echo $completed_tasks; ?></span>
                    </div>
                </div>
            </div>
            
         </div>
        </section>
    </div>

    <script src="js/index.js"></script>
</body>
</html>
<?php } else { 
    $em = "First login";
    header("Location: employee_login.php?error=$em");
    exit();
} ?>