<?php global $theme, $conn;
if(isset($_SESSION['active_user'])) {
    global $userData;
    $userData = new userData($conn, $_SESSION['active_user'] ?? null);
}
?>
<div class="mobile_header  mobile_header_sticky_no">
    <!-- Mobile Menu Trigger -->
    <div class="mobile-trigger">
        <i class="fas fa-bars"></i>
    </div>

    <!-- Mobile Logo -->
    <div class="mobile-logo">
        <a href="#">
            <img src="../public/logo/rd_logo.png" class="img-responsive retina_ready" alt="RentDirectGH Logo"/>
        </a>
    </div>
    <?php if(isset($_SESSION['active_user'])){?>
        <div class="mobile-trigger-user" >
            <div class="menu_user_picture flex-center" style="margin: 15px; background-image: url('../public/content/client_image/<?php echo $userData->profileIMG ?? null ?>');"></div>
        </div>
    <?php }else{ ?>
    <div class="mobile-trigger-user" onclick="window.location.replace('login');">
        <i class="fas fa-user-circle"></i>
    </div>
    <?php } ?>
</div>

<div class="header_wrapper    header_type1 header_align_center header_wide_yes">
    <div class="header_wrapper_inside">

        <!-- Logo Section -->
        <div class="logo">
            <a href="#">
                <img src="../public/logo/rd_logo.png" class="img-responsive retina_ready" alt="RentDirectGH Logo"/>
            </a>
        </div>

        <?php if(isset($_SESSION['active_user'])){?>
            <div class="user_menu user_loged" id="user_menu_u">
                <div class="menu_user_picture" style="background-image: url('../public/content/client_image/<?php echo $userData->profileIMG ?? null ?>');"></div>
                <a class="menu_user_tools dropdown" id="user_menu_trigger" data-toggle="dropdown">
                    <span class="menu_username"><?php echo $userData->user_name ?? null ?></span>
                    <i class="fas fa-caret-down"></i>
                </a>
            </div>

            <div id="user_menu_open" >
                <a href="account?my_rentals=my_profile">
                    <i class="fas fa-cog"></i>My Profile
                </a>
                <a href="account?my_rentals=my_list" class="active_fav">
                    <i class="fas fa-folder"></i>My Records
                </a>
                <a href="account?my_rentals=my_pass" class="active_fav">
                    <i class="fas fa-lock"></i>My Password
                </a>
                <a href="logout" title="Logout" class="menulogout">
                    <i class="fas fa-power-off"></i>Log Out
                </a>
            </div>
        <?php }else{ ?>
            <div class="user_menu" id="user_menu_u">
                <div class="signuplink" id="topbarlogin" onclick="window.location.replace('login')">Login</div>
                <div class="signuplink" id="topbarregister" onclick="window.location.replace('signup')">Sign Up</div>
            </div>
        <?php }?>

        <!-- Main Navigation -->
        <nav id="access">
            <ul id="menu-primary-menu-1" class="menu">
                <li id="menu-item-28155" class="menu-item menu-item-type-custom menu-item-object-custom no-megamenu  <?php echo $theme->setActive("home")?>"><a class="menu-item-link"  href="home">Home</a></li>
                <li id="menu-item-37355" class="menu-item menu-item-type-post_type menu-item-object-page no-megamenu   <?php echo $theme->setActive("about")?>"><a class="menu-item-link"  href="about">About</a></li>
                <li id="menu-item-38521" class="menu-item menu-item-type-post_type menu-item-object-page no-megamenu   <?php echo $theme->setActive("faq")?>"><a class="menu-item-link"  href="faq">FAQ</a></li>
                <li id="menu-item-36115" class="menu-item menu-item-type-post_type menu-item-object-page no-megamenu   <?php echo $theme->setActive("contact")?>"><a class="menu-item-link"  href="contact">Contact</a></li>
            </ul>
        </nav>
        <!-- #access -->
    </div>
</div>