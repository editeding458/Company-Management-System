<nav class="side-bar">
    <?php 
    if($_SESSION['role'] == "admin"){
        $current_page = basename($_SERVER['PHP_SELF']);
    ?>
    
    <!-- Admin Navigation Bar -->
    

    <ul id="navList">
        <li class="<?= ($current_page == 'index.php') ? 'active' : '' ?>">
            <a href="index.php">
                <i class="fa fa-tachometer" aria-hidden="true"></i>
                <span class="nav-text">Dashboard</span>
            </a>
        </li>
        <li class="<?= ($current_page == 'user.php') ? 'active' : '' ?>">
            <a href="user.php">
                <i class="fa fa-users" aria-hidden="true"></i>
                <span class="nav-text">Manage Users</span>
            </a>
        </li>
        <li class="<?= ($current_page == 'tasks.php') ? 'active' : '' ?>">
            <a href="tasks.php">
                <i class="fa fa-tasks" aria-hidden="true"></i>
                <span class="nav-text">Task Management</span>
            </a>
        </li>
        <li class="<?= ($current_page == 'attendance.php') ? 'active' : '' ?>">
            <a href="attendance.php">
                <i class="fa fa-calendar-check-o" aria-hidden="true"></i>
                <span class="nav-text">Manage Attendance</span>
            </a>
        </li>
        <li class="<?= ($current_page == 'manage_leaves.php') ? 'active' : '' ?>">
            <a href="manage_leaves.php">
                <i class="fa fa-calendar" aria-hidden="true"></i>
                <span class="nav-text">Manage Leaves</span>
            </a>
        </li>
        <li class="<?= ($current_page == 'salary.php') ? 'active' : '' ?>">
            <a href="salary.php">
                <i class="fa fa-money" aria-hidden="true"></i>
                <span class="nav-text">Salary Management</span>
            </a>
        </li>
        <li class="<?= ($current_page == 'contact_messages.php') ? 'active' : '' ?>">
            <a href="contact_messages.php">
                <i class="fa fa-envelope" aria-hidden="true"></i> 
                <span class="nav-text">Contact Messages</span>
            </a>
        </li>
        <li class="<?= ($current_page == 'add_admin.php') ? 'active' : '' ?>">
            <a href="add_admin.php">
                <i class="fa fa-user" aria-hidden="true"></i> 
                <span class="nav-text">Add admin</span>
            </a>
        </li>
    </ul>
    <?php } ?>
</nav>