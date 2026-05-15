<?php 
session_start();
// Prevent caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if (isset($_SESSION['role']) && isset($_SESSION['id'])) {
    include "DB_connection.php";
    
    $user_id = $_SESSION['id'];
    // Get today's date
    $today = date('Y-m-d');
    
    // Check current time
    $current_time = date('H:i:s');
    $absent_threshold_time = '17:00:00';
    
    // Get today's attendance data
    $sql_today = "SELECT * FROM attendance WHERE user_id = ? AND date = ?";
    $stmt_today = $conn->prepare($sql_today);
    $stmt_today->execute([$user_id, $today]);
    $today_data = $stmt_today->fetch();
    
    // If it's past 5:00 PM and no record exists, create an absent record
    // This handles the case when employee logs in after 5:00 PM
    if ($current_time > $absent_threshold_time && !$today_data) {
        $sql_insert = "INSERT INTO attendance (user_id, date, status) VALUES (?, ?, 'absent')";
        $stmt_insert = $conn->prepare($sql_insert);
        $stmt_insert->execute([$user_id, $today]);
        
        // Refresh today's data
        $stmt_today->execute([$user_id, $today]);
        $today_data = $stmt_today->fetch();
    }
    
    // If record exists but status is not absent and it's past 5:00 PM without check-in
    if ($today_data && $today_data['status'] != 'absent' && 
        $current_time > $absent_threshold_time && empty($today_data['check_in'])) {
        // Update to absent status
        $sql_update = "UPDATE attendance SET status = 'absent' WHERE user_id = ? AND date = ?";
        $stmt_update = $conn->prepare($sql_update);
        $stmt_update->execute([$user_id, $today]);
        
        // Refresh today's data
        $stmt_today->execute([$user_id, $today]);
        $today_data = $stmt_today->fetch();
    }
    
    // Get attendance summary
    $sql_summary = "SELECT 
                COUNT(*) as total_days,
                SUM(CASE WHEN status = 'present' OR status = 'late' THEN 1 ELSE 0 END) as present_days,
                SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as late_days,
                SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as absent_days
                FROM attendance WHERE user_id = ?";
    $stmt_summary = $conn->prepare($sql_summary);
    $stmt_summary->execute([$user_id]);
    $summary = $stmt_summary->fetch();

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
            <div class="title">
                <h2>Employee Dashboard</h2>
                <div class="time-info">
                    <i class="fa fa-info-circle"></i> Check-in deadline: 5:00 PM. Employees not checked in by this time will be marked as absent.
                </div>
            </div>

           <div class="dashboard-overview">
                <!-- Today's Status Card -->
                <div class="overview-card today-status <?= strtolower($today_data['status'] ?? 'none') ?>">
                    <div class="card-icon">
                        <i class="fa fa-calendar-check-o"></i>
                    </div>
                    <div class="card-content">
                        <h3>Today's Status</h3>
                        <div class="status-value <?= strtolower($today_data['status'] ?? 'none') ?>">
                            <?= ucfirst($today_data['status'] ?? 'Not Recorded') ?>
                        </div>
                        <div class="time-details">
                            <div>Check In: <?= $today_data['check_in'] ?? '--:--' ?></div>
                            <div>Check Out: <?= $today_data['check_out'] ?? '--:--' ?></div>
                        </div>
                    </div>
                </div>

                <!-- Attendance Summary Card -->
                <div class="overview-card attendance-summary">
                    <div class="card-icon">
                        <i class="fa fa-bar-chart"></i>
                    </div>
                    <div class="card-content">
                        <h3>Attendance Summary</h3>
                        <div class="summary-stats">
                            <div class="stat-item">
                                <span class="stat-value"><?= $summary['present_days'] ?? 0 ?></span>
                                <span class="stat-label">Present</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-value"><?= $summary['late_days'] ?? 0 ?></span>
                                <span class="stat-label">Late</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-value"><?= $summary['absent_days'] ?? 0 ?></span>
                                <span class="stat-label">Absent</span>
                            </div>
                        </div>
                    </div>
                </div>

                  <!-- Quick Actions Card -->
                <div class="overview-card quick-actions">
                    <div class="card-icon">
                        <i class="fa fa-bolt"></i>
                    </div>
                    <div class="card-content">
                        <h3>Quick Actions</h3>
                        <div class="action-buttons">
                            <?php 
                            // Show Check In button only if:
                            // 1. It's before 5:00 PM AND
                            // 2. No attendance record exists OR record exists but status is not absent AND
                            // 3. User hasn't checked in yet OR has already checked out (for next day)
                            $show_check_in = ($current_time <= $absent_threshold_time) && 
                                           ((!$today_data || $today_data['status'] !== 'absent') && 
                                           (empty($today_data['check_in']) || 
                                           (!empty($today_data['check_in']) && !empty($today_data['check_out']))));
                            
                            if ($show_check_in): 
                            ?>
                            <button class="action-btn check-in-btn" id="check-in-btn">
                                <i class="fa fa-sign-in"></i> Check In
                            </button>
                            <?php endif; ?>
                            
                            <?php 
                            // Show Check Out button only if:
                            // 1. User has checked in AND
                            // 2. User hasn't checked out yet
                            if (!empty($today_data['check_in']) && empty($today_data['check_out'])): 
                            ?>
                            <button class="action-btn check-out-btn" id="check-out-btn">
                                <i class="fa fa-sign-out"></i> Check Out
                            </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Attendance -->
            <div class="recent-attendance">
                <h3><i class="fa fa-history"></i> Recent Attendance</h3>
                <table class="mini-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Check In</th>
                            <th>Check Out</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql_recent = "SELECT * FROM attendance 
                                      WHERE user_id = ? 
                                      ORDER BY date DESC 
                                      LIMIT 5";
                        $stmt_recent = $conn->prepare($sql_recent);
                        $stmt_recent->execute([$user_id]);
                        
                        if ($stmt_recent->rowCount() > 0) {
                            while ($row = $stmt_recent->fetch()) {
                        ?>
                        <tr>
                            <td><?= $row['date'] ?></td>
                            <td class="status-cell <?= strtolower($row['status']) ?>">
                                <?= ucfirst($row['status']) ?>
                            </td>
                            <td><?= $row['check_in'] ?: '--:--' ?></td>
                            <td><?= $row['check_out'] ?: '--:--' ?></td>
                        </tr>
                        <?php
                            }
                        } else {
                        ?>
                        <tr>
                            <td colspan="4">No attendance records found</td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
    <script src="main Script/main.js"></script>
</body>
</html>

<?php } else { 
    $em = "First login";
    header("Location: employee_login.php?error=$em");
    exit();
} ?>