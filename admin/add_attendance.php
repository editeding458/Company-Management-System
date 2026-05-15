<?php 
session_start();
if (isset($_SESSION['role']) && $_SESSION['role'] == "admin") {
    include "DB_connection.php";
    
    // Get all users
    $users = [];
    $sql = "SELECT id, username FROM users WHERE role='employee'";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $users = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Attendance</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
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
                <h2>Add Attendance Record</h2>
                <a href="attendance.php" class="edit-btn">Back to Attendance</a>
            </div>

            <form action="app/attendance_add.php" method="post" class="form-1">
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
                    <label>Date</label>
                    <input type="date" name="date" class="input-1" required>
                </div>
                
                <div class="input-holder">
                    <label>Status</label>
                    <select name="status" class="input-1" required>
                        <option value="present">Present</option>
                        <option value="absent">Absent</option>
                    </select>
                </div>
                
                <div class="input-holder">
                    <label>Check In (optional)</label>
                    <input type="time" name="check_in" class="input-1">
                </div>
                
                <div class="input-holder">
                    <label>Check Out (optional)</label>
                    <input type="time" name="check_out" class="input-1">
                </div>
                
                <div class="input-holder">
                    <label>Notes (optional)</label>
                    <textarea name="notes" class="input-1" rows="3"></textarea>
                </div>
                
                <button type="submit" class="edit-btn">Add Record</button>
            </form>
        </section>
    </div>
</body>
</html>
<?php } else {
    header("Location: admin_login.php");
    exit;
} ?>