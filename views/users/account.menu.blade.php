<?php

$d="";

if (isset($_GET['my_rentals'])) {
    $s = $_GET['my_rentals'];
    if ($s == "my_list") {
        $aN = 'user_tab_active';
    }else if ($s == "my_pass"){
        $aC = 'user_tab_active';
    }else if ($s == "my_profile"){
        $aP = 'user_tab_active';
    }else if ($s == "edit_profile"){
        $aP = 'user_tab_active';
    }
}else{
    $aP = 'user_tab_active';
}

?>
<style>
    .user_dashboard_panel { padding: 20px; }
    img { max-width: 200px; height: auto; cursor: pointer; }
    button { margin-top: 10px; padding: 8px 16px; }
    /*.col-md-4 { float: left; width: 30%; padding: 10px; }*/

    #cropModal {
        display: none;
        position: fixed;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: rgba(0,0,0,0.8);
        justify-content: center;
        align-items: center;
        z-index: 9999;
        overflow: auto;
    }

    #cropModal .modal-content {
        background: #fff;
        padding: 20px;
        width: 90%;
        max-width: 500px;
        max-height: 90vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        overflow: auto;
        border-radius: 8px;
    }

    #cropModal img#crop-image-preview {
        max-width: 100%;
        height: auto;
        margin-bottom: 15px;
    }
</style>


<div id="user_tab_menu_trigger">
    <i class="fas fa-user"></i> User Menu
</div>
<div class="user_tab_menu col-md-3" id="user_tab_menu_container">

    <div class="profile-image-wrapper">
        <div id="profile-image-menu" data-profileurl="../public/content/client_image/<?php echo $userData->profileIMG ?? null ?>" data-smallprofileurl="" style="background-image: url('../public/content/client_image/<?php echo $userData->profileIMG ?? null ?>');"></div>
        <div class="profile_wellcome">Hello, <?php echo $userData->user_name ?? null ?></div>
    </div>


    <div class="user_dashboard_links">

        <a href="account?my_rentals=my_profile" class="<?php echo $aP;?>">
            <i class="fas fa-user"></i> My Profile
        </a>

        <a href="account?my_rentals=my_list" class="<?php echo $aN;?>">
            <i class="fas fa-folder-open"></i> My Records
        </a>

        <a href="account?my_rentals=my_pass" class="<?php echo $aC;?>">
            <i class="fas fa-lock"></i> My Password
        </a>

        <a href="logout" title="Logout">
            <i class="fas fa-power-off"></i> Log Out
        </a>
    </div>
</div>


