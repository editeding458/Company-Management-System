<?php 
session_start();
if (!isset($_SESSION['role'])) {
    header("Location: admin_login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: contact_messages.php");
    exit();
}

include "DB_connection.php";

// Get the message
$id = $_GET['id'];
$sql = "SELECT * FROM contact_messages WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$id]);
$message = $stmt->fetch();

if (!$message) {
    header("Location: contact_messages.php");
    exit();
}

// Mark as read
$update_sql = "UPDATE contact_messages SET status = 'read' WHERE id = ?";
$update_stmt = $conn->prepare($update_sql);
$update_stmt->execute([$id]);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Message</title>
    <link rel="stylesheet" href="main/font-awesome.min.css">

    <link rel="stylesheet" href="main/style.css">
</head>
<body>
    <input type="checkbox" id="checkbox">
    <?php include "inc/header.php" ?>
    <div class="body">
        <?php include "inc/nav.php" ?>
        <section class="section-1">
            <h1 class="title">Message Details</h1>
            
            <div class="message-details">
                <div class="detail-row">
                    <label>From:</label>
                    <span><?php echo htmlspecialchars($message['name']); ?></span>
                </div>
                <div class="detail-row">
                    <label>Email:</label>
                    <span><?php echo htmlspecialchars($message['email']); ?></span>
                </div>
                <div class="detail-row">
                    <label>Date:</label>
                    <span><?php echo date('M d, Y h:i A', strtotime($message['created_at'])); ?></span>
                </div>
                <div class="detail-row">
                    <label>Subject:</label>
                    <span><?php echo htmlspecialchars($message['subject']); ?></span>
                </div>
                <div class="detail-row full-width">
                    <label>Message:</label>
                    <div class="message-content">
                        <?php echo nl2br(htmlspecialchars($message['message'])); ?>
                    </div>
                </div>
                
                <div class="message-actions">
                    <a href="contact_messages.php" class="edit-btn">
                        <i class="fa fa-arrow-left"></i> Back to Messages
                    </a>
                    <a href="delete_message.php?id=<?php echo $message['id']; ?>" class="delete-btn">
                        <i class="fa fa-trash"></i> Delete Message
                    </a>
                </div>
            </div>
        </section>
    </div>
</body>
</html>