<?php 
session_start();
if (isset($_SESSION['role']) && $_SESSION['role'] == "admin") {
    include "DB_connection.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Salary Management</title>
     <link rel="stylesheet" href="main/font-awesome.min.css">

    <link rel="stylesheet" href="main/style.css">
</head>
<body>
    <input type="checkbox" id="checkbox">
    <?php include "inc/header.php" ?>
    <div class="body">
        <?php include "inc/nav.php" ?>
        <section class="section-1">
            <div class="title">
                <h2>Salary Management</h2>
                <a href="add_salary.php" class="edit-btn">Add Salary Record</a>
            </div>

            <?php if (isset($_GET['success'])) { ?>
                <div class="success"><?=$_GET['success']?></div>
            <?php } ?>

            <?php if (isset($_GET['error'])) { ?>
                <div class="danger"><?=$_GET['error']?></div>
            <?php } ?>

            <table class="main-table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Basic Salary</th>
                        <th>Allowances</th>
                        <th>Deductions</th>
                        <th>Bonus</th>
                        <th>Tax</th>
                        <th>Net Salary</th>
                        <th>Payment Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $sql = "SELECT s.*, u.username 
                            FROM salaries s
                            JOIN users u ON s.user_id = u.id
                            ORDER BY s.payment_date DESC";
                    $stmt = $conn->prepare($sql);
                    $stmt->execute();
                    
                    if ($stmt->rowCount() > 0) {
                        while ($row = $stmt->fetch()) {
                            $net_salary = $row['basic_salary'] + $row['allowances'] + $row['bonus'] - $row['deductions'] - $row['tax'];
                    ?>
                    <tr>
                        <td><?=$row['username']?></td>
                        <td><?=number_format($row['basic_salary'], 2)?></td>
                        <td><?=number_format($row['allowances'], 2)?></td>
                        <td><?=number_format($row['deductions'], 2)?></td>
                        <td><?=number_format($row['bonus'], 2)?></td>
                        <td><?=number_format($row['tax'], 2)?></td>
                        <td><?=number_format($net_salary, 2)?></td>
                        <td><?=$row['payment_date']?></td>
                        <td><?=ucfirst($row['status'])?></td>
                        <td>
                            <a href="edit_salary.php?id=<?=$row['id']?>" class="edit-btn">Edit</a>
                            <a href="app/delete_salary.php?id=<?=$row['id']?>" class="delete-btn">Delete</a>
                            <a href="salary_slip.php?id=<?=$row['id']?>" target="_blank" class="view-btn">Payslip</a>
                        </td>
                    </tr>
                    <?php }
                    } else { ?>
                    <tr>
                        <td colspan="10" style="text-align: center;">No salary records found</td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </section>
    </div>
</body>
</html>
<?php } else {
    header("Location: admin_login.php");
    exit;
} ?>