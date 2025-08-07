<?php
global $theme, $token_key;
?>

<div data-elementor-type="wp-page" data-elementor-id="37342" class="elementor elementor-37342 wsp_12" style="margin: 150px auto">

    <section class="elementor-section elementor-top-section elementor-element elementor-element-6582940 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="6582940" data-element_type="section" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}" style="margin-top: 50px">
        <div class="elementor-container elementor-column-gap-default" style="max-width: 800px;height: 620px">
            <div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-9d6a6ad" data-id="9d6a6ad" data-element_type="column">
                <div class="elementor-widget-wrap elementor-element-populated">
                    <div class="elementor-widget-container">

                        <div class="">

                            <div id="ajax_login_div" class="" style="height: 620px;">

                                <div class="">

                                    <div class="loginrow">
                                        <input type="text" id="user_fName_register" class="form-control" placeholder="First Name" onchange="onCheckUserField()">
                                        <span id="err_userFname" style="color: #ff5268;margin-left: 5px;display: none">First name field is empty or invalid!</span>
                                    </div>
                                    <div class="loginrow">
                                        <input type="text" id="user_lName_register" class="form-control" placeholder="Last Name" onchange="onCheckUserField()">
                                        <span id="err_userLname" style="color: #ff5268;margin-left: 5px;display: none">Last name field is empty or invalid!</span>
                                    </div>
                                    <div class="loginrow">
                                        <input type="password" id="user_Password_register" class="form-control" placeholder="Password" onchange="onCheckUserField()">
                                        <span id="err_userPass" style="color: #ff5268;margin-left: 5px;display: none">Password field is empty or invalid!</span>
                                    </div>
                                    <div class="loginrow">
                                        <input type="text" id="user_login_register" class="form-control" placeholder="Username" onchange="onCheckUserField()">
                                        <span id="err_userName" style="color: #ff5268;margin-left: 5px;display: none">Username field is empty or invalid!</span>
                                    </div>
                                    <div class="loginrow ">
                                        <input type="text" id="user_email_register" class="form-control" placeholder="Email"  onchange="onCheckEmail()">
                                        <span id="err_email" style="color: #ff5268;margin-left: 5px;display: none">Email field is empty or already taken!</span>
                                    </div>
                                    <div class="loginrow ">
                                        <input type="text" id="user_phone_register" maxlength="10" minlength="10" class="form-control" placeholder="Phone Number" onchange="onCheckPhone()">
                                        <span id="err_phone" style="color: #ff5268;margin-left: 5px;display: none">Phone number field is empty or already taken!</span>
                                    </div>

                                    <input type="checkbox" name="terms" id="user_terms_register_sh">
                                    <label id="user_terms_register_sh_label" for="user_terms_register_sh">
                                        I agree with <a href="terms_cons" target="_blank" >terms &amp; conditions</a>
                                    </label>
                                    <button onclick="makeNewUser();" id="wp-submit-register" style="margin-top:10px;" class="wpb_button  wpb_btn-info  wpb_btn-small wpestate_vc_button  vc_button ">Create an account</button>
                                    <button id="btn-loading" style="margin-top:10px;width: 100%;display: none" class="wpb_button  wpb_btn-inverse  wpb_btn-small wpestate_vc_button  vc_button " >Loading</button>
                                    <p id="reg_passmail">*An OTP will be sent to your phone and email for account verification.</p>
                                    <input type="hidden" id="login-token-key" value="<?php echo $token_key ?>"/>
                                </div>
                                <div class="navigation_links">
                                    <a href="login" id="reveal_login">Already a member? Sign in!</a>
                                </div>


                            </div>



                            <div class="modal_login_image_wrapper" style="height: 620px;">
                                <div class="modal_login_image" style="background-image:url(../public/login/ayrus-hill-lYtWNzlvPZs-unsplash.jpg);"></div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
</div>