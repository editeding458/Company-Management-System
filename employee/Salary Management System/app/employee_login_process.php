
<?php 
session_start();
if (isset($_POST['user_name']) && isset($_POST['password'])) {
    include "../DB_connection.php";

    function validate_input($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    $user_name = validate_input($_POST['user_name']);
    $password = validate_input($_POST['password']);

    if (empty($user_name)) {
        $em = "Username is required";
        header("Location: ../employee_login.php?error=$em");
        exit();
    } else if (empty($password)) {
        $em = "Password is required";
        header("Location: ../employee_login.php?error=$em");
        exit();
    } else {
        $sql = "SELECT * FROM users WHERE username = ? AND role = 'employee'";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$user_name]);

        if ($stmt->rowCount() == 1) {
            $user = $stmt->fetch();
            if (password_verify($password, $user['password'])) {
                // Handle photo upload if exists
                if (isset($_FILES['employee_photo']) && $_FILES['employee_photo']['error'] === UPLOAD_ERR_OK) {
                    $target_dir = "../uploads/profiles/";
                    if (!file_exists($target_dir)) {
                        mkdir($target_dir, 0777, true);
                    }
                    
                    $file_ext = strtolower(pathinfo($_FILES['employee_photo']['name'], PATHINFO_EXTENSION));
                    $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
                    
                    if (in_array($file_ext, $allowed_ext)) {
                        $new_filename = "employee_" . $user['id'] . "." . $file_ext;
                        $target_file = $target_dir . $new_filename;
                        
                        // Remove old file if exists
                        if (!empty($user['profile_photo']) && file_exists($target_dir . $user['profile_photo'])) {
                            unlink($target_dir . $user['profile_photo']);
                        }
                        
                        if (move_uploaded_file($_FILES['employee_photo']['tmp_name'], $target_file)) {
                            // Update photo in database
                            $sql = "UPDATE users SET profile_photo = ? WHERE id = ?";
                            $stmt = $conn->prepare($sql);
                            $stmt->execute([$new_filename, $user['id']]);
                            $user['profile_photo'] = $new_filename; // Update local variable
                        }
                    }
                }

                                                 // After successful login, before redirecting to index.php
$_SESSION['role'] = $user['role'];
$_SESSION['id'] = $user['id'];
$_SESSION['username'] = $user['username'];
$_SESSION['profile_photo'] = $user['profile_photo'] ?? null;

// Prevent caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

header("Location: ../index.php");
exit();
           
            } else {
                $em = "Incorrect username or password";
                header("Location: ../employee_login.php?error=$em");
                exit();
            }
        } else {
            $em = "Incorrect username or password";
            header("Location: ../employee_login.php?error=$em");
            exit();
        }
    }
} else {
    $em = "An error occurred";
    header("Location: ../employee_login.php?error=$em");
    exit();
}
?>
