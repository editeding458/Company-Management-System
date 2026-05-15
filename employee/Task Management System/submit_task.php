<?php 
session_start();
if (isset($_SESSION['role']) && $_SESSION['role'] == "employee") {
    include "DB_connection.php";
    
    if (isset($_GET['id'])) {
        $task_id = $_GET['id'];
        $user_id = $_SESSION['id'];
        
        // Verify task is assigned to this user
        $sql = "SELECT id FROM tasks WHERE id = ? AND assigned_to = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$task_id, $user_id]);
        $task = $stmt->fetch();
        
        if (!$task) {
            header("Location: tasks.php?error=Task not found or not assigned to you");
            exit;
        }
    } else {
        header("Location: tasks.php");
        exit;
    }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Submit Task</title>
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
                <h2>Submit Task</h2>
                <a href="tasks.php" class="edit-btn">Back to Tasks</a>
            </div>

            <form action="app/task_submit.php" method="post" class="form-1" enctype="multipart/form-data">
                <input type="hidden" name="task_id" value="<?=$task_id?>">
                <input type="hidden" name="user_id" value="<?=$user_id?>">
                
                <div class="input-holder">
                    <label>Submission Notes</label>
                    <textarea name="submission_text" class="input-1" rows="4" required></textarea>
                </div>
                
                <div class="input-holder">
                    <label>Attachment (Optional)</label>
                    <input type="file" name="submission_file" class="input-1">
                    <small>Max file size: 1GB <b>[ All File:- ]</b></small>
                </div>
                
                <button type="submit" class="edit-btn">Submit Task</button>
            </form>
        </section>
    </div>
</body>
</html>
<?php } else {
    header("Location: employee_login.php");
    exit;
} ?>