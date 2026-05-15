<header class="header">
    <h2 class="u-name">Leave <b>Pro</b>
        <h1 class="u-name">N D J <b>Devloperes</b></h1>
    </h2>
    <div class="header-right">
        <!-- Theme Toggle Button -->
        <button id="theme-toggle" class="theme-toggle-btn">
            <i class="fa fa-moon-o" aria-hidden="true"></i>
        </button>
        
        <div class="profile-dropdown">
            <div class="profile-info">
                <span><b><?=$_SESSION['username']?></b></span>
                <i class="fa fa-caret-down" aria-hidden="true"></i>
            </div>
            <div class="dropdown-content">
                <a href="profile.php"><i class="fa fa-user"></i> Profile</a>
                <a href="change_password.php"><i class="fa fa-key"></i> Change Password</a>
                <a href="../logout.php"><i class="fa fa-sign-out"></i> Logout</a>
            </div>
        </div>
    </div>
</header>

<script src="leave script/main.js" type="text/javascript"></script>
