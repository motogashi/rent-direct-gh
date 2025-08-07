<?php

class ModelView
{

    public static function renderSignUpFooter()
    {
        return self::renderSignUpViewModal();
    }
    private static function renderSignUpViewModal()
    {
        return <<<HTML
<div class="modal fade " id="loginmodal" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog" style="height:620px">
        <div class="modal-content">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>

            <div class="modal-body">
                <div id="ajax_login_div" class=" ">

                    <div class="modal-header">
                        <h2 class="modal-title_big" >Log in to your account</h2>
                    </div>

                    <div class="loginalert" id="login_message_area" ></div>

                    <div class="loginrow password_holder">
                        <input type="text" class="form-control dofocus" name="log" id="login_user" autofocus placeholder="Username" size="20" />
                    </div>

                    <div class="loginrow password_holder">
                        <input type="password" class="form-control" name="pwd" placeholder="Password" id="login_pwd" size="20" />
                        <i class=" far fa-eye-slash show_hide_password"></i>
                    </div>

                    <input type="hidden" name="loginpop" id="loginpop" value="0">
                    <input type="hidden" id="security-login" name="security-login" value="dfa6b3a621-1748507208">

                    <button id="wp-login-but" class="wpb_button  wpb_btn-info  wpb_regularsize   wpestate_vc_button  vc_button" data-mixval="">Login</button>
                    <div class="navigation_links">
                        <a href="#" id="reveal_register">Don&#039;t have an account?</a> |
                        <a href="#" id="forgot_password_mod">Forgot Password</a>
                    </div>
                </div>
                <!-- /.ajax_login_div -->

                <div id="ajax_register_div" class="">
                    <div class="modal-header">
                        <h2 class="modal-title_big" >Create an account</h2>
                    </div>

                    <div class="login_form shortcode-login">
                        <div class="loginalert" id="register_message_area" ></div>

                        <div class="loginrow">
                            <input type="text" name="user_login_register" id="user_login_register" class="form-control" placeholder="Username" size="20" />
                        </div>
                        <div class="loginrow ">
                            <input type="text" name="user_email_register" id="user_email_register" class="form-control" placeholder="Email" size="20" />

                        </div> <div class="loginrow ">
                            <input type="text" name="user_phone_register" id="user_phone_register" class="form-control" placeholder="Phone Number" size="20" />

                        </div>
                        <div class="acc_radio">
                            <input type="radio" name="acc_type" id="acctype0" value="1" checked required>
                            <div class="radiolabel" for="acctype0">I only want to book</div><br>
                            <input type="radio" name="acc_type" id="acctype1" value="0" required>
                            <div class="radiolabel" for="acctype1">I want to rent my property</div></div>
                        <input type="checkbox" name="terms" id="user_terms_register_sh">
                        <label id="user_terms_register_sh_label" for="user_terms_register_sh">I agree with <a href="terms-and-conditions/index.html" target="_blank" id="user_terms_register_topbar_link">terms &amp; conditions</a> </label><button
                            data-sitekey=""
                            data-callback=Wprentals_onSubmit"
                            data-action="submit"
                            id="wp-submit-register"  style="margin-top:10px;" class="wpb_button  wpb_btn-info  wpb_btn-small wpestate_vc_button  vc_button g-recaptcha">Create an account</button><p id="reg_passmail">*A password will be e-mailed to you</p>
                        <input type="hidden" id="security-register" name="security-register" value="207ef3e0ac-1748507208"></div>                      <div class="navigation_links">
                        <a href="index.html#"  id="reveal_login">Already a member? Sign in!</a>
                    </div>


                </div>


                <div  id="forgot-pass-div_mod" style="display:none;">

                    <div class="modal-header">
                        <h2 class="modal-title_big" >Forgot Password</h2>
                    </div>
                    <div class="loginalert" id="forgot_pass_area_shortcode"></div>
                    <div class="loginrow">
                        <input type="text" class="form-control forgot_email_mod" name="forgot_email" id="forgot_email_mod" placeholder="Enter Your Email Address" size="20" />
                    </div>
                    <input type="hidden" id="security-login-forgot_wd" name="security-login-forgot_wd" value="3a89bd755b" /><input type="hidden" name="_wp_http_referer" value="/" />                      <input type="hidden" id="postid" value="0">
                    <button class="wpb_button  wpb_btn-info  wpb_regularsize wpestate_vc_button  vc_button" id="wp-forgot-but_mod" name="forgot" >Reset Password</button>

                    <div class="navigation_links">
                        <a href="index.html#" id="return_login_mod">Return to Login</a>
                    </div>

                </div>

                <div class="modal_login_image_wrapper">
                    <div class="modal_login_image" style="background-image:url('../public/content/themes/wprentals/img/modal_default.png')"></div>
                </div>
            </div><!-- /.modal-content -->

        </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->
</div> <!-- /.login model -->

<a href="#" class="backtop ">
    <i class="fas fa-chevron-up"></i>
</a>
<div class="social_share_wrapper social_share_half_map_on_right">

</div>
HTML;
    }

}

