<?php
session_start();
// Prevent caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login | Task Management System</title>
        <link rel="stylesheet" href="main/bootstrap.min.css">
    <link rel="stylesheet" href="main/font-awesome.min.css">
    <link rel="stylesheet" href="main/style.css">
</head>
<body class="login-body">
    <form method="POST" action="app/admin_login_process.php">
        <h3 class="display-4 text-center mb-4">
           
            ADMIN LOGIN
            <i class="fa fa-sign-in"></i>
        </h3>
        
        <?php if (isset($_GET['error'])) { ?>
            <div class="alert alert-danger" role="alert">
                <?php echo htmlspecialchars($_GET['error']); ?>
            </div>
        <?php } ?>
        
        <div class="mb-3">
            <input type="text" class="form-control" name="user_name" id="username" required 
                   placeholder="Admin Username">
        </div>
        
        <div class="mb-3 password-input-group">
            <input type="password" class="form-control" name="password" id="password" required
                   placeholder="Password">
            <i class="fa fa-eye toggle-password" id="togglePassword"></i>
        </div>
        
        <button type="submit" class="btn">Login</button>
        
       
    </form>

    
   <script src="mainscript/addmin_login.js"></script>
</body>
</html>