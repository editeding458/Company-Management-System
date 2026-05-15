<?php 
session_start();
if (isset($_SESSION['role']) && $_SESSION['role'] == "admin") {
    include "DB_connection.php";
    
    if (isset($_GET['id'])) {
        $salary_id = $_GET['id'];
        
        $sql = "SELECT s.*, u.username 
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
        
        // Get all employees
        $users = [];
        $sql = "SELECT id, username FROM users WHERE role='employee'";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $users = $stmt->fetchAll();
    } else {
        header("Location: salary.php");
        exit;
    }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Salary Record</title>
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
                <h2>Edit Salary Record</h2>
                <a href="salary.php" class="edit-btn">Back to Salaries</a>
            </div>

            <form action="app/salary_update.php" method="post" class="form-1">
                <input type="hidden" name="id" value="<?=$salary['id']?>">
                
                <div class="input-holder">
                    <label>Employee</label>
                    <select name="user_id" class="input-1" required>
                        <?php foreach ($users as $user) { ?>
                            <option value="<?=$user['id']?>" <?=$user['id'] == $salary['user_id'] ? 'selected' : ''?>>
                                <?=$user['username']?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                
                <div class="input-holder">
                    <label>Basic Salary</label>
                    <input type="number" name="basic_salary" class="input-1" step="0.01" min="0" 
                           value="<?=$salary['basic_salary']?>" required>
                </div>
                
                <div class="input-holder">
                    <label>Allowances</label>
                    <input type="number" name="allowances" class="input-1" step="0.01" min="0" 
                           value="<?=$salary['allowances']?>">
                </div>
                
                <div class="input-holder">
                    <label>Deductions</label>
                    <input type="number" name="deductions" class="input-1" step="0.01" min="0" 
                           value="<?=$salary['deductions']?>">
                </div>
                
                <div class="input-holder">
                    <label>Bonus</label>
                    <input type="number" name="bonus" class="input-1" step="0.01" min="0" 
                           value="<?=$salary['bonus']?>">
                </div>
                
                <div class="input-holder">
                    <label>Tax</label>
                    <input type="number" name="tax" class="input-1" step="0.01" min="0" 
                           value="<?=$salary['tax']?>">
                </div>
                
                <div class="input-holder">
                    <label>Payment Date</label>
                    <input type="date" name="payment_date" class="input-1" 
                           value="<?=$salary['payment_date']?>" required>
                </div>
                
                <div class="input-holder">
                    <label>Payment Method</label>
                    <select name="payment_method" class="input-1">
                        <option value="bank_transfer" <?=$salary['payment_method'] == 'bank_transfer' ? 'selected' : ''?>>Bank Transfer</option>
                        <option value="cash" <?=$salary['payment_method'] == 'cash' ? 'selected' : ''?>>Cash</option>
                        <option value="check" <?=$salary['payment_method'] == 'check' ? 'selected' : ''?>>Check</option>
                        <option value="other" <?=$salary['payment_method'] == 'other' ? 'selected' : ''?>>Other</option>
                    </select>
                </div>
                
                <div class="input-holder">
                    <label>Status</label>
                    <select name="status" class="input-1">
                        <option value="pending" <?=$salary['status'] == 'pending' ? 'selected' : ''?>>Pending</option>
                        <option value="paid" <?=$salary['status'] == 'paid' ? 'selected' : ''?>>Paid</option>
                        <option value="cancelled" <?=$salary['status'] == 'cancelled' ? 'selected' : ''?>>Cancelled</option>
                    </select>
                </div>
                
                <div class="input-holder">
                    <label>Notes</label>
                    <textarea name="notes" class="input-1" rows="3"><?=$salary['notes']?></textarea>
                </div>
                
                <button type="submit" class="edit-btn">Update Salary Record</button>
            </form>
        </section>
    </div>
</body>
</html>
<?php } else {
    header("Location: admin_login.php");
    exit;
} ?>