<?php 
session_start();
if (isset($_SESSION['role']) && $_SESSION['role'] == "admin") {
    include "DB_connection.php";
    
    // Get all employees
    $users = [];
    $sql = "SELECT id, username FROM users WHERE role='employee'";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $users = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Salary Record</title>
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
                <h2>Add Salary Record</h2>
                <a href="salary.php" class="edit-btn">Back to Salaries</a>
            </div>

            <form action="app/salary_add.php" method="post" class="form-1">
                <div class="input-holder">
                    <label>Employee</label>
                    <select name="user_id" class="input-1" required>
                        <option value="">Select Employee</option>
                        <?php foreach ($users as $user) { ?>
                            <option value="<?=$user['id']?>"><?=$user['username']?></option>
                        <?php } ?>
                    </select>
                </div>
                
                <div class="input-holder">
                    <label>Basic Salary</label>
                    <input type="number" name="basic_salary" class="input-1" step="0.01" min="0" required>
                </div>
                
                <div class="input-holder">
                    <label>Allowances</label>
                    <input type="number" name="allowances" class="input-1" step="0.01" min="0" value="0">
                </div>
                
                <div class="input-holder">
                    <label>Deductions</label>
                    <input type="number" name="deductions" class="input-1" step="0.01" min="0" value="0">
                </div>
                
                <div class="input-holder">
                    <label>Bonus</label>
                    <input type="number" name="bonus" class="input-1" step="0.01" min="0" value="0">
                </div>
                
                <div class="input-holder">
                    <label>Tax</label>
                    <input type="number" name="tax" class="input-1" step="0.01" min="0" value="0">
                </div>
                
                <div class="input-holder">
                    <label>Payment Date</label>
                    <input type="date" name="payment_date" class="input-1" required>
                </div>
                
                <div class="input-holder">
                    <label>Payment Method</label>
                    <select name="payment_method" class="input-1">
                        <option value="bank_transfer">Bank Transfer</option>
                        <option value="cash">Cash</option>
                        <option value="check">Check</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                
                <div class="input-holder">
                    <label>Status</label>
                    <select name="status" class="input-1">
                        <option value="pending">Pending</option>
                        <option value="paid">Paid</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
                
                <div class="input-holder">
                    <label>Notes</label>
                    <textarea name="notes" class="input-1" rows="3"></textarea>
                </div>
                
                <button type="submit" class="edit-btn">Add Salary Record</button>
            </form>
        </section>
    </div>
</body>
</html>
<?php } else {
    header("Location: admin_login.php");
    exit;
} ?>