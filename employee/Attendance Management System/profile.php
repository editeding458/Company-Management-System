<?php 
session_start();
if (!isset($_SESSION['role']) || !isset($_SESSION['id'])) {
    header("Location: employee_login.php");
    exit();
}

include "DB_connection.php";

// Get current user data
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$_SESSION['id']]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Handle profile update
    $username = trim($_POST['username']);
    $email = trim($_POST['email'] ?? ''); // Using null coalescing operator
    
    // Validate inputs
    if (empty($username)) {
        $em = "Username is required";
    } else {
        // Check if username already exists (excluding current user)
        $sql = "SELECT * FROM users WHERE username = ? AND id != ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$username, $_SESSION['id']]);
        
        if ($stmt->rowCount() > 0) {
            $em = "Username already taken";
        } else {
            try {
                // Update profile
                $sql = "UPDATE users SET username = ?, email = ? WHERE id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->execute([$username, $email, $_SESSION['id']]);
                
                $_SESSION['username'] = $username;
                $sm = "Profile updated successfully";
            } catch (PDOException $e) {
                $em = "Error updating profile: " . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>User Profile</title>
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
                <h1>User Profile</h1>
            </div>
            
            <?php if (isset($em)) { ?>
                <div class="danger"><?php echo htmlspecialchars($em); ?></div>
            <?php } ?>
            
            <?php if (isset($sm)) { ?>
                <div class="success"><?php echo htmlspecialchars($sm); ?></div>
            <?php } ?>
            
            <div class="form-1">
                <form method="POST" action="profile.php">
                    <div class="input-holder">
                        <label>Username</label>
                        <input type="text" class="input-1" name="username" 
                               value="<?php echo htmlspecialchars($user['username'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="input-holder">
                        <label>Email</label>
                        <input type="email" class="input-1" name="email" 
                               value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>">
                    </div>
                    
                    <button type="submit" class="edit-btn">Update Profile</button>
                    <a href="change_password.php" class="edit-btn" style="margin-left: 10px;">Change Password</a>
                </form>
            </div>
        </section>
    </div>
    <script src="main Script/main.js"></script>
</body>
</html>