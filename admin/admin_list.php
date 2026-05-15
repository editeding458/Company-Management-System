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
            <h3 class="title">Admin List <a href="add_admin.php">Admin</a></h3>
            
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
            
    

                <div class="admin-list">
                    
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($admins as $admin): ?>
                            <tr>
                                <td><?= htmlspecialchars($admin['id']) ?></td>
                                <td><?= htmlspecialchars($admin['username']) ?></td>
                                <td><?= htmlspecialchars($admin['email']) ?></td>
                                <td>
                                    <?php if ($admin['id'] != $_SESSION['id']): ?>
                                        <a href="edit_admin.php?id=<?= $admin['id'] ?>" class="edit-btn">Edit</a>
                                        <a href="delete_admin.php?id=<?= $admin['id'] ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this admin?')">Delete</a>
                                    <?php else: ?>
                                        <span>Current Admin</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>

   <script src="mainscript/admin_list.js"></script>
</body>
</html>