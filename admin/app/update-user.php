<?php 
session_start();
if (isset($_SESSION['role']) && isset($_SESSION['id'])) {

if (isset($_POST['user_name']) && isset($_POST['full_name']) && $_SESSION['role'] == 'admin') {
    include "../DB_connection.php";

    function validate_input($data) {
      $data = trim($data);
      $data = stripslashes($data);
      $data = htmlspecialchars($data);
      return $data;
    }

    $user_name = validate_input($_POST['user_name']);
    $full_name = validate_input($_POST['full_name']);
    $id = validate_input($_POST['id']);

    if (empty($user_name)) {
        header("Location: ../edit-user.php?error=User name is required&id=$id");
        exit();
    } else if (empty($full_name)) {
        header("Location: ../edit-user.php?error=Full name is required&id=$id");
        exit();
    } else {
    
       include "Model/User.php";
       
       // Handle password update (only if provided)
       $password = null;
       if (!empty($_POST['password'])) {
           $password = password_hash(validate_input($_POST['password']), PASSWORD_DEFAULT);
       }
       
       // Update user data
       if ($password) {
           $data = array($full_name, $user_name, $password, $id);
           $sql = "UPDATE users SET full_name=?, username=?, password=? WHERE id=?";
       } else {
           $data = array($full_name, $user_name, $id);
           $sql = "UPDATE users SET full_name=?, username=? WHERE id=?";
       }
       
       $stmt = $conn->prepare($sql);
       $stmt->execute($data);

       header("Location: ../edit-user.php?success=User updated successfully&id=$id");
       exit();
    }
} else {
   header("Location: ../edit-user.php?error=Unknown error occurred");
   exit();
}

} else { 
   header("Location: ../admin_login.php?error=First login");
   exit();
}