<?php 
session_start();
if (isset($_SESSION['role']) && $_SESSION['role'] == "admin") {
    include "DB_connection.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Attendance</title>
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
                <h2>Manage Attendance</h2>
                <a href="add_attendance.php" class="edit-btn">Add Attendance</a>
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
                        <th>Date</th>
                        <th>Status</th>
                        <th>Check In</th>
                        <th>Check Out</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $sql = "SELECT a.*, u.username FROM attendance a 
                            JOIN users u ON a.user_id = u.id 
                            ORDER BY a.date DESC";
                    $stmt = $conn->prepare($sql);
                    $stmt->execute();
                    
                    if ($stmt->rowCount() > 0) {
                        while ($row = $stmt->fetch()) {
                    ?>
                    <tr>
                        <td><?=$row['username']?></td>
                        <td><?=$row['date']?></td>
                        <td><?=ucfirst($row['status'])?></td>
                        <td><?=$row['check_in'] ?: 'N/A'?></td>
                        <td><?=$row['check_out'] ?: 'N/A'?></td>
                        <td>
                            <a href="edit_attendance.php?id=<?=$row['id']?>" class="edit-btn">Edit</a>
                            <a href="delete_attendance.php?id=<?=$row['id']?>" class="delete-btn">Delete</a>
                        </td>
                    </tr>
                    <?php }
                    } else { ?>
                    <tr>
                        <td colspan="6" style="text-align: center;">No attendance records found</td>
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