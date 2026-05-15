<?php 
session_start();
if (isset($_SESSION['role']) && $_SESSION['role'] == "admin") {
    include "DB_connection.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Task Management</title>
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
                <h2>Task Management</h2>
                <a href="add_task.php" class="edit-btn">Add New Task</a>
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
                        <th>Assigned To</th>
                        <th>Due Date</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $sql = "SELECT t.*, u.username as assigned_to_name, u2.username as assigned_by_name 
                            FROM tasks t
                            JOIN users u ON t.assigned_to = u.id
                            JOIN users u2 ON t.assigned_by = u2.id
                            ORDER BY t.due_date ASC";
                    $stmt = $conn->prepare($sql);
                    $stmt->execute();
                    
                    if ($stmt->rowCount() > 0) {
                        while ($row = $stmt->fetch()) {
                            $status_class = str_replace('_', '-', $row['status']);
                    ?>
                    <tr>
                        <td><?=htmlspecialchars($row['title'])?></td>
                        <td><?=htmlspecialchars($row['assigned_to_name'])?></td>
                        <td><?=$row['due_date']?></td>
                        <td><?=ucfirst($row['priority'])?></td>
                        <td><span class="status-badge <?=$status_class?>"><?=ucfirst(str_replace('_', ' ', $row['status']))?></span></td>
                        <td>
                            <a href="edit_task.php?id=<?=$row['id']?>" class="edit-btn">Edit</a>
                            <a href="app/task_delete.php?id=<?=$row['id']?>" class="delete-btn">Delete</a>
                            <a href="view_task.php?id=<?=$row['id']?>" class="view-btn">View</a>
                        </td>
                    </tr>
                    <?php }
                    } else { ?>
                    <tr>
                        <td colspan="6" style="text-align: center;">No tasks found</td>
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