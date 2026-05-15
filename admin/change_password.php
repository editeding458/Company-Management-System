<?php 
session_start();
if (!isset($_SESSION['role']) || !isset($_SESSION['id'])) {
    header("Location: admin_login.php");
    exit();
}

include "DB_connection.php";

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validate inputs
    if (empty($current_password)) {
        $error = "Current password is required";
    } else if (empty($new_password)) {
        $error = "New password is required";
    } else if (empty($confirm_password)) {
        $error = "Confirm password is required";
    } else if ($new_password !== $confirm_password) {
        $error = "New passwords don't match";
    } else {
        // Verify current password
        $sql = "SELECT password FROM users WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$_SESSION['id']]);
        $user = $stmt->fetch();
        
        if (password_verify($current_password, $user['password'])) {
            // Update password
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $sql = "UPDATE users SET password = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$hashed_password, $_SESSION['id']]);
            
            $success = "Password changed successfully";
        } else {
            $error = "Current password is incorrect";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Change Password</title>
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
                <h1>Change Password</h1>
            </div>
            
            <?php if (!empty($error)) { ?>
                <div class="danger"><?php echo $error; ?></div>
            <?php } ?>
            
            <?php if (!empty($success)) { ?>
                <div class="success"><?php echo $success; ?></div>
            <?php } ?>
            
            <div class="form-1">
                <form method="POST" action="change_password.php">
                    <div class="input-holder">
                        <label>Current Password</label>
                        <div class="password-container">
                            <input type="password" class="input-1" name="current_password" id="current_password" required>
                            <i class="fa fa-eye toggle-password" id="toggleCurrentPassword"></i>
                        </div>
                    </div>
                    
                    <div class="input-holder">
                        <label>New Password</label>
                        <div class="password-container">
                            <input type="password" class="input-1" name="new_password" id="new_password" required>
                            <i class="fa fa-eye toggle-password" id="toggleNewPassword"></i>
                        </div>
                    </div>
                    
                    <div class="input-holder">
                        <label>Confirm New Password</label>
                        <div class="password-container">
                            <input type="password" class="input-1" name="confirm_password" id="confirm_password" required>
                            <i class="fa fa-eye toggle-password" id="toggleConfirmPassword"></i>
                        </div>
                    </div>
                    
                    <button type="submit" class="edit-btn">Change Password</button>
                    <a href="profile.php" class="delete-btn">Cancel</a>
                </form>
            </div>
        </section>
    </div>

    <script>
        // Toggle password visibility for all password fields
        document.addEventListener('DOMContentLoaded', function() {
            // Current Password toggle
            const toggleCurrentPassword = document.querySelector('#toggleCurrentPassword');
            const currentPassword = document.querySelector('#current_password');
            
            toggleCurrentPassword.addEventListener('click', function() {
                const type = currentPassword.getAttribute('type') === 'password' ? 'text' : 'password';
                currentPassword.setAttribute('type', type);
                this.classList.toggle('fa-eye');
                this.classList.toggle('fa-eye-slash');
            });
            
            // New Password toggle
            const toggleNewPassword = document.querySelector('#toggleNewPassword');
            const newPassword = document.querySelector('#new_password');
            
            toggleNewPassword.addEventListener('click', function() {
                const type = newPassword.getAttribute('type') === 'password' ? 'text' : 'password';
                newPassword.setAttribute('type', type);
                this.classList.toggle('fa-eye');
                this.classList.toggle('fa-eye-slash');
            });
            
            // Confirm Password toggle
            const toggleConfirmPassword = document.querySelector('#toggleConfirmPassword');
            const confirmPassword = document.querySelector('#confirm_password');
            
            toggleConfirmPassword.addEventListener('click', function() {
                const type = confirmPassword.getAttribute('type') === 'password' ? 'text' : 'password';
                confirmPassword.setAttribute('type', type);
                this.classList.toggle('fa-eye');
                this.classList.toggle('fa-eye-slash');
            });
        });
    </script>
</body>
</html>