<form class="form w-100" novalidate="novalidate" id="kt_sign_in_form" data-kt-redirect-url="index" action="#">



    <div class=" g-3 mb-9 text-center">
        <img src="assets/media/logos/logo.JPG" style="max-width: 40%">
    </div>

    <div class="fv-row mb-8">
        <input type="text" placeholder="Email" name="text" id="eac_id" autocomplete="off" class="form-control bg-transparent"/>
        <div class="fv-plugins-message-container invalid-feedback err_email display-none m-lg-2">
            Email is required
        </div>
    </div>

    <div class="fv-row mb-3">
        <input type="hidden" id="login-token-key" value="<?php echo $token_key ?>"/>
        <input type="password" placeholder="Password" id="eac_password" name="password" autocomplete="off" class="form-control bg-transparent"/>
        <div class="fv-plugins-message-container invalid-feedback err_pass display-none m-lg-2">User
            password is required
        </div>
    </div>

    <div class="d-flex flex-stack flex-wrap gap-3 fs-base fw-semibold mb-8">
        <div></div>
        <a href="reset-password" class="link-primary">
            Forgot Password ?
        </a>
    </div>

    <div class="d-grid mb-10">
        <button type="submit" id="kt_sign_in_submit" class="btn btn-primary">
            <span class="indicator-label">Sign In</span>
            <span class="indicator-progress">Please wait...
                <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
            </span>
        </button>
    </div>

</form>