<?php
session_start();
if (isset($_SESSION['role']) && $_SESSION['role'] == "admin") {
    include "DB_connection.php";

    // Check if ID is provided
    if (!isset($_GET['id'])) {
        header("Location: attendance.php?error=Invalid attendance ID");
        exit;
    }

    $attendance_id = $_GET['id'];

    // Get attendance record
    $sql = "SELECT a.*, u.username FROM attendance a 
            JOIN users u ON a.user_id = u.id 
            WHERE a.id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$attendance_id]);
    $attendance = $stmt->fetch();

    if (!$attendance) {
        header("Location: attendance.php?error=Attendance record not found");
        exit;
    }

    // Get all users for dropdown
    $users = [];
    $sql_users = "SELECT id, username FROM users WHERE role='employee'";
    $stmt_users = $conn->prepare($sql_users);
    $stmt_users->execute();
    $users = $stmt_users->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Attendance</title>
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
                <h2>Edit Attendance Record</h2>
                <a href="attendance.php" class="edit-btn">Back to Attendance</a>
            </div>

            <?php if (isset($_GET['error'])) { ?>
                <div class="danger"><?=$_GET['error']?></div>
            <?php } ?>

            <form action="app/attendance_update.php" method="post" class="form-1">
                <input type="hidden" name="id" value="<?=$attendance['id']?>">
                
                <div class="input-holder">
                    <label>Employee</label>
                    <select name="user_id" class="input-1" required>
                        <?php foreach ($users as $user) { ?>
                            <option value="<?=$user['id']?>" <?=$user['id'] == $attendance['user_id'] ? 'selected' : ''?>>
                                <?=$user['username']?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                
                <div class="input-holder">
                    <label>Date</label>
                    <input type="date" name="date" class="input-1" value="<?=$attendance['date']?>" required>
                </div>
                
                <div class="input-holder">
                    <label>Status</label>
                    <select name="status" class="input-1" required>
                        <option value="present" <?=$attendance['status'] == 'present' ? 'selected' : ''?>>Present</option>
                        <option value="absent" <?=$attendance['status'] == 'absent' ? 'selected' : ''?>>Absent</option>
                    </select>
                </div>
                
                <div class="input-holder">
                    <label>Check In</label>
                    <input type="time" name="check_in" class="input-1" value="<?=$attendance['check_in']?>">
                </div>
                
                <div class="input-holder">
                    <label>Check Out</label>
                    <input type="time" name="check_out" class="input-1" value="<?=$attendance['check_out']?>">
                </div>
                
              
                <button type="submit" class="edit-btn">Update Record</button>
            </form>
        </section>
    </div>
</body>
</html>
<?php } else {
    header("Location: admin_login.php");
    exit;
} ?>