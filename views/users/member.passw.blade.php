<?php
global $theme;
?>

    <div class=" dashboard-margin">
        <div class="dashboard-header">
            <h1 class="entry-title entry-title-profile">My Password</h1>
        </div>
        <div class="single-content"></div>

        <div class="user_profile_div wprentals_dashboard_container">
            <div class=" row">

                <div class="col-md-12">
                    <div class="user_dashboard_panel">
                        <h4 class="user_dashboard_panel_title">Change Password</h4>

                        <div class="col-md-12" id="profile_pass">
                            *After you change the password you will have to login again.    </div>

                        <p class="col-md-4">
                            <label for="oldpass">Old Password</label>
                            <input id="oldpass" value="" class="form-control" type="password">
                        </p>

                        <p class="col-md-4">
                            <label for="newpass">New Password </label>
                            <input id="newpass" value="" class="form-control" type="password">
                        </p>
                        <p class="col-md-4">
                            <label for="renewpass">Confirm New Password</label>
                            <input id="renewpass" value="" class="form-control" type="password">
                        </p>

                        <input type="hidden" id="security-pass" name="security-pass" value="65d10c1077"><input type="hidden" name="_wp_http_referer" value="/my-profile/">    <p class="fullp-button">
                            <button class="wpb_btn-info wpb_btn-small wpestate_vc_button  vc_button" id="change_pass" onclick="update_password();">Reset Password</button>
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>

