<?php 
session_start();
if (isset($_SESSION['role']) && isset($_SESSION['id']) && $_SESSION['role'] == "admin") {
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add User</title>
    <link rel="stylesheet" href="main/font-awesome.min.css">
    <link rel="stylesheet" href="main/style.css">
   
</head>
<body>
    <input type="checkbox" id="checkbox">
    <?php include "inc/header.php" ?>
    <div class="body">
        <?php include "inc/nav.php" ?>
        <section class="section-1">
            <h4 class="title">Add Users <a href="user.php">Users</a></h4>
            <form class="form-1" method="POST" action="app/add-user.php">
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
                <div class="input-holder">
                    <label>Full Name</label>
                    <input type="text" name="full_name" class="input-1" placeholder="Full Name" required>
                </div>
                <div class="input-holder">
                    <label>Username</label>
                    <input type="text" name="user_name" class="input-1" placeholder="Username" required>
                </div>
                <div class="input-holder">
                    <label>Email</label>
                    <input type="email" name="email" class="input-1" placeholder="Email" required>
                </div>
                <div class="input-holder">
                    <label>Password</label>
                    <div class="password-container">
                        <input type="password" name="password" id="password" class="input-1" placeholder="Password" required>
                        <i class="fa fa-eye toggle-password" id="togglePassword"></i>
                    </div>
                </div>

                <button type="submit" class="edit-btn">Add</button>
            </form>
        </section>
    </div>

    <!-- Reference to external JavaScript file -->
    <script src="mainscript/add-user.js"></script>
</body>
</html>
<?php } else { 
    $em = "First login";
    header("Location: admin_login.php?error=$em");
    exit();
}
?>