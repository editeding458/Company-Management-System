<?php 
session_start();
if (isset($_SESSION['role']) && $_SESSION['role'] == "employee") {
    include "DB_connection.php";
    
    $user_id = $_SESSION['id'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Tasks</title>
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
                <h2>My Tasks</h2>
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
                        <th>Title</th>
                        <th>Due Date</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $sql = "SELECT t.*, u.username as assigned_by_name 
                            FROM tasks t
                            JOIN users u ON t.assigned_by = u.id
                            WHERE t.assigned_to = ?
                            ORDER BY t.due_date ASC";
                    $stmt = $conn->prepare($sql);
                    $stmt->execute([$user_id]);
                    
                    if ($stmt->rowCount() > 0) {
                        while ($row = $stmt->fetch()) {
                            $status_class = str_replace('_', '-', $row['status']);
                    ?>
                    <tr>
                        <td><?=htmlspecialchars($row['title'])?></td>
                        <td><?=$row['due_date']?></td>
                        <td><?=ucfirst($row['priority'])?></td>
                        <td><span class="status-badge <?=$status_class?>"><?=ucfirst(str_replace('_', ' ', $row['status']))?></span></td>
                        <td>
                            <a href="view_task.php?id=<?=$row['id']?>" class="view-btn">View</a>
                            <a href="submit_task.php?id=<?=$row['id']?>" class="edit-btn">Submit</a>
                        </td>
                    </tr>
                    <?php }
                    } else { ?>
                    <tr>
                        <td colspan="5" style="text-align: center;">No tasks assigned to you</td>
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