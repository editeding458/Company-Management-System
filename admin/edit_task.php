<?php 
session_start();
if (isset($_SESSION['role']) && $_SESSION['role'] == "admin") {
    include "DB_connection.php";
    
    if (isset($_GET['id'])) {
        $task_id = $_GET['id'];
        
        $sql = "SELECT * FROM tasks WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$task_id]);
        $task = $stmt->fetch();
        
        if (!$task) {
            header("Location: tasks.php?error=Task not found");
            exit;
        }
        
        // Get all employees
        $users = [];
        $sql = "SELECT id, username FROM users WHERE role='employee'";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $users = $stmt->fetchAll();
    } else {
        header("Location: tasks.php");
        exit;
    }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Task</title>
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
                <h2>Edit Task</h2>
                <a href="tasks.php" class="edit-btn">Back to Tasks</a>
            </div>

            <form action="app/task_update.php" method="post" class="form-1">
                <input type="hidden" name="id" value="<?=$task['id']?>">
                
                <div class="input-holder">
                    <label>Title</label>
                    <input type="text" name="title" class="input-1" value="<?=htmlspecialchars($task['title'])?>" required>
                </div>
                
                <div class="input-holder">
                    <label>Description</label>
                    <textarea name="description" class="input-1" rows="4" required><?=htmlspecialchars($task['description'])?></textarea>
                </div>
                
                <div class="input-holder">
                    <label>Assign To</label>
                    <select name="assigned_to" class="input-1" required>
                        <?php foreach ($users as $user) { ?>
                            <option value="<?=$user['id']?>" <?=$user['id'] == $task['assigned_to'] ? 'selected' : ''?>>
                                <?=$user['username']?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                
                <div class="input-holder">
                    <label>Due Date</label>
                    <input type="date" name="due_date" class="input-1" value="<?=$task['due_date']?>" required>
                </div>
                
                <div class="input-holder">
                    <label>Priority</label>
                    <select name="priority" class="input-1" required>
                        <option value="low" <?=$task['priority'] == 'low' ? 'selected' : ''?>>Low</option>
                        <option value="medium" <?=$task['priority'] == 'medium' ? 'selected' : ''?>>Medium</option>
                        <option value="high" <?=$task['priority'] == 'high' ? 'selected' : ''?>>High</option>
                    </select>
                </div>
                
                <div class="input-holder">
                    <label>Status</label>
                    <select name="status" class="input-1" required>
                        <option value="pending" <?=$task['status'] == 'pending' ? 'selected' : ''?>>Pending</option>
                        <option value="in_progress" <?=$task['status'] == 'in_progress' ? 'selected' : ''?>>In Progress</option>
                        <option value="completed" <?=$task['status'] == 'completed' ? 'selected' : ''?>>Completed</option>
                        <option value="overdue" <?=$task['status'] == 'overdue' ? 'selected' : ''?>>Overdue</option>
                    </select>
                </div>
                
                <button type="submit" class="edit-btn">Update Task</button>
            </form>
        </section>
    </div>
</body>
</html>
<?php } else {
    header("Location: admin_login.php");
    exit;
} ?>