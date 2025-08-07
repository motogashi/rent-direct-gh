<?php  global $userData?>



<script type="text/javascript" src="../public/includes/js/jquery.min.js" ></script>
<script type="text/javascript" src="../public/includes/js/jquery/ui/core.min-ver=1.13.3.js" ></script>
<script type="text/javascript" src="../public/includes/js/jquery/ui/mouse.min-ver=1.13.3.js" ></script>
<script type="text/javascript" src="../public/includes/js/jquery/ui/slider.min-ver=1.13.3.js" ></script>
<script type="text/javascript" src="../public/includes/js/jquery/ui/datepicker.min-ver=1.13.3.js" ></script>
<script type="text/javascript" >
    /* <![CDATA[ */
    jQuery(function(jQuery){jQuery.datepicker.setDefaults({
        "closeText":"Close",
        "currentText":"Today",
        "monthNames":["January","February","March","April","May","June","July","August","September","October","November","December"],
        "monthNamesShort":["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"],
        "nextText":"Next",
        "prevText":"Previous",
        "dayNames":["Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"],
        "dayNamesShort":["Sun","Mon","Tue","Wed","Thu","Fri","Sat"],
        "dayNamesMin":["S","M","T","W","T","F","S"],
        "dateFormat":"MM d, yy","firstDay":1,"isRTL":false});
    });
    /* ]]> */
</script>
<script type="text/javascript" src="../public/includes/js/jquery/ui/menu.min-ver=1.13.3.js" ></script>
<script type="text/javascript" src="../public/includes/js/dist/dom-ready.min-ver=f77871ff7694fffea381.js" ></script>
<script type="text/javascript" src="../public/includes/js/dist/hooks.min-ver=4d63a3d491d11ffd8ac6.js" ></script>
<script type="text/javascript" src="../public/includes/js/dist/i18n.min-ver=5e580eb46a90c2b997e6.js" ></script>
<script type="text/javascript" >
    /* <![CDATA[ */
    wp.i18n.setLocaleData( { 'text direction\u0004ltr': [ 'ltr' ] } );
    /* ]]> */
</script>
<script type="text/javascript" src="../public/includes/js/dist/a11y.min-ver=3156534cc54473497e14.js" ></script>
<script type="text/javascript" src="../public/includes/js/jquery/ui/autocomplete.min-ver=1.13.3.js" ></script>
<script type="text/javascript" src="../public/content/themes/js/slick.min-ver=1.0.js" ></script>
<script type="text/javascript" src="../public/content/themes/js/bootstrap.min-ver=1.0.js" ></script>
<script type="text/javascript" src="../public/content/themes/js/jquery.viewport.mini-ver=1.0.js" ></script>
<script type="text/javascript" src="../public/content/themes/js/placeholders.min-ver=1.0.js" ></script>
<script type="text/javascript" src="../public/content/themes/js/slideout.min-ver=1.0.js" ></script>
<script type="text/javascript" src="../public/content/themes/js/bootstrap-select.min-ver=1.0.js" ></script>
<script type="text/javascript" src="../public/content/themes/js/dense-ver=1.0.js" ></script>
<script type="text/javascript" src="../public/content/themes/js/jquery.ui.touch-punch.min-ver=1.0.js" ></script>
<script type="text/javascript" src="../public/content/themes/js/jquery.lazyload.min-ver=1.0.js" ></script>
<script type="text/javascript" src="../public/content/themes/js/latinise.min_-ver=1.0.js" ></script>
<script type="text/javascript" src="../public/includes/js/dist/vendor/moment.min-ver=2.30.1.js" ></script>
<script type="text/javascript" >
    /* <![CDATA[ */
    moment.updateLocale( 'en_US', {
        "months":["January","February","March","April","May","June","July","August","September","October","November","December"],
        "monthsShort":["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"],
        "weekdays":["Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"],
        "weekdaysShort":["Sun","Mon","Tue","Wed","Thu","Fri","Sat"],
        "week":{"dow":1},
        "longDateFormat":{"LT":"g:i a","LTS":null,"L":null,"LL":"F j, Y","LLL":"F j, Y g:i a","LLLL":null}
    });
    /* ]]> */
</script>
<script type="text/javascript" >
    /* <![CDATA[ */
    var daterangepicker_vars = {
        "pls_select":"Select both dates:",
        "start_date":"Check-in",
        "end_date":"Check-out",
        "to":"to"
    };
    /* ]]> */
</script>
<script type="text/javascript" src="../public/content/themes/js/daterangepicker-ver=1.0.js" ></script>
<script type="text/javascript" src="../public/content/themes/js/openstreet/places.js" ></script>
<script type="text/javascript" src="../public/content/themes/js/openstreet/algoliasearch.min-ver=1.0.js"></script>
<script type="text/javascript" src="../public/content/themes/js/openstreet/leaflet-ver=1.0.js" ></script>
<script type="text/javascript" src="../public/content/themes/js/openstreet/leaflet.markercluster-ver=1.0.js"></script>
<script type="text/javascript" src="../public/content/themes/js/i18n/datepicker-en-GB-ver=1.0.js" ></script>

<script type="text/javascript" >
    /* <![CDATA[ */
    var control_vars = {
        "searchtext":"SEARCH",
        "searchtext2":"Search here...",
        "path":"",
        "search_room":"Type Bedrooms No.",
        "search_bath":"Type Bathrooms No.",
        "search_min_price":"Type Min. Price",
        "search_max_price":"Type Max. Price",
        "contact_name":"Your Name",
        "contact_email":"Your Email",
        "contact_phone":"Your Phone",
        "contact_comment":"Your Message",
        "zillow_addres":"Your Address",
        "zillow_city":"Your City",
        "zillow_state":"Your State Code (ex CA)",
        "adv_contact_name":"Your Name",
        "adv_email":"Your Email",
        "adv_phone":"Your Phone",
        "adv_comment":"Your Message",
        "adv_search":"Send Message",
        "admin_url":"",
        "login_redirect":"",
        "login_loading":"Sending user info, please wait...",
        "street_view_on":"Street View",
        "street_view_off":"Close Street View",
        "userid":"0",
        "show_adv_search_map_close":"",
        "close_map":"close map",
        "open_map":"open map",
        "fullscreen":"Fullscreen",
        "default":"Default",
        "addprop":"Please wait while we are processing your submission!",
        "deleteconfirm":"Are you sure you wish to delete?",
        "terms_cond":"You must to agree with terms and conditions!",
        "slider_min":"0",
        "slider_max":"550",
        "bookconfirmed":"Booking request sent. Please wait for owner's confirmation!",
        "bookdenied":"The selected period is already booked. Please choose a new one!",
        "to":"to",
        "curency":"\u20ac",
        "where_curency":"before",
        "price_separator":",",
        "datepick_lang":"en-GB",
        "transparent_logo":"",
        "normal_logo":"",
        "setup_weekend_status":"0",
        "mindays":"The selected period is shorter than the minimum required period!",
        "weekdays":"[\"None\",\"Monday\",\"Tuesday\",\"Wednesday\",\"Thursday\",\"Friday\",\"Saturday\",\"Sunday\"]",
        "stopcheckin":"Check-in date is not correct",
        "stopcheckinout":"Check-in\/Check-out dates are not correct",
        "from":"from",
        "separate_users":"yes",
        "captchakey":"",
        "usecaptcha":"no",
        "unavailable_check":"Unavailable\/Only Check Out",
        "unavailable":"Unavailable",
        "submission_curency":"EUR",
        "direct_price":"To be paid",
        "send_invoice":"Send me the invoice",
        "direct_pay":"",
        "direct_title":"Direct payment instructions",
        "direct_thx":"Thank you. Please check your email for payment instructions.",
        "guest_any":"any",
        "my_reservations_url":"",
        "pls_wait":"processing, please wait...",
        "wp_estate_book_down":"0",
        "wp_estate_book_down_fixed_fee":"0",
        "include_expeses":"no",
        "date_format":"dd-mm-yy",
        "stiky_search":"no",
        "geo_radius_measure":"miles",
        "geo_radius_measure_string":"miles",
        "initial_radius":"",
        "min_geo_radius":"",
        "max_geo_radius":"",
        "wp_estate_slider_cycle":"0",
        "stripe_pay":"Pay",
        "stripe_pay_for":"Payment for package",
        "new_tab":"_self",
        "gdpr_terms":"You must agree to GDPR Terms",
        "send_mess":"Send Message",
        "single_guest":"Guest",
        "multiple_guest":"Guests",
        "single_infant":"Infant",
        "multiple_infants":"Infants",
        "single_child":"Child",
        "multiple_child":"Children",
        "guests_max":"Guests Maximum",
        "limit_country":"yes",
        "limit_country_select":"CY",
        "is_rtl":"",
        "bd":"bd",
        "ba":"ba"
    };
    var control_vars_property = {"custom_price":"\"\"","booking_array":"\"\"","default_price":"","mega_details":"\"\"","cleaning_fee_per_day":"0","city_fee_per_day":"0","price_per_guest_from_one":"0","checkin_change_over":"0","checkin_checkout_change_over":"0","min_days_booking":"0","booking_start_hour":"1:00","booking_end_hour":"24:00","rtl_book_hours_calendar":"","extra_price_per_guest":"0","price_per_weekeend":"0"};
    /* ]]> */
</script>
<script type="text/javascript" src="../public/content/themes/js/control-ver=1.0.js"></script>
<script type="text/javascript" src="../public/content/sweet-alert/sweet-alert.min.js"></script>

<script>

    var EDT_FNAME = $("#user_fName_register");
    var EDT_LNAME = $("#user_lName_register");
    var EDT_R_PASSWORD = $("#user_Password_register");

    var EDT_USERNAME = $("#user_login_register");
    var EDT_EMAIL = $("#user_email_register");
    var EDT_PHONE = $("#user_phone_register");
    var EDT_PASSWORD = $("#login_pwd");

    var ERR_FNAME = $("#err_userFname");
    var ERR_LNAME = $("#err_userLname");
    var ERR_R_PASSWORD = $("#err_userPass");
    var ERR_USERNAME = $("#err_userName");
    var ERR_EMAIL = $("#err_email");
    var ERR_PHONE = $("#err_phone");
    var ERR_EMT = $("#login_message_area");

    var USER_KEY = $("#login-token-key");
    var BTN_LOADER = $("#btn-loading");
    var BTN_SUBMIT = $("#wp-submit-register");
    var BTN_LOGIN = $("#wp-login-but");
    var CHECK_T_M = $("#user_terms_register_sh");

    function makeNewUser(){
        if (EDT_FNAME.val() === "" || EDT_LNAME.val() === "" || EDT_R_PASSWORD.val() === "" || EDT_USERNAME.val() === "" || EDT_EMAIL.val() === "" || EDT_PHONE.val() === "" ) {
            if (EDT_FNAME.val() === ""){ERR_FNAME.show()}
            if (EDT_LNAME.val() === ""){ERR_LNAME.show()}
            if (EDT_R_PASSWORD.val() === ""){ERR_R_PASSWORD.show()}
            if (EDT_USERNAME.val() === ""){ERR_USERNAME.show()}
            if (EDT_EMAIL.val() === ""){ERR_EMAIL.show()}
            if (EDT_PHONE.val() === ""){ERR_PHONE.show()}
        }else{
            if (CHECK_T_M.is(':checked')) {
                if (validateEmail(EDT_EMAIL.val())) {
                    BTN_LOADER.show();
                    BTN_SUBMIT.hide();
                    $.ajax({
                        type: "POST",
                        url: "../app/Controllers/add_new_members.php",
                        data: {
                            edt_fName: EDT_FNAME.val(),
                            edt_lName: EDT_LNAME.val(),
                            edt_Password: EDT_R_PASSWORD.val(),
                            edt_username: EDT_USERNAME.val(),
                            edt_email: EDT_EMAIL.val(),
                            edt_phone: EDT_PHONE.val(),
                            user_key: USER_KEY.val()
                        },
                        timeout: 100000,
                        error: function (jqXHR) {
                            console.log(jqXHR);
                            Swal.fire({
                                text: "Server Time Out",
                                icon: "warning",
                                buttonsStyling: !1,
                                confirmButtonText: "Ok, got it!",
                                customClass: {confirmButton: "btn btn-primary"}
                            }).then((function (e) {
                                if (e.isConfirmed) {
                                    BTN_LOADER.hide();
                                    BTN_SUBMIT.show();
                                }
                            }))
                        },
                        success: function (html) {
                            console.log(html);
                            if (html === "-1") {
                                Swal.fire({
                                    text: "You have successfully created your account with RentDirectGh. Kindly check your mail for your login details",
                                    icon: "success",
                                    buttonsStyling: !1,
                                    confirmButtonText: "Ok, got it!",
                                    customClass: {confirmButton: "btn btn-primary"}
                                }).then((function (e) {
                                    if (e.isConfirmed) {
                                        window.location.replace("login");
                                    }
                                }));
                            } else if (html === "911") {
                                Swal.fire({
                                    text: "Your username already exists!",
                                    icon: "warning",
                                    buttonsStyling: !1,
                                    confirmButtonText: "Ok, got it!",
                                    customClass: {confirmButton: "btn btn-warning"}
                                }).then((function (e) {
                                    if (e.isConfirmed) {
                                        BTN_LOADER.hide();
                                        BTN_SUBMIT.show();
                                    }
                                }))
                            } else if (html === "300") {
                                Swal.fire({
                                    text: "Your email already exists!",
                                    icon: "warning",
                                    buttonsStyling: !1,
                                    confirmButtonText: "Ok, got it!",
                                    customClass: {confirmButton: "btn btn-warning"}
                                }).then((function (e) {
                                    if (e.isConfirmed) {
                                        BTN_LOADER.hide();
                                        BTN_SUBMIT.show();
                                    }
                                }))
                            } else if (html === "600") {
                                Swal.fire({
                                    text: "Server Token Time Out, Try again!",
                                    icon: "warning",
                                    buttonsStyling: !1,
                                    confirmButtonText: "Ok, got it!",
                                    customClass: {confirmButton: "btn btn-warning"}
                                }).then((function (e) {
                                    if (e.isConfirmed) {
                                        BTN_LOADER.hide();
                                        BTN_SUBMIT.show();
                                    }
                                }))
                            }else {
                                Swal.fire({
                                    text: "Unknow error, Try again!",
                                    icon: "warning",
                                    buttonsStyling: !1,
                                    confirmButtonText: "Ok, got it!",
                                    customClass: {confirmButton: "btn btn-warning"}
                                }).then((function (e) {
                                    if (e.isConfirmed) {
                                        BTN_LOADER.hide();
                                        BTN_SUBMIT.show();
                                    }
                                }))
                            }
                        }
                    });
                }else{
                    Swal.fire({
                        text: "Please enter a valid email address",
                        icon: "error",
                        buttonsStyling: !1,
                        confirmButtonText: "Ok, got it!",
                        customClass: {confirmButton: "btn btn-danger"}
                    }).then((function (e) {
                        if (e.isConfirmed) {
                            BTN_LOADER.hide();
                            BTN_SUBMIT.show();
                        }
                    }))
                }
            } else {
                Swal.fire({
                    text: "Please check the agree terms & conditions to continue. ",
                    icon: "error",
                    buttonsStyling: !1,
                    confirmButtonText: "Ok, got it!",
                    customClass: {confirmButton: "btn btn-danger"}
                }).then((function (e) {
                    if (e.isConfirmed) {
                        BTN_LOADER.hide();
                        BTN_SUBMIT.show();
                    }
                }))
            }
        }

    };
    function doUserLogin(){
        if (EDT_USERNAME.val() === "" || EDT_PASSWORD.val() === "" ) {
            if (EDT_USERNAME.val() === ""){ERR_EMT.show()}
            if (EDT_PASSWORD.val() === ""){ERR_EMT.show()}
        }else{
            BTN_LOADER.show();
            BTN_LOGIN.hide();
            $.ajax({
                type: "POST",
                url: "../app/Controllers/user_login.php",
                data: {
                    edt_username: EDT_USERNAME.val(),
                    edt_user_pass: EDT_PASSWORD.val(),
                    user_key: USER_KEY.val()
                },
                timeout: 100000,
                error: function (jqXHR) {
                    console.log(jqXHR);
                    Swal.fire({
                        text: "Server Time Out",
                        icon: "warning",
                        buttonsStyling: !1,
                        confirmButtonText: "Ok, got it!",
                        customClass: {confirmButton: "btn btn-primary"}
                    }).then((function (e) {
                        if (e.isConfirmed) {
                            BTN_LOADER.hide();
                            BTN_LOGIN.show();
                        }
                    }))
                },
                success: function (html) {
                    console.log(html);
                    if (html === "-1") {
                        window.location.replace("account");
                    } else if (html === "911") {
                        Swal.fire({
                            text: "Your username or password is invalid",
                            icon: "warning",
                            buttonsStyling: !1,
                            confirmButtonText: "Ok, got it!",
                            customClass: {confirmButton: "btn btn-warning"}
                        }).then((function (e) {
                            if (e.isConfirmed) {
                                BTN_LOADER.hide();
                                BTN_LOGIN.show();
                            }
                        }))
                    } else if (html === "600") {
                        Swal.fire({
                            text: "Server Token Time Out, Try again!",
                            icon: "warning",
                            buttonsStyling: !1,
                            confirmButtonText: "Ok, got it!",
                            customClass: {confirmButton: "btn btn-warning"}
                        }).then((function (e) {
                            if (e.isConfirmed) {
                                BTN_LOADER.hide();
                                BTN_LOGIN.show();
                            }
                        }))
                    }else {
                        Swal.fire({
                            text: "Unknow error, Try again!",
                            icon: "warning",
                            buttonsStyling: !1,
                            confirmButtonText: "Ok, got it!",
                            customClass: {confirmButton: "btn btn-warning"}
                        }).then((function (e) {
                            if (e.isConfirmed) {
                                BTN_LOADER.hide();
                                BTN_LOGIN.show();
                            }
                        }))
                    }
                }
            });
        }

    };

    EDT_PHONE.on('input', function() {
        this.value = this.value.replace(/\D/g, '');
    });
    function onCheckUserField(){
        if (EDT_USERNAME.val().length > 0){
            ERR_USERNAME.hide();
            ERR_EMT.hide();
        }
    }
    function onCheckPassField(){
        if (EDT_PASSWORD.val().length > 0){
            ERR_EMT.hide();
        }
    }
    function onCheckEmail(){
        if (EDT_EMAIL.val().length > 0){
            ERR_EMAIL.hide();
        }
    }
    function onCheckPhone(){
        if (EDT_PHONE.val().length > 0){
            ERR_PHONE.hide();
        }
    }
    function validateEmail(edt_email) {
        const email = edt_email.trim();
        const pattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (pattern.test(email)) {
         return true;
        } else {
           return false;
        }
    }

</script>