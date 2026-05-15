<?php
session_start();
require_once 'db_connection.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] != "admin") {
    header("Location: admin_login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: add_admin.php?error=Invalid admin ID");
    exit();
}

$admin_id = $_GET['id'];

// Fetch admin details
$stmt = $conn->prepare("SELECT id, username, email FROM users WHERE id = :id AND role = 'admin'");
$stmt->execute([':id' => $admin_id]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$admin) {
    header("Location: add_admin.php?error=Admin not found");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($username) || empty($email)) {
        header("Location: edit_admin.php?id=$admin_id&error=Username and email are required");
        exit();
    }

    // Check if username/email exists for other users
    $stmt = $conn->prepare("SELECT id FROM users WHERE (username = :username OR email = :email) AND id != :id");
    $stmt->execute([':username' => $username, ':email' => $email, ':id' => $admin_id]);
    if ($stmt->rowCount() > 0) {
        header("Location: edit_admin.php?id=$admin_id&error=Username or email already exists");
        exit();
    }

    try {
        // Update admin
        if (!empty($password)) {
            if ($password !== $confirm_password) {
                header("Location: edit_admin.php?id=$admin_id&error=Passwords do not match");
                exit();
            }

            if (strlen($password) < 4) {
                header("Location: edit_admin.php?id=$admin_id&error=Password must be at least 8 characters long");
                exit();
            }

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET username = :username, email = :email, password = :password WHERE id = :id");
            $stmt->execute([':username' => $username, ':email' => $email, ':password' => $hashed_password, ':id' => $admin_id]);
        } else {
            $stmt = $conn->prepare("UPDATE users SET username = :username, email = :email WHERE id = :id");
            $stmt->execute([':username' => $username, ':email' => $email, ':id' => $admin_id]);
        }

        header("Location: add_admin.php?success=Admin updated successfully");
        exit();
    } catch (PDOException $e) {
        header("Location: edit_admin.php?id=$admin_id&error=Database error: ".$e->getMessage());
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Admin</title>
    <link rel="stylesheet" href="main/font-awesome.min.css">
    <link rel="stylesheet" href="main/style.css">
</head>
<body>
    <input type="checkbox" id="checkbox">
    <?php include "inc/header.php" ?>
    <div class="body">
        <?php include "inc/nav.php" ?>
        <section class="section-1">
            <h4 class="title">Edit Admin <a href="add_admin.php">Back to Admin List</a></h4>
            
            <?php if (isset($_GET['error'])) { ?>
                <div class="danger" role="alert">
                    <?php echo stripcslashes($_GET['error']); ?>
                </div>
            <?php } ?>

            <form class="form-1" method="POST" action="">
                <div class="input-holder">
                    <label>Username</label>
                    <input type="text" name="username" class="input-1" value="<?= htmlspecialchars($admin['username']) ?>" required>
                </div>
                
                <div class="input-holder">
                    <label>Email</label>
                    <input type="email" name="email" class="input-1" value="<?= htmlspecialchars($admin['email']) ?>" required>
                </div>
                
                <div class="input-holder">
                    <label>New Password (leave blank to keep current)</label>
                    <div class="password-input-group">
                        <input type="password" name="password" class="input-1" placeholder="New Password">
                        <i class="fa fa-eye toggle-password" aria-hidden="true"></i>
                    </div>
                </div>
                
                <div class="input-holder">
                    <label>Confirm New Password</label>
                    <div class="password-input-group">
                        <input type="password" name="confirm_password" class="input-1" placeholder="Confirm New Password">
                        <i class="fa fa-eye toggle-password" aria-hidden="true"></i>
                    </div>
                </div>
                
                <button type="submit" class="edit-btn">Update Admin</button>
            </form>
        </section>
    </div>

    <!-- Reference to external JavaScript file -->
    <script src="mainscript/add_admin.js"></script>
</body>
</html>