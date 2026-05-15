<?php 
session_start();
// Prevent caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    include "DB_connection.php";
    
    // Get user statistics
    $sql_users = "SELECT COUNT(*) as total_users,
                 SUM(CASE WHEN role = 'admin' THEN 1 ELSE 0 END) as admins,
                 SUM(CASE WHEN role = 'employee' THEN 1 ELSE 0 END) as employees
                 FROM users";
    $stmt_users = $conn->prepare($sql_users);
    $stmt_users->execute();
    $user_stats = $stmt_users->fetch();
    
    // Get task statistics
    $sql_tasks = "SELECT COUNT(*) as total_tasks,
                 SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_tasks,
                 SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) as in_progress_tasks,
                 SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_tasks
                 FROM tasks";
    $stmt_tasks = $conn->prepare($sql_tasks);
    $stmt_tasks->execute();
    $task_stats = $stmt_tasks->fetch();
    
    // Get attendance statistics
    $today = date('Y-m-d');
    $sql_attendance = "SELECT COUNT(*) as total_attendance,
                      SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present_today,
                      SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as absent_today,
                      SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as late_today
                      FROM attendance WHERE date = ?";
    $stmt_attendance = $conn->prepare($sql_attendance);
    $stmt_attendance->execute([$today]);
    $attendance_stats = $stmt_attendance->fetch();
    
    // Get leave statistics
    $sql_leaves = "SELECT COUNT(*) as total_leaves,
                  SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved_leaves,
                  SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_leaves,
                  SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected_leaves
                  FROM leave_applications";
    $stmt_leaves = $conn->prepare($sql_leaves);
    $stmt_leaves->execute();
    $leave_stats = $stmt_leaves->fetch();
    
    // Get salary statistics
    $sql_salary = "SELECT COUNT(*) as total_salaries,
                  SUM(CASE WHEN status = 'paid' THEN 1 ELSE 0 END) as paid_salaries,
                  SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_salaries,
                  SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled_salaries,
                  SUM(basic_salary + allowances + bonus - deductions - tax) as total_amount
                  FROM salaries";
    $stmt_salary = $conn->prepare($sql_salary);
    $stmt_salary->execute();
    $salary_stats = $stmt_salary->fetch();
    
    // Get contact messages
    $sql_messages = "SELECT COUNT(*) as total_messages,
                    SUM(CASE WHEN message = 0 THEN 1 ELSE 0 END) as unread_messages
                    FROM contact_messages";
    $stmt_messages = $conn->prepare($sql_messages);
    $stmt_messages->execute();
    $message_stats = $stmt_messages->fetch();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="main/font-awesome.min.css">

    <link rel="stylesheet" href="main/style.css">
</head>
<body>
     <input type="checkbox" id="sidebar-toggle" hidden>
    <?php include "inc/header.php" ?>
    <div class="body">
         
        <?php include "inc/nav.php" ?>
        <section class="section-1">
            <div class="dashboard-container">
                <div class="dashboard-header">
                    <h1 class="dashboard-title">Admin Dashboard Overview</h1>
                </div>
                
                <div class="stats-grid">
                    <!-- Users Card -->
                    <div class="stat-card">
                        <div class="card-header">
                            <div class="card-icon">
                                <i class="fa fa-users"></i>
                            </div>
                            <h3 class="card-title">Users</h3>
                        </div>
                        <div class="stat-value"><?= $user_stats['total_users'] ?></div>
                        <div class="stat-detail">
                            <div>Admins:</div>
                            <span><?= $user_stats['admins'] ?></span>
                        </div>
                        <div class="stat-detail">
                            <div>Employees:</div>
                            <span><?= $user_stats['employees'] ?></span>
                        </div>
                    </div>
                    
                    <!-- Tasks Card -->
                    <div class="stat-card">
                        <div class="card-header">
                            <div class="card-icon">
                                <i class="fa fa-tasks"></i>
                            </div>
                            <h3 class="card-title">Tasks</h3>
                        </div>
                        <div class="stat-value"><?= $task_stats['total_tasks'] ?></div>
                        <div class="stat-detail">
                            <div>Pending:</div>
                            <span><?= $task_stats['pending_tasks'] ?></span>
                        </div>
                        <div class="stat-detail">
                            <div>In Progress:</div>
                            <span><?= $task_stats['in_progress_tasks'] ?></span>
                        </div>
                        <div class="stat-detail">
                            <div>Completed:</div>
                            <span><?= $task_stats['completed_tasks'] ?></span>
                        </div>
                    </div>
                    
                    <!-- Attendance Card -->
                    <div class="stat-card">
                        <div class="card-header">
                            <div class="card-icon">
                                <i class="fa fa-calendar-check-o"></i>
                            </div>
                            <h3 class="card-title">Today's Attendance</h3>
                        </div>
                        <div class="stat-value"><?= $attendance_stats['total_attendance'] ?></div>
                        <div class="stat-detail">
                            <div>Present:</div>
                            <span><?= $attendance_stats['present_today'] ?></span>
                        </div>
                        <div class="stat-detail">
                            <div>Absent:</div>
                            <span><?= $attendance_stats['absent_today'] ?></span>
                        </div>
                        <div class="stat-detail">
                            <div>Late:</div>
                            <span><?= $attendance_stats['late_today'] ?></span>
                        </div>
                    </div>
                    
                    <!-- Leaves Card -->
                    <div class="stat-card">
                        <div class="card-header">
                            <div class="card-icon">
                                <i class="fa fa-calendar-times-o"></i>
                            </div>
                            <h3 class="card-title">Leave Applications</h3>
                        </div>
                        <div class="stat-value"><?= $leave_stats['total_leaves'] ?></div>
                        <div class="stat-detail">
                            <div>Approved:</div>
                            <span><?= $leave_stats['approved_leaves'] ?></span>
                        </div>
                        <div class="stat-detail">
                            <div>Pending:</div>
                            <span><?= $leave_stats['pending_leaves'] ?></span>
                        </div>
                        <div class="stat-detail">
                            <div>Rejected:</div>
                            <span><?= $leave_stats['rejected_leaves'] ?></span>
                        </div>
                    </div>
                    
                    <!-- Salary Card -->
                    <div class="stat-card">
                        <div class="card-header">
                            <div class="card-icon">
                                <i class="fa fa-money"></i>
                            </div>
                            <h3 class="card-title">Salary Payments</h3>
                        </div>
                        <div class="stat-value"><?= $salary_stats['total_salaries'] ?></div>
                        <div class="stat-detail">
                            <div>Paid:</div>
                            <span><?= $salary_stats['paid_salaries'] ?></span>
                        </div>
                        <div class="stat-detail">
                            <div>Pending:</div>
                            <span><?= $salary_stats['pending_salaries'] ?></span>
                        </div>
                        <div class="stat-detail">
                            <div>Cancelled:</div>
                            <span><?= $salary_stats['cancelled_salaries'] ?></span>
                        </div>
                        <div class="stat-detail">
                            <div>Total Amount:</div>
                            <span>₹<?= number_format($salary_stats['total_amount'], 2) ?></span>
                        </div>
                    </div>
                    
                    <!-- Messages Card -->
                    <div class="stat-card">
                        <div class="card-header">
                            <div class="card-icon">
                                <i class="fa fa-envelope"></i>
                            </div>
                            <h3 class="card-title">Contact Messages</h3>
                        </div>
                        <div class="stat-value"><?= $message_stats['total_messages'] ?></div>
                        <div class="stat-detail">
                            <div>Unread:</div>
                            <span><?= $message_stats['unread_messages'] ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

<script src="mainscript/index.js"></script>
</body>
</html>
<?php } else { 
    $em = "First Login";
    header("Location: admin_login.php?error=$em");
    exit();
} ?>