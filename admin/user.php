<?php 
session_start();
if (isset($_SESSION['role']) && isset($_SESSION['id']) && $_SESSION['role'] == "admin") {
    include "DB_connection.php";
    include "app/Model/User.php";

    $users = get_all_users($conn);
  
 ?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
    <link rel="stylesheet" href="main/font-awesome.min.css">

    <link rel="stylesheet" href="main/style.css">

</head>
<body>
    <input type="checkbox" id="checkbox">
    <?php include "inc/header.php" ?>
    <div class="body">
        <?php include "inc/nav.php" ?>
        <section class="section-1">
            <h4 class="title">Manage Users <a href="add-user.php">Add User</a></h4>
            <?php if (isset($_GET['success'])) {?>
                <div class="success" role="alert">
                  <?php echo stripcslashes($_GET['success']); ?>
                </div>
            <?php } ?>
            <?php if ($users != 0) { ?>
            <table class="main-table">
                <tr>
                    <th>#</th>
                    <th>Full Name</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Action</th>
                </tr>
                <?php $i=0; foreach ($users as $user) { ?>
                <tr>
                    <td><?=++$i?></td>
                    <td><?=$user['full_name']?></td>
                    <td><?=$user['username']?></td>
                    <td><?=$user['role']?></td>
                    <td>
                        <a href="edit-user.php?id=<?=$user['id']?>" class="edit-btn">Edit</a>
                        <a href="delete-user.php?id=<?=$user['id']?>" class="delete-btn">Delete</a>
                    </td>
                </tr>
               <?php    } ?>
            </table>
        <?php }else { ?>
            <h3>No users found</h3>
        <?php  }?>
            
        </section>
    </div>

<!-- Reference to external JavaScript file -->
    <script src="mainscript/add-user.js"></script>
</body>
</html>
<?php }else{ 
   $em = "First login";
   header("Location: admin_login.php?error=$em");
   exit();
}
 ?>