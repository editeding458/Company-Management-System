<?php 
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit();
}

include "DB_connection.php";

// Handle leave approval/rejection
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $leave_id = $_POST['leave_id'];
    $action = $_POST['action'];
    $comment = $_POST['comment'] ?? '';
    
    try {
        $sql = "UPDATE leave_applications SET status = ?, admin_comment = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$action, $comment, $leave_id]);
        
        $success = "Leave application updated successfully!";
    } catch (PDOException $e) {
        $error = "Error updating leave application: " . $e->getMessage();
    }
}

// Get all pending leave applications
$pending_leaves = [];
$other_leaves = [];
try {
    $sql = "SELECT la.*, lt.name as leave_type_name, u.full_name as employee_name 
            FROM leave_applications la
            JOIN leave_types lt ON la.leave_type_id = lt.id
            JOIN users u ON la.employee_id = u.id
            ORDER BY la.status = 'pending' DESC, la.applied_at DESC";
    $stmt = $conn->query($sql);
    $all_leaves = $stmt->fetchAll();
    
    foreach ($all_leaves as $leave) {
        if ($leave['status'] == 'pending') {
            $pending_leaves[] = $leave;
        } else {
            $other_leaves[] = $leave;
        }
    }
} catch (PDOException $e) {
    $error = "Error fetching leave applications: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Leave Applications</title>
 <link rel="stylesheet" href="main/font-awesome.min.css">

    <link rel="stylesheet" href="main/style.css">
</head>
<body>
    <input type="checkbox" id="checkbox">
    <?php include "inc/header.php" ?>
    <div class="body">
        <?php include "inc/nav.php" ?>
        <section class="section-1">
            <h1 class="title">Manage Leave Applications</h1>
            
            <?php if (isset($error)): ?>
                <div class="danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if (isset($success)): ?>
                <div class="success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <h2>Pending Applications</h2>
            <?php if (empty($pending_leaves)): ?>
                <p>No pending leave applications</p>
            <?php else: ?>
                <table class="main-table">
                    <tr>
                        <th>Employee</th>
                        <th>Leave Type</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Days</th>
                        <th>Reason</th>
                        <th>Applied On</th>
                        <th>Action</th>
                    </tr>
                    <?php foreach ($pending_leaves as $leave): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($leave['employee_name']); ?></td>
                            <td><?php echo htmlspecialchars($leave['leave_type_name']); ?></td>
                            <td><?php echo htmlspecialchars($leave['start_date']); ?></td>
                            <td><?php echo htmlspecialchars($leave['end_date']); ?></td>
                            <td>
                                <?php 
                                    $start = new DateTime($leave['start_date']);
                                    $end = new DateTime($leave['end_date']);
                                    echo $end->diff($start)->days + 1;
                                ?>
                            </td>
                            <td><?php echo htmlspecialchars($leave['reason']); ?></td>
                            <td><?php echo htmlspecialchars($leave['applied_at']); ?></td>
                            <td>
                                <form method="POST" action="manage_leaves.php" style="display:inline;">
                                    <input type="hidden" name="leave_id" value="<?php echo $leave['id']; ?>">
                                    <input type="hidden" name="action" value="approved">
                                    <textarea name="comment" placeholder="Optional comment" rows="2"></textarea>
                                    <button type="submit" class="edit-btn">Approve</button>
                                </form>
                                <form method="POST" action="manage_leaves.php" style="display:inline; margin-left:5px;">
                                    <input type="hidden" name="leave_id" value="<?php echo $leave['id']; ?>">
                                    <input type="hidden" name="action" value="rejected">
                                    <textarea name="comment" placeholder="Reason for rejection" rows="2"></textarea>
                                    <button type="submit" class="delete-btn">Reject</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>
            
            <h2>Other Applications</h2>
            <?php if (empty($other_leaves)): ?>
                <p>No other leave applications</p>
            <?php else: ?>
                <table class="main-table">
                    <tr>
                        <th>Employee</th>
                        <th>Leave Type</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Days</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th>Admin Comment</th>
                        <th>Applied On</th>
                    </tr>
                    <?php foreach ($other_leaves as $leave): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($leave['employee_name']); ?></td>
                            <td><?php echo htmlspecialchars($leave['leave_type_name']); ?></td>
                            <td><?php echo htmlspecialchars($leave['start_date']); ?></td>
                            <td><?php echo htmlspecialchars($leave['end_date']); ?></td>
                            <td>
                                <?php 
                                    $start = new DateTime($leave['start_date']);
                                    $end = new DateTime($leave['end_date']);
                                    echo $end->diff($start)->days + 1;
                                ?>
                            </td>
                            <td><?php echo htmlspecialchars($leave['reason']); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo strtolower($leave['status']); ?>">
                                    <?php echo ucfirst($leave['status']); ?>
                                </span>
                            </td>
                            <td><?php echo $leave['admin_comment'] ? htmlspecialchars($leave['admin_comment']) : 'N/A'; ?></td>
                            <td><?php echo htmlspecialchars($leave['applied_at']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>
        </section>
    </div>
</body>
</html>