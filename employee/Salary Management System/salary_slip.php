<?php 
session_start();
if (isset($_SESSION['role']) && ($_SESSION['role'] == "admin" || $_SESSION['role'] == "employee")) {
    include "DB_connection.php";
    
    if (isset($_GET['id'])) {
        $salary_id = $_GET['id'];
        
        // Get salary details - updated column names
        $sql = "SELECT s.*, u.username, u.full_name
                FROM salaries s
                JOIN users u ON s.user_id = u.id
                WHERE s.id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$salary_id]);
        $salary = $stmt->fetch();
        
        if (!$salary) {
            header("Location: salary.php?error=Salary record not found");
            exit;
        }
        
        // Verify employee can only access their own records
        if ($_SESSION['role'] == "employee" && $salary['user_id'] != $_SESSION['id']) {
            header("Location: salary.php?error=Unauthorized access");
            exit;
        }
        
        $net_salary = $salary['basic_salary'] + $salary['allowances'] + $salary['bonus'] - $salary['deductions'] - $salary['tax'];
    } else {
        header("Location: salary.php");
        exit;
    }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Salary Slip</title>
  <link rel="stylesheet" href="../css/font-awesome.min.css">

    <link rel="stylesheet" href="main/style.css">
</head>
<body>
    <div class="payslip-container">
        <div class="payslip-header">
            <h1>Salary Slip</h1>
            <p>Payment Date: <?=date('F Y', strtotime($salary['payment_date']))?></p>
        </div>
        
        <div class="company-info">
            <h3>Company Management System</h3>
            <p>123 Gujrat, Junagadh, Keshod, PVM College</p>
        </div>
        
        <div class="employee-info">
            <div class="info-block">
                <h3>Employee Information</h3>
                <p><strong>Name:</strong> <?=$salary['full_name']?></p>
                <p><strong>Username:</strong> <?=$salary['username']?></p>
            </div>
            
            <div class="info-block">
                <h3>Payment Information</h3>
                <p><strong>Payment Date:</strong> <?=$salary['payment_date']?></p>
                <p><strong>Payment Method:</strong> <?=ucfirst(str_replace('_', ' ', $salary['payment_method']))?></p>
                <p><strong>Status:</strong> <?=ucfirst($salary['status'])?></p>
            </div>
        </div>
        
        <table class="salary-details">
            <thead>
                <tr>
                    <th>Description</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Basic Salary</td>
                    <td><?=number_format($salary['basic_salary'], 2)?></td>
                </tr>
                <tr>
                    <td>Allowances</td>
                    <td><?=number_format($salary['allowances'], 2)?></td>
                </tr>
                <tr>
                    <td>Bonus</td>
                    <td><?=number_format($salary['bonus'], 2)?></td>
                </tr>
                <tr>
                    <td>Deductions</td>
                    <td>-<?=number_format($salary['deductions'], 2)?></td>
                </tr>
                <tr>
                    <td>Tax</td>
                    <td>-<?=number_format($salary['tax'], 2)?></td>
                </tr>
                <tr class="total-row">
                    <td>Net Salary</td>
                    <td><?=number_format($net_salary, 2)?></td>
                </tr>
            </tbody>
        </table>
        
        <?php if (!empty($salary['notes'])) { ?>
        <div class="notes">
            <h3>Notes</h3>
            <p><?=$salary['notes']?></p>
        </div>
        <?php } ?>
        
        <div class="footer">
            <p>This is computer generated payslip and does not require signature.</p>
            <p>For any queries, please contact HR department.</p>
        </div>
        
        <a href="#" class="print-btn" onclick="window.print()">Print Payslip</a>
    </div>
</body>
</html>
<?php } else { 
    $em = "First login";
    header("Location: employee_login.php?error=$em");
    exit();
} ?>

