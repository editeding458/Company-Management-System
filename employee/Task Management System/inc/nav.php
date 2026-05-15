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
            <a href="tasks.php">
                <i class="fa fa-tasks" aria-hidden="true"></i>
                <span>My Tasks</span>
            </a>
        </li>
    </ul>

    <?php } ?>
</nav>