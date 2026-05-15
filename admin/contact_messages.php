<?php 
session_start();
if (!isset($_SESSION['role'])) {  // Added missing closing parenthesis here
    header("Location: ../admin_login.php");
    exit();
}

include "DB_connection.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Contact Messages</title>
<link rel="stylesheet" href="main/font-awesome.min.css">

    <link rel="stylesheet" href="main/style.css">
</head>
<body>
    <input type="checkbox" id="checkbox">
    <?php include "inc/header.php" ?>
    <div class="body">
        <?php include "inc/nav.php" ?>
        <section class="section-1">
            <h1 class="title">Contact Messages</h1>
            
            <?php 
            // Fetch all contact messages
            $sql = "SELECT * FROM contact_messages ORDER BY created_at DESC";
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            $messages = $stmt->fetchAll();
            
            if (count($messages) > 0) {
            ?>
            <table class="main-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($messages as $message) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($message['name']); ?></td>
                        <td><?php echo htmlspecialchars($message['email']); ?></td>
                        <td><?php echo htmlspecialchars($message['subject']); ?></td>
                        <td><?php echo date('M d, Y h:i A', strtotime($message['created_at'])); ?></td>
                        <td>
                            <span class="status-badge <?php echo $message['status']; ?>">
                                <?php echo ucfirst($message['status']); ?>
                            </span>
                        </td>
                        <td>
                            <a href="view_message.php?id=<?php echo $message['id']; ?>" class="edit-btn">
                                <i class="fa fa-eye"></i> View
                            </a>
                            <a href="delete_message.php?id=<?php echo $message['id']; ?>" class="delete-btn">
                                <i class="fa fa-trash"></i> Delete
                            </a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
            <?php } else { ?>
                <h3>No contact messages found</h3>
            <?php } ?>
        </section>
    </div>
</body>
</html>