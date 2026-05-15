
<header class="header">
    <div class="user-p">
       
    <a href="profile.php"><img src="img/img1.png" alt="Admin Profile">
          <span class="username">Welcome:  <b><?=$_SESSION['username']?></b></span>
    </a>
    </div>
    <h2 class="u-name">Company<b> Management </b>
    </h2>
     <div class="header-right">
        <!-- Theme Toggle Button -->
        <button id="theme-toggle" class="theme-toggle-btn">
            <i class="fa fa-moon-o" aria-hidden="true"></i>
        </button>
    <div class="header-right">
        <div class="profile-dropdown">
            <div class="profile-info">
                <span><b><?=$_SESSION['username']?></b></span>
                <a href="logout.php"><i class="fa fa-sign-out"></i></a>
            </div>
        </div>
    </div>
</div>
</header>
 <script src="mainscript/addmin_login.js"></script>

