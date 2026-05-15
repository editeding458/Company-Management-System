<?php 
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'employee') {
    header("Location: employee_login.php");
    exit();
}

include "DB_connection.php";

// Get leave applications for this employee
$applications = [];
try {
    $sql = "SELECT la.*, lt.name as leave_type_name 
            FROM leave_applications la
            JOIN leave_types lt ON la.leave_type_id = lt.id
            WHERE la.employee_id = ?
            ORDER BY la.applied_at DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$_SESSION['id']]);
    $applications = $stmt->fetchAll();
} catch (PDOException $e) {
    $error = "Error fetching leave applications: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Leave Status</title>
<link rel="stylesheet" href="../css/font-awesome.min.css">
    <link rel="stylesheet" href="main/style.css">
</head>
<body>
    <input type="checkbox" id="checkbox">
    <?php include "inc/header.php" ?>
    <div class="body">
        <?php include "inc/nav.php" ?>
        <section class="section-1">
            <h1 class="title">My Leave Applications</h1>
            
            <?php if (isset($error)): ?>
                <div class="danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if (empty($applications)): ?>
                <h3>No leave applications found</h3>
            <?php else: ?>
                <table class="main-table">
                    <tr>
                        <th>Leave Type</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Days</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th>Applied On</th>
                        <th>Admin Comment</th>
                    </tr>
                    <?php foreach ($applications as $app): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($app['leave_type_name']); ?></td>
                            <td><?php echo htmlspecialchars($app['start_date']); ?></td>
                            <td><?php echo htmlspecialchars($app['end_date']); ?></td>
                            <td>
                                <?php 
                                    $start = new DateTime($app['start_date']);
                                    $end = new DateTime($app['end_date']);
                                    echo $end->diff($start)->days + 1;
                                ?>
                            </td>
                            <td><?php echo htmlspecialchars($app['reason']); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo strtolower($app['status']); ?>">
                                    <?php echo ucfirst($app['status']); ?>
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars($app['applied_at']); ?></td>
                            <td><?php echo $app['admin_comment'] ? htmlspecialchars($app['admin_comment']) : 'N/A'; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>
        </section>
    </div>
</body>
</html>