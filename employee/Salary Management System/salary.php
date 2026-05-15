<?php 
session_start();
if (isset($_SESSION['role']) && $_SESSION['role'] == "employee") {
    include "DB_connection.php";
    
    $user_id = $_SESSION['id'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Salary</title>
 <link rel="stylesheet" href="../css/font-awesome.min.css">

    <link rel="stylesheet" href="main/style.css">
</head>
<body>
    <input type="checkbox" id="checkbox">
    <?php include "inc/header.php"; ?>
    <div class="body">
        <?php include "inc/nav.php"; ?>
        <section class="section-1">
            <div class="title">
                <h2>My Salary Records</h2>
            </div>

            <table class="main-table">
                <thead>
                    <tr>
                        <th>Payment Date</th>
                        <th>Basic Salary</th>
                        <th>Allowances</th>
                        <th>Deductions</th>
                        <th>Bonus</th>
                        <th>Tax</th>
                        <th>Net Salary</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $sql = "SELECT * FROM salaries 
                            WHERE user_id = ? 
                            ORDER BY payment_date DESC";
                    $stmt = $conn->prepare($sql);
                    $stmt->execute([$user_id]);
                    
                    if ($stmt->rowCount() > 0) {
                        while ($row = $stmt->fetch()) {
                            $net_salary = $row['basic_salary'] + $row['allowances'] + $row['bonus'] - $row['deductions'] - $row['tax'];
                    ?>
                    <tr>
                        <td><?=$row['payment_date']?></td>
                        <td><?=number_format($row['basic_salary'], 2)?></td>
                        <td><?=number_format($row['allowances'], 2)?></td>
                        <td><?=number_format($row['deductions'], 2)?></td>
                        <td><?=number_format($row['bonus'], 2)?></td>
                        <td><?=number_format($row['tax'], 2)?></td>
                        <td><?=number_format($net_salary, 2)?></td>
                        <td><?=ucfirst($row['status'])?></td>
                        <td>
                            <a href="salary_slip.php?id=<?=$row['id']?>" target="_blank" class="view-btn">View Payslip</a>
                        </td>
                    </tr>
                    <?php }
                    } else { ?>
                    <tr>
                        <td colspan="9" style="text-align: center;">No salary records found</td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </section>
    </div>
</body>
</html>
<?php } else {
    header("Location: employee_login.php");
    exit;
} ?>