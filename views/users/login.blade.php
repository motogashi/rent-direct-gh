<?php
global $theme;
?>

<div data-elementor-type="wp-page" data-elementor-id="37342" class="elementor elementor-37342 wsp_12" style="margin: 150px auto">

    <section class="elementor-section elementor-top-section elementor-element elementor-element-6582940 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="6582940" data-element_type="section" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
        <div class="elementor-container elementor-column-gap-default" style="max-width: 800px;height: 500px">
            <div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-9d6a6ad" data-id="9d6a6ad" data-element_type="column">
                <div class="elementor-widget-wrap elementor-element-populated">
                    <div class="elementor-widget-container">
                        <div class="">
                            <div id="ajax_login_div" class=" ">

                                <div class="loginalert alert_err" id="login_message_area" style="display: none">
                                    <div class="login-alert">Username or Password field is empty!</div>
                                </div>

                                <div class="loginrow password_holder">
                                    <input type="text" class="form-control dofocus" name="log" id="user_login_register" autofocus="" placeholder="Username" onchange="onCheckUserField()" >
                                </div>

                                <div class="loginrow password_holder">
                                    <input type="password" class="form-control" name="pwd" placeholder="Password" id="login_pwd" onchange="onCheckPassField();">
                                    <i class=" far fa-eye-slash show_hide_password"></i>
                                </div>

                                <input type="hidden" id="login-token-key" value="<?php echo $token_key ?>"/>

                                <button id="wp-login-but" class="wpb_button  wpb_btn-info  wpb_regularsize wpestate_vc_button  vc_button" onclick="doUserLogin();" >Login</button>
                                <button id="btn-loading" class="wpb_button  wpb_btn-inverse  wpb_regularsize wpestate_vc_button  vc_button" style="display: none">Processing...</button>
                                <div class="navigation_links">
                                    <a href="signup" id="reveal_register">Don't have an account?</a> |
                                    <a href="forget_password" id="forgot_password_mod">Forgot Password</a>
                                </div>


                            </div>

                            <div class="modal_login_image_wrapper">
                                <div class="modal_login_image" style="background-image:url(../public/login/hillshire-farm-tlyV4L_hNzE-unsplash.jpg);background-position: right"></div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
</div>