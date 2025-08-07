<?php global $userData ?>

<div id="cropModal">
    <div class="modal-content">
        <h4>Crop Image</h4>
        <img id="crop-image-preview">
        <div>
            <button id="crop-btn">Crop</button>
            <button onclick="closeCropModal()">Cancel</button>
        </div>
    </div>
</div>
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


<script type="text/javascript" src="../public/content/plugins/elementor/assets/js/accordion.bundle.min.js" ></script>
<script type="text/javascript" src="../public/content/plugins/elementor/assets/js/frontend-modules.min-ver=3.28.4.js" ></script>
<script type="text/javascript" id="elementor-frontend-js-before">
    /* <![CDATA[ */
    var elementorFrontendConfig = {"environmentMode":{"edit":false,"wpPreview":false,"isScriptDebug":false},"i18n":{"shareOnFacebook":"Share on Facebook","shareOnTwitter":"Share on Twitter","pinIt":"Pin it","download":"Download","downloadImage":"Download image","fullscreen":"Fullscreen","zoom":"Zoom","share":"Share","playVideo":"Play Video","previous":"Previous","next":"Next","close":"Close","a11yCarouselPrevSlideMessage":"Previous slide","a11yCarouselNextSlideMessage":"Next slide","a11yCarouselFirstSlideMessage":"This is the first slide","a11yCarouselLastSlideMessage":"This is the last slide","a11yCarouselPaginationBulletMessage":"Go to slide"},"is_rtl":false,"breakpoints":{"xs":0,"sm":480,"md":768,"lg":1025,"xl":1440,"xxl":1600},"responsive":{"breakpoints":{"mobile":{"label":"Mobile Portrait","value":767,"default_value":767,"direction":"max","is_enabled":true},"mobile_extra":{"label":"Mobile Landscape","value":880,"default_value":880,"direction":"max","is_enabled":false},"tablet":{"label":"Tablet Portrait","value":1024,"default_value":1024,"direction":"max","is_enabled":true},"tablet_extra":{"label":"Tablet Landscape","value":1200,"default_value":1200,"direction":"max","is_enabled":false},"laptop":{"label":"Laptop","value":1366,"default_value":1366,"direction":"max","is_enabled":false},"widescreen":{"label":"Widescreen","value":2400,"default_value":2400,"direction":"min","is_enabled":false}},"hasCustomBreakpoints":false},"version":"3.28.4","is_static":false,"experimentalFeatures":{"additional_custom_breakpoints":true,"e_local_google_fonts":true,"editor_v2":true,"home_screen":true},"urls":{"assets":"https:\/\/paphos.wprentals.org\/wp-content\/plugins\/elementor\/assets\/","ajaxurl":"https:\/\/paphos.wprentals.org\/wp-admin\/admin-ajax.php","uploadUrl":"https:\/\/paphos.wprentals.org\/wp-content\/uploads"},"nonces":{"floatingButtonsClickTracking":"f3470c0ef9"},"swiperClass":"swiper","settings":{"page":[],"editorPreferences":[]},"kit":{"active_breakpoints":["viewport_mobile","viewport_tablet"],"global_image_lightbox":"yes","lightbox_enable_counter":"yes","lightbox_enable_fullscreen":"yes","lightbox_enable_zoom":"yes","lightbox_enable_share":"yes","lightbox_title_src":"title","lightbox_description_src":"description"},"post":{"id":37342,"title":"About%20%E2%80%93%20Demo%20WpRentals%20Booking%20Accommodation%20WordPress%20Theme","excerpt":"","featuredImage":false}};
    /* ]]> */
</script>
<script type="text/javascript" src="../public/content/plugins/elementor/assets/js/frontend.min-ver=3.28.4.js" ></script>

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

<script type="text/javascript" src="../public/content/themes/js/dashboard-control-ver=1.0.js" ></script>
<script type="text/javascript">
    /* <![CDATA[ */
    var dashboard_vars = {"deleting":"deleting...","searchtext2":"Search here...","currency_symbol":"EUR","where_currency_symbol":"before","book_down":"0","book_down_fixed_fee":"0","discount":"Discount","delete_inv":"Delete Invoice","issue_inv":"Invoice Issued","confirmed":"Confirmed","issue_inv1":"Issue invoice","sending":"sending...","send_reply":"Send Reply","plsfill":"Please fill in all the fields","datesb":"Dates are already booked. Please check the calendar for free days!","datepast":"You cannot select a date in the past! ","bookingstart":"Start date cannot be greater than end date !","selectprop":"Please select a property !","err_title":"Please submit a title !","err_category":"Please pick a category !","err_type":"Please pick a typr !","err_guest":"Please select the guest no !","err_city":"Please pick a city !","doublebook":"This period is already booked","deleted_feed":"Delete imported dates","sent":"done","service_fee_fixed_fee":"0","service_fee":"0","single_fee":"Single Fee","per_hdnight":"Per H\/Day\/Night","per_guest":"Per Guest","reserved":"reserved","checkout_url":"","delete_mess":"Are you sure you want to delete this?","bed_types":["King Bed","Queen Bed","Double","Single","Couch"],"bed_types_names":{"King Bed":"King Bed","Queen Bed":"Queen Bed","Double":"Double","Single":"Single","Couch":"Couch"},"bedroom":"Bedroom","cancel_mess":"Are you sure you want to cancel?","processing":"processing..","view_details":"View Details","invoice_created":"Invoice Created - Check & Pay","invoice_pay":"Pay Invoice in Full","invoice_issue":"Issue invoice","trip_details":"Trip Details","openclose":"open\/close"};
    /* ]]> */
</script>

<script type="text/javascript" src="../public/content/sweet-alert/sweet-alert.min.js"></script>

<script>
<?php if ($userData->first_name == "0" && $userData->last_name == "0" && $userData->ghanaCardNo == "0"){ ?>

    Swal.fire({
    text: "Welcome <?php echo $userData->user_name ?? null ?>, Thank you for choosing Rant Direct GH, Kindly complete your profile to activate your account.",
    icon: "info",
    buttonsStyling: !1,
    confirmButtonText: "Ok, got it!",
    customClass: {confirmButton: "btn btn-primary"}
    }).then((function (e) {
    if (e.isConfirmed) {

    }
    }))

<?php }else if ($userData->otp != "Active"){ ?>

    Swal.fire({
    title: "OTP Required",
    input: "text",
    inputAttributes: {
        autocapitalize: "off"
    },
    showCancelButton: false,
    confirmButtonText: "Submit",
    showLoaderOnConfirm: true,
    allowOutsideClick: () => false,
    preConfirm: (login) => {
        return $.ajax({
            type: "POST",
            url: "../app/Controllers/user_otp.php",
            data: {
                edt_otp: login
            },
            timeout: 10000,
        }).then((response) => {
            console.log(response);

            if (response === "-2") {
                throw new Error("User Auth Error!");
            }

            // You can return something for next .then() chain if needed
            return response;

        }).catch((error) => {
            Swal.showValidationMessage(
                `Request failed: ${error}`
            );
        });
    }
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                text: "OTP Verified Successfully!",
                icon: "success",
                confirmButtonText: "Continue",
                customClass: { confirmButton: "btn btn-success" }
            }).then(() => {
                window.location.reload();
            });
        }
    });

<?php }?>
</script>
<script>

    var EDT_FNAME = $("#firstname");
    var EDT_LNAME = $("#secondname");
    var EDT_PHONE = $("#userphone");
    var EDT_IDCARD = $("#live_in");
    var EDT_ID_TYPE = $("#id_type");
    var BTN_LOADING = $("#update_loading");
    var BTN_UPDATE = $("#update_profile");

    var EDT_IMG = $("#cropped-image-base64");
    var ERR_PHOTO = $("#err_idPhoto");
    var ERR_FNAME = $("#err_fName");
    var ERR_LNAME = $("#err_lName");
    var ERR_IDNO = $("#err_cardNo");
    var ERR_ID_TYP = $("#err_idTYP");

    var EDT_OLD_PASS = $("#oldpass");
    var EDT_NEW_PASS = $("#newpass");
    var EDT_CONFIRM = $("#renewpass");
    var BTN_UPDATE_PASS = $("#change_pass");


    function update_profile(){
        if (EDT_FNAME.val() === "0" || EDT_LNAME.val() === "0" || EDT_IDCARD.val() === "0" || EDT_ID_TYPE.val() === "" ) {
            if (EDT_FNAME.val() === "0"){ERR_FNAME.show()}
            if (EDT_LNAME.val() === "0"){ERR_LNAME.show()}
            if (EDT_IDCARD.val() === "0"){ERR_IDNO.show()}
            if (EDT_ID_TYPE.val() === ""){ERR_ID_TYP.show()}
        }else{
            BTN_LOADING.show();
            BTN_UPDATE.hide();
            $.ajax({
                type: "POST",
                url: "../app/Controllers/update_client_data.php",
                data: {
                    edt_fName: EDT_FNAME.val(),
                    edt_lName: EDT_LNAME.val(),
                    edt_id_typ: EDT_ID_TYPE.val(),
                    edt_idCardNo: EDT_IDCARD.val()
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
                            BTN_LOADING.hide();
                            BTN_UPDATE.show();
                        }
                    }))
                },
                success: function (html) {
                    console.log(html);
                    if (html === "-1") {
                        Swal.fire({
                            text: "Profile Updated successful",
                            icon: "success",
                            buttonsStyling: !1,
                            confirmButtonText: "Ok, got it!",
                            customClass: {confirmButton: "btn btn-success"}
                        }).then((function (e) {
                            if (e.isConfirmed) {
                                window.location.reload();
                            }
                        }))
                    } else if (html === "911") {
                        Swal.fire({
                            text: "User Auth Error!",
                            icon: "warning",
                            buttonsStyling: !1,
                            confirmButtonText: "Ok, got it!",
                            customClass: {confirmButton: "btn btn-warning"}
                        }).then((function (e) {
                            if (e.isConfirmed) {
                                BTN_LOADING.hide();
                                BTN_UPDATE.show();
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
                                BTN_LOADING.hide();
                                BTN_UPDATE.show();
                            }
                        }))
                    }
                }
            });
        }
    }
    function update_password(){
        BTN_UPDATE_PASS.hide();
        if (EDT_OLD_PASS.val() === "" || EDT_NEW_PASS.val() === "" || EDT_CONFIRM.val() === "") {
            Swal.fire({
                text: "Sorry All Fields are required!",
                icon: "warning",
                buttonsStyling: !1,
                confirmButtonText: "Ok, got it!",
                customClass: {confirmButton: "btn btn-primary"}
            }).then((function (e) {
                if (e.isConfirmed) {
                    BTN_UPDATE_PASS.show();
                }
            }))
        }else{
            if (EDT_NEW_PASS.val() === EDT_CONFIRM.val()){
                $.ajax({
                    type: "POST",
                    url: "../app/Controllers/update_client_password.php",
                    data: {
                        new_pass: EDT_NEW_PASS.val(),
                        old_pass: EDT_OLD_PASS.val()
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
                                EDT_OLD_PASS.val("");
                                EDT_NEW_PASS.val("");
                                EDT_CONFIRM.val("");
                                BTN_UPDATE_PASS.show();
                            }
                        }))
                    },
                    success: function (html) {
                        console.log(html);
                        if (html === "-1") {
                            Swal.fire({
                                text: "Password Updated Successful",
                                icon: "success",
                                buttonsStyling: !1,
                                confirmButtonText: "Ok, got it!",
                                customClass: {confirmButton: "btn btn-success"}
                            }).then((function (e) {
                                if (e.isConfirmed) {
                                    EDT_OLD_PASS.val("");
                                    EDT_NEW_PASS.val("");
                                    EDT_CONFIRM.val("");
                                    window.location.replace('?my_rentals=my_profile');
                                }
                            }))
                        } else if (html === "761") {
                            Swal.fire({
                                text: "Old Password Invalid",
                                icon: "warning",
                                buttonsStyling: !1,
                                confirmButtonText: "Ok, got it!",
                                customClass: {confirmButton: "btn btn-warning"}
                            }).then((function (e) {
                                if (e.isConfirmed) {
                                    EDT_OLD_PASS.val("");
                                    EDT_NEW_PASS.val("");
                                    EDT_CONFIRM.val("");
                                    BTN_UPDATE_PASS.show();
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
                                    EDT_OLD_PASS.val("");
                                    EDT_NEW_PASS.val("");
                                    EDT_CONFIRM.val("");
                                    BTN_UPDATE_PASS.show();
                                }
                            }))
                        }
                    }
                });
            }else{
                Swal.fire({
                    text: "Sorry Your Password does not match.",
                    icon: "warning",
                    buttonsStyling: !1,
                    confirmButtonText: "Ok, got it!",
                    customClass: {confirmButton: "btn btn-primary"}
                }).then((function (e) {
                    if (e.isConfirmed) {
                        BTN_UPDATE_PASS.show();
                    }
                }))
            }

        }
    }
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
<script>
    let cropper;
    let currentTarget = '';
    let croppedBlob = null;

    function selectImage(targetId) {
        currentTarget = targetId;
        const input = document.createElement('input');
        input.type = 'file';
        input.accept = 'image/*';

        input.onchange = e => {
            const file = e.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = () => {
                const previewImg = document.getElementById('crop-image-preview');

                // Clean up previous cropper
                if (cropper) {
                    cropper.destroy();
                    cropper = null;
                }

                // Load new image and wait for it to render before creating cropper
                previewImg.onload = () => {
                    // Now image is fully loaded — create Cropper
                    cropper = new Cropper(previewImg, {
                        aspectRatio: 0,
                        viewMode: 2
                    });
                    document.getElementById('cropModal').style.display = 'flex';
                };

                previewImg.src = reader.result;
            };
            reader.readAsDataURL(file);
        };

        input.click();
    }

    function closeCropModal() {
        if (cropper) cropper.destroy();
        cropper = null;
        document.getElementById('cropModal').style.display = 'none';
    }

    document.getElementById('crop-btn').addEventListener('click', () => {
        if (!cropper) return;

        cropper.getCroppedCanvas().toBlob(blob => {
            croppedBlob = blob;
            const url = URL.createObjectURL(blob);
            document.getElementById(currentTarget).src = url;
            closeCropModal();
        }, 'image/jpeg');
    });

    // Trigger image selection
    document.getElementById('profile-image').addEventListener('click', () => selectImage('profile-image'));
    document.getElementById('id_card_front').addEventListener('click', () => selectImage('id_card_front'));
    document.getElementById('id_card_back').addEventListener('click', () => selectImage('id_card_back'));

    // Upload handlers
    document.getElementById('aaiu-uploader').addEventListener('click', () => uploadImage('profile-image', '../app/Controllers/update_photo.php'));
    document.getElementById('front-card-uploader').addEventListener('click', () => uploadImage('id_card_front', '../app/Controllers/update_photo.php'));
    document.getElementById('back-card-uploader').addEventListener('click', () => uploadImage('id_card_back', '../app/Controllers/update_photo.php'));

    function uploadImage(targetId, endpoint) {
        if (!croppedBlob || currentTarget !== targetId) {
            alert("Please crop an image before uploading.");
            return;
        }

        // 🔻 Hide all upload buttons and optionally show a loader
        const uploadButtons = document.querySelectorAll('.upload-btn');
        uploadButtons.forEach(btn => {
            btn.disabled = true;
            btn.style.display = 'none';
        });

        // Optional: show loading text
        const loadingMsg = document.createElement('p');
        loadingMsg.id = 'upload-loading-msg';
        loadingMsg.innerText = 'Uploading... please wait';
        document.body.appendChild(loadingMsg);

        const formData = new FormData();
        formData.append("image", croppedBlob, `${targetId}.jpg`);
        formData.append("target", targetId);

        fetch(endpoint, {
            method: "POST",
            body: formData
        })
            .then(res => res.text())
            .then(data => {
                console.log(data);
                if (confirm("Upload successful")) {
                    window.location.reload();
                }
            })
            .catch(err => {
                alert("Upload failed.");
                console.error(err);
            });
    }
</script>

