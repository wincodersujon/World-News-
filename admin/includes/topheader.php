<div class="topbar">

    <!-- LOGO -->
    <div class="topbar-left">
        <a href="dashboard.php" class="logo"><span>World-<span>NEWS</span></span><i class="mdi mdi-layers"></i></a>
        <!-- Image logo -->
        <!--<a href="index.html" class="logo">-->
            <!--<span>-->
                <!--<img src="assets/images/logo.png" alt="" height="30">-->
            <!--</span>-->
            <!--<i>-->
                <!--<img src="assets/images/logo_sm.png" alt="" height="28">-->
            <!--</i>-->
        <!--</a>-->
    </div>

    <!-- Button mobile view to collapse sidebar menu -->
    <div class="navbar navbar-default" role="navigation">
        <div class="container">

            <!-- Navbar-left -->
            <ul class="nav navbar-nav navbar-left">
                <li>
                    <button class="button-menu-mobile open-left waves-effect">
                        <i class="mdi mdi-menu"></i>
                    </button>
                </li>
             
            </ul>

            <!-- Right(Notification) -->
            <ul class="nav navbar-nav navbar-right">
                <li class="dropdown user-box">
                    <a href="" class="dropdown-toggle waves-effect user-link" data-toggle="dropdown" aria-expanded="true">
                        <img src="assets/images/users/avatar-1.jpg" alt="user-img" class="img-circle user-img">
                    </a>

                    <ul class="dropdown-menu dropdown-menu-right arrow-dropdown-menu arrow-menu-right user-list notify-list">
                  
                        <li><a href="change-password.php"><i class="ti-settings m-r-5"></i> Change Password</a></li>
               
                        <li><a href="logout.php"><i class="ti-power-off m-r-5"></i> Logout</a></li>
                    </ul>
                </li>

            </ul> <!-- end navbar-right -->

        </div><!-- end container -->
    </div><!-- end navbar -->
</div>

<style>
.topbar {
    background-color: #2c3e50 !important;
    border-bottom: 1px solid #34495e !important;
    box-shadow: 0 1px 1px rgba(0,0,0,0.1) !important;
}

.topbar-left {
    background-color: #34495e !important;
}

.topbar-left .logo i {
    background-color: #3498db !important;
    color: #ffffff !important;
}

.navbar-default {
    background-color: #2c3e50 !important;
    border: none !important;
}

.navbar-left .button-menu-mobile {
    color: #ecf0f1 !important;
}

.navbar-left .button-menu-mobile:hover {
    color: #3498db !important;
}

.user-link {
    color: #ecf0f1 !important;
}

.user-link:hover {
    color: #3498db !important;
}

.user-img {
    border: 2px solid #3498db !important;
}

.dropdown-menu {
    background-color: #34495e !important;
    border: 1px solid #2c3e50 !important;
}

.dropdown-menu > li > a {
    color: #ecf0f1 !important;
}

.dropdown-menu > li > a:hover {
    background-color: #2c3e50 !important;
    color: #3498db !important;
}

.dropdown-menu h5 {
    color: #ecf0f1 !important;
    border-bottom: 1px solid #2c3e50 !important;
    padding-bottom: 10px !important;
}
</style>