
<nav class="top-nav">
    <?php 
    if($_SESSION['role'] == "employee"){
    ?>
    
    <div class="nav-profile">
        <span class="nav-username"><b>User </b><?=$_SESSION['username']?></span>
    </div>
    
    <ul id="navList">
        <li>
            <a href="index.php">
                <i class="fa fa-tachometer" aria-hidden="true"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li>
            <a href="apply_leave.php">
                <i class="fa fa-calendar-plus-o" aria-hidden="true"></i>
                <span>Apply Leave</span>
            </a>
        </li>
        <li>
            <a href="leave_status.php">
                <i class="fa fa-calendar-check-o" aria-hidden="true"></i>
                <span>Leave Status</span>
            </a>
        </li>
    </ul>

    <?php } ?>
</nav>
