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
    <title>Add New Task</title>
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
                <h2>Add New Task</h2>
                <a href="tasks.php" class="edit-btn">Back to Tasks</a>
            </div>

            <form action="app/task_add.php" method="post" class="form-1">
                <div class="input-holder">
                    <label>Title</label>
                    <input type="text" name="title" class="input-1" required>
                </div>
                
                <div class="input-holder">
                    <label>Description</label>
                    <textarea name="description" class="input-1" rows="4" required></textarea>
                </div>
                
                <div class="input-holder">
                    <label>Assign To</label>
                    <select name="assigned_to" class="input-1" required>
                        <option value="">Select Employee</option>
                        <?php foreach ($users as $user) { ?>
                            <option value="<?=$user['id']?>"><?=$user['username']?></option>
                        <?php } ?>
                    </select>
                </div>
                
                <div class="input-holder">
                    <label>Due Date</label>
                    <input type="date" name="due_date" class="input-1" required>
                </div>
                
                <div class="input-holder">
                    <label>Priority</label>
                    <select name="priority" class="input-1" required>
                        <option value="low">Low</option>
                        <option value="medium" selected>Medium</option>
                        <option value="high">High</option>
                    </select>
                </div>
                
                <button type="submit" class="edit-btn">Add Task</button>
            </form>
        </section>
    </div>
</body>
</html>
<?php } else {
    header("Location: admin_login.php");
    exit;
} ?>