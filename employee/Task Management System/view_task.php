<?php 
session_start();
if (isset($_SESSION['role'])) {
    include "DB_connection.php";
    
    if (isset($_GET['id'])) {
        $task_id = $_GET['id'];
        $user_id = $_SESSION['id'];
        
        // Different queries based on role
        if ($_SESSION['role'] == "admin") {
            $sql = "SELECT t.*, u.username as assigned_to_name, u2.username as assigned_by_name 
                    FROM tasks t
                    JOIN users u ON t.assigned_to = u.id
                    JOIN users u2 ON t.assigned_by = u2.id
                    WHERE t.id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$task_id]);
            
            // Submissions query for admin
            $sub_sql = "SELECT ts.*, u.username 
                        FROM task_submissions ts
                        JOIN users u ON ts.user_id = u.id
                        WHERE ts.task_id = ?
                        ORDER BY ts.submitted_at DESC";
        } else { // employee
            $sql = "SELECT t.*, u.username as assigned_by_name 
                    FROM tasks t
                    JOIN users u ON t.assigned_by = u.id
                    WHERE t.id = ? AND t.assigned_to = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$task_id, $user_id]);
            
            // Submissions query for employee
            $sub_sql = "SELECT * FROM task_submissions 
                       WHERE task_id = ? AND user_id = ?
                       ORDER BY submitted_at DESC";
        }
        
        $task = $stmt->fetch();
        
        if (!$task) {
            header("Location: tasks.php?error=Task not found".($_SESSION['role'] == "employee" ? " or not assigned to you" : ""));
            exit;
        }
        
        // Get task submissions
        $submissions = [];
        $sub_stmt = $conn->prepare($sub_sql);
        if ($_SESSION['role'] == "admin") {
            $sub_stmt->execute([$task_id]);
        } else {
            $sub_stmt->execute([$task_id, $user_id]);
        }
        $submissions = $sub_stmt->fetchAll();
    } else {
        header("Location: tasks.php");
        exit;
    }
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Task</title>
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
                <h2>Task Details</h2>
                <a href="tasks.php" class="edit-btn">Back to Tasks</a>
                <?php if ($_SESSION['role'] == "admin") { ?>
                    <a href="edit_task.php?id=<?=$task['id']?>" class="edit-btn">Edit Task</a>
                <?php } ?>
            </div>

            <div class="task-details">
                <h3><?=htmlspecialchars($task['title'])?></h3>
                <?php if ($_SESSION['role'] == "admin") { ?>
                    <p><strong>Assigned To:</strong> <?=$task['assigned_to_name']?></p>
                <?php } ?>
                <p><strong>Assigned By:</strong> <?=$task['assigned_by_name']?></p>
                <p><strong>Due Date:</strong> <?=$task['due_date']?></p>
                <p><strong>Priority:</strong> <?=ucfirst($task['priority'])?></p>
                
                <?php if ($_SESSION['role'] == "admin") { ?>
                <form action="app/task_update.php" method="post" class="status-update-form">
                    <input type="hidden" name="id" value="<?=$task['id']?>">
                    <input type="hidden" name="title" value="<?=htmlspecialchars($task['title'])?>">
                    <input type="hidden" name="description" value="<?=htmlspecialchars($task['description'])?>">
                    <input type="hidden" name="assigned_to" value="<?=$task['assigned_to']?>">
                    <input type="hidden" name="due_date" value="<?=$task['due_date']?>">
                    <input type="hidden" name="priority" value="<?=$task['priority']?>">
                    
                    <p><strong>Status:</strong> 
                        <select name="status" class="status-select" onchange="this.form.submit()">
                            <option value="pending" <?=$task['status'] == 'pending' ? 'selected' : ''?>>Pending</option>
                            <option value="in_progress" <?=$task['status'] == 'in_progress' ? 'selected' : ''?>>In Progress</option>
                            <option value="completed" <?=$task['status'] == 'completed' ? 'selected' : ''?>>Completed</option>
                            <option value="in_completed" <?=$task['status'] == 'in_completed' ? 'selected' : ''?>>In Completed</option>
                        </select>
                    </p>
                </form>
                <?php } else { ?>
                    <p><strong>Status:</strong> <span class="status-badge <?=str_replace('_', '-', $task['status'])?>">
                        <?=ucfirst(str_replace('_', ' ', $task['status']))?>
                    </span></p>
                <?php } ?>
                
                <p><strong>Description:</strong></p>
                <div class="task-description"><b><?=nl2br(htmlspecialchars($task['description']))?></b></div>
            </div>
                
            <div class="submissions-section">
                <h3><?=($_SESSION['role'] == "admin" ? 'Submissions' : 'Your Submissions')?></h3>
                
                <?php if (count($submissions) > 0) { ?>
                    <div class="submissions-list">
                        <?php foreach ($submissions as $submission) { ?>
                            <div class="submission-item">
                                <p><strong>Submitted on:</strong> <?=$submission['submitted_at']?></p>
                                <p><strong>Submitted by:</strong> <?=($_SESSION['role'] == "admin" ? $submission['username'] : 'You')?></p>
                                <p><?=nl2br(htmlspecialchars($submission['submission_text']))?></p>
                                <?php if (!empty($submission['submission_file'])) { ?>
                                    <p>
                                        <a href="download_submission.php?file=<?=urlencode($submission['submission_file'])?>" class="download-btn">
                                            <i class="fa fa-download"></i> Download Attachment
                                        </a>
                                    </p>
                                <?php } ?>
                            </div>
                        <?php } ?>
                    </div>
                <?php } else { ?>
                    <p>No submissions yet.</p>
                <?php } ?>
                
                <?php if ($_SESSION['role'] == "employee" && $task['status'] != 'completed' && $task['status'] != 'in_completed') { ?>
                    <div>
                        <a href="submit_task.php?id=<?=$task['id']?>" class="edit-btn">Submit Task</a>
                    </div>
                <?php } ?>
            </div>
        </section>
    </div>
</body>
</html>
<?php } else {
    header("Location: ".($_SESSION['role'] == "admin" ? "admin_login.php" : "employee_login.php"));
    exit;
} ?>