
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
                <i class="fa fa-calendar-check-o" aria-hidden="true"></i>
                <span>My Attendance</span>
            </a>
        </li>
    </ul>

    <?php } ?>
</nav>