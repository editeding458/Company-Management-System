<?php 
session_start();
if (isset($_SESSION['role']) && isset($_SESSION['id']) && $_SESSION['role'] == "admin") {
    include "DB_connection.php";
    include "app/Model/User.php";
    
    if (!isset($_GET['id'])) {
        header("Location: user.php");
        exit();
    }
    
    $id = $_GET['id'];
    $user = get_user_by_id($conn, $id);

    if (!$user || $user === 0) {
        header("Location: user.php");
        exit();
    }

    // Set default values if keys don't exist
    $user_id = isset($user['id']) ? $user['id'] : '';
    $full_name = isset($user['full_name']) ? $user['full_name'] : '';
    $username = isset($user['username']) ? $user['username'] : '';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <link rel="stylesheet" href="main/font-awesome.min.css">
    <link rel="stylesheet" href="main/style.css">
</head>
<body>
    <input type="checkbox" id="checkbox">
    <?php include "inc/header.php" ?>
    <div class="body">
        <?php include "inc/nav.php" ?>
        <section class="section-1">
            <h4 class="title">Edit Users <a href="user.php">Users</a></h4>
            <form class="form-1" method="POST" action="app/update-user.php">
                <?php if (isset($_GET['error'])) { ?>
                    <div class="danger" role="alert">
                        <?php echo htmlspecialchars(stripcslashes($_GET['error'])); ?>
                    </div>
                <?php } ?>

                <?php if (isset($_GET['success'])) { ?>
                    <div class="success" role="alert">
                        <?php echo htmlspecialchars(stripcslashes($_GET['success'])); ?>
                    </div>
                <?php } ?>
                
                <div class="input-holder">
                    <label>Full Name</label>
                    <input type="text" name="full_name" class="input-1" placeholder="Full Name" value="<?php echo htmlspecialchars($full_name); ?>">
                </div>
                
                <div class="input-holder">
                    <label>Username</label>
                    <input type="text" name="user_name" class="input-1" placeholder="Username" value="<?php echo htmlspecialchars($username); ?>">
                </div>
                
                <div class="input-holder">
                    <label>Password (leave blank to keep current)</label>
                    <div class="editpassword-container">
                        <input type="password" name="password" id="password" class="input-1" placeholder="Password">
                        <i class="fa fa-eye toggle-password" id="togglePassword"></i>
                    </div>
                </div>
                
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($user_id); ?>">

                <button type="submit" class="edit-btn">Update</button>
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