<?php 
session_start();
// Prevent caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if (isset($_SESSION['role']) && isset($_SESSION['id'])) {
    include "DB_connection.php";
    
    // Get salary statistics
    $sql = "SELECT 
                COUNT(*) as total_salaries,
                SUM(CASE WHEN status = 'paid' THEN 1 ELSE 0 END) as paid_salaries,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_salaries,
                SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled_salaries,
                SUM(basic_salary + allowances + bonus - deductions - tax) as total_amount
            FROM salaries 
            WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$_SESSION['id']]);
    $salary_stats = $stmt->fetch();
   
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
            
            <div class="salary-summary">
                <div class="salary-summary-item">
                    <h3>Total Salaries</h3>
                    <div class="amount"><?=$salary_stats['total_salaries']?></div>
                    <div class="label"><b>All Time</b></div>
                </div>
                
                <div class="salary-summary-item">
                    <h3>Paid Salaries</h3>
                    <div class="amount"><?=$salary_stats['paid_salaries']?></div>
                    <div class="label"><b>Completed Payments</b></div>
                </div>
                
                <div class="salary-summary-item">
                    <h3>Pending Salaries</h3>
                    <div class="amount"><?=$salary_stats['pending_salaries']?></div>
                    <div class="label"><b>Awaiting Processing</b></div>
                </div>
                
                <div class="salary-summary-item">
                    <h3>Cancelled Salaries</h3>
                    <div class="amount"><?=$salary_stats['cancelled_salaries']?></div>
                    <div class="label"><b>Rejected Payments</b></div>
                </div>
                
                <div class="salary-summary-item">
                    <h3>Total Amount</h3>
                    <div class="amount"><?=number_format($salary_stats['total_amount'], 2)?></div>
                    <div class="label"><b>All Time Earnings</b></div>
                </div>
            </div>
            
            <div class="salary-chart-container">
                <h3>Salary Status Distribution</h3>
                <div class="chart-legend">
                    <div class="legend-item paid">Paid</div>
                    <div class="legend-item pending">Pending</div>
                    <div class="legend-item cancelled">Cancelled</div>
                </div>
                <div class="chart-container">
                    <canvas id="salaryChart" 
                            data-paid="<?=$salary_stats['paid_salaries']?>" 
                            data-pending="<?=$salary_stats['pending_salaries']?>" 
                            data-cancelled="<?=$salary_stats['cancelled_salaries']?>">
                    </canvas>
                </div>
            </div>
        </section>
    </div>
    <script src="js/chart.umd.min.js"></script>
    <script src="js/dashboard.js"></script>
</body>
</html>
<?php } else { 
    $em = "First login";
    header("Location: employee_login.php?error=$em");
    exit();
} ?>