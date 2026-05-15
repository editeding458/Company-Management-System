<?php 
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] != "admin") {
    $em = "First login";
    header("Location: admin_login.php?error=$em");
    exit();
}

require_once 'db_connection.php';
// Fetch all admins
$stmt = $conn->prepare("SELECT id, username, email FROM users WHERE role = 'admin'");
$stmt->execute();
$admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Management</title>
    <link rel="stylesheet" href="main/font-awesome.min.css">
    <link rel="stylesheet" href="main/style.css">
</head>
<body>
    <input type="checkbox" id="checkbox">
    <?php include "inc/header.php" ?>
    <div class="body">
        <?php include "inc/nav.php" ?>
        <section class="section-1">
            <h3 class="title">Add New Admin <a href="admin_list.php">All Admins</a></h3>
            
            <?php if (isset($_GET['error'])) { ?>
                <div class="danger" role="alert">
                    <?php echo stripcslashes($_GET['error']); ?>
                </div>
            <?php } ?>

            <?php if (isset($_GET['success'])) { ?>
                <div class="success" role="alert">
                    <?php echo stripcslashes($_GET['success']); ?>
                </div>
            <?php } ?>
            
            <div class="admin-management">
                <div class="add-admin-form">
                    
                    <form class="form-1" method="POST" action="process_admin.php">
                        <div class="input-holder">
                            <label>Username</label>
                            <input type="text" name="username" class="input-1" placeholder="Username" required>
                        </div>
                        
                        <div class="input-holder">
                            <label>Email</label>
                            <input type="email" name="email" class="input-1" placeholder="Email" required>
                        </div>
                        
                        <div class="input-holder">
                            <label>Password</label>
                            <div class="password-input-group">
                                <input type="password" name="password" class="input-1" placeholder="Password" required>
                                <i class="fa fa-eye toggle-password" aria-hidden="true"></i>
                            </div>
                        </div>
                        
                        <div class="input-holder">
                            <label>Confirm Password</label>
                            <div class="password-input-group">
                                <input type="password" name="confirm_password" class="input-1" placeholder="Confirm Password" required>
                                <i class="fa fa-eye toggle-password" aria-hidden="true"></i>
                            </div>
                        </div>
                        
                        <button type="submit" class="edit-btn">Add Admin</button>
                    </form>
                </div>
            </div>
        </section>
    </div>

    <!-- Reference to external JavaScript file -->
    <script src="mainscript/add_admin.js"></script>
</body>
</html>