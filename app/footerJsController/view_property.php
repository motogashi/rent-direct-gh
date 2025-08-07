<?php global $listData?>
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
<script type="text/javascript" >
    /* <![CDATA[ */
    var ajaxcalls_vars = {
        "contact_name": "Your Name",
        "contact_email": "Your Email",
        "contact_phone": "Your Phone",
        "contact_comment": "Your Message",
        "adv_contact_name": "Your Name",
        "adv_email": "Your Email",
        "adv_phone": "Your Phone",
        "adv_comment": "Your Message",
        "adv_search": "Send Message",
        "admin_url": "https:\/\/paphos.wprentals.org\/wp-admin\/",
        "login_redirect": "https:\/\/paphos.wprentals.org\/my-profile\/",
        "login_loading": "Sending user info, please wait...",
        "userid": "0",
        "prop_featured": "Property is featured",
        "no_prop_featured": "You have used all the \"Featured\" listings in your package.",
        "favorite": "Favorite<i class=\"fas fa-heart\"><\/i>",
        "add_favorite": "Add to Favorites",
        "remove_favorite": "remove from favorites",
        "add_favorite_unit": "add to favorites",
        "saving": "saving..",
        "sending": "sending message..",
        "reserve": "Reserve Period",
        "paypal": "Connecting to Paypal! Please wait...",
        "stripecancel": "subscription will be cancelled at the end of the current period",
        "max_month_no": "12",
        "processing": "processing..",
        "home": "https:\/\/paphos.wprentals.org",
        "delete_account": "Confirm your ACCOUNT DELETION request! Clicking the button below will result your account data will be deleted. This means you will no longer be able to login to your account and access your account information: My Profile, My Reservations, My bookings, Invoices. This operation CAN NOT BE REVERSED!",
        "adv_search_what_half": ["Location", "check_in", "check_out", "guest_no", "property_bedrooms", "property_bathrooms", "property_price"],
        "adv_search_how_half": ["like", "date bigger", "date smaller", "greater", "greater", "greater", "greater"],
        "adv_search_type": "oldtype",
        "redirect_users": "no",
        "redirect_custom_link": "",
        "use_gdpr": "no",
        "gdpr_terms": "You must agree to GDPR Terms",
        "send_mess": "Send Message"
    };
    /* ]]> */
</script>
<script type="text/javascript" src="../public/content/themes/js/ajaxcalls-ver=1.0.js" ></script>
<script type="text/javascript" >
    /* <![CDATA[ */
    var mapbase_vars = {
        "wprentals_map_type":"2",
        "wprentals_places_type":"3",
        "wp_estate_mapbox_api_key":"",
        "wp_estate_algolia_app_id":"",
        "wp_estate_algolia_api_key":""
    };
    /* ]]> */
</script>
<script type="text/javascript" >
    /* <![CDATA[ */
    var control_vars = {
        "searchtext":"SEARCH",
        "searchtext2":"Search here...",
        "path":"https:\/\/paphos.wprentals.org\/wp-content\/themes\/wprentals",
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
        "admin_url":"https:\/\/paphos.wprentals.org\/wp-admin\/",
        "login_redirect":"https:\/\/paphos.wprentals.org\/my-profile\/",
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
        "transparent_logo":"https:\/\/paphos.wprentals.org\/wp-content\/uploads\/2023\/05\/paphos-white.png",
        "normal_logo":"https:\/\/paphos.wprentals.org\/wp-content\/uploads\/2023\/05\/paphos-dark.png",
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
        "direct_pay":"Payment info: WP RENTALS Inc.  NY99BONW5558887777 \r\n\r\nInclude Invoice number in payment details. \r\n\r\nThank you.",
        "direct_title":"Direct payment instructions",
        "direct_thx":"Thank you. Please check your email for payment instructions.",
        "guest_any":"any",
        "my_reservations_url":"https:\/\/paphos.wprentals.org\/my-reservations-2-2\/",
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
<script type="text/javascript" src="../public/content/themes/js/jquery.fancybox.pack-ver=1.0.js"></script>
<script type="text/javascript" id="wpestate_ajaxcalls_add-js-extra">
    /* <![CDATA[ */
    var ajaxcalls_add_vars = {
        "admin_url":"https:\/\/paphos.wprentals.org\/wp-admin\/",
        "tranport_custom_array":"[\"check-in-hour\",\"check-out-hour\",\"late-check-in\",\"optional-services\",\"outdoor-facilities\",\"extra-people\",\"cancellation\"]",
        "wpestate_autocomplete":"no",
        "mandatory_fields":["prop_category_submit","prop_action_category_submit","property_city_front","property_price"],
        "mandatory_fields_label":{
            "title":"Title",
            "prop_category_submit":"Main Category",
            "prop_action_category_submit":"Second Category",
            "property_city_front":"Property\/Item City",
            "property_area_front":"Property\/Item Area",
            "property_description":"Description"
            ,"property_affiliate":"Affiliate link",
            "property_price":"Listing Price",
            "property_taxes":"Listing Taxes",
            "property_price_per_week":"Listing Price per day for 7 or more booked days",
            "property_price_per_month":"Listing Price per day for 30 or more booked days",
            "price_per_weekeend":"Listing Price per weekend",
            "cleaning_fee":"Cleaning Fee",
            "city_fee":"City Fee",
            "min_days_booking":"Minimum Days",
            "security_deposit":"Security Deposit",
            "early_bird_percent":"Early Bird Discount",
            "extra_price_per_guest":"Extra Price per Guest",
            "checkin_change_over":"Start check-in on ",
            "checkin_checkout_change_over":"Start\/End check-in on ",
            "extra_options":"Extra Booking options",
            "custom_prices":"Custom Price",
            "attachid":"Property Media",
            "embed_video_id":"Embed Video Id",
            "embed_video_type":"Embed Video Type",
            "virtual_tour":"Virtual Tour",
            "property_size":"property Size",
            "property_rooms":"Property Rooms",
            "property_bedrooms":"Property Bedrooms",
            "property_bathrooms":"Property Bathrooms",
            "cancellation_policy":"Cancellation Policy",
            "smoking_allowed":"Smoking Allowed",
            "pets_allowed":"Pets Allowed",
            "party_allowed":"Party Allowed",
            "children_allowed":"Children Allowed",
            "other_rules":"Other Rules",
            "property_address":"Property Address",
            "property_zip":"Property Zip",
            "property_county":"Property County",
            "property_state":"Property State",
            "property_latitude":"Property Latitude",
            "property_longitude":"Property Longitude",
            "google_camera_angle":"Google Camera Angle",
            "max_extra_guest_no":"Maximum Extra guests above capacity",
            "check-in-hour":"Check-in hour",
            "check-out-hour":"Check-Out hour",
            "late-check-in":"Late Check-in",
            "optional-services":"Optional services",
            "outdoor-facilities":"Outdoor facilities",
            "extra-people":"Extra People",
            "cancellation":"Cancellation",
            "air-conditioner":"Air Conditioner",
            "amenities":"Amenities",
            "bed-and-bath":"Bed and bath",
            "breakfast":"Breakfast",
            "dishwasher":"Dishwasher",
            "elevator-in-building":"Elevator in Building",
            "essentials":"Essentials",
            "facilities":"Facilities",
            "family-kid-friendly":"Family\/Kid Friendly",
            "fax":"Fax",
            "free-parking-on-premises":"Free Parking on Premises",
            "garden-or-backyard":"Garden or backyard",
            "gym":"Gym",
            "hair-dryer":"Hair dryer",
            "scanner-printer":"Hangers",
            "heating":"Heating",
            "hot-tub":"Hot Tub",
            "internet":"Internet",
            "kitchen":"Kitchen",
            "non-smoking":"Non Smoking",
            "paddle-board":"Paddle Board",
            "pets-allowed":"Pets Allowed",
            "phone-booth-lines":"Phone (booth\/lines)",
            "pool":"Pool",
            "satellite-channels":"Satellite channels",
            "smoke-detector":"Smoke Detector",
            "smoke-detectors":"Smoke Detectors",
            "smoking-allowed":"Smoking Allowed",
            "snorkeling":"Snorkeling",
            "suitable-for-events":"Suitable for Events",
            "tv":"TV",
            "washer":"Washer",
            "wheelchair-accessible":"Wheelchair Accessible",
            "wireless-internet":"Wireless Internet"
        },
        "pls_fill":"Please complete these fields",
        "submit_redirect":"",
        "limit_country":"yes",
        "limit_country_select":"CY"
    };
    /* ]]> */
</script>
<script type="text/javascript" src="../public/content/themes/js/ajaxcalls_add-ver=1.0.js"></script>
<script type="text/javascript" id="wpestate_property-js-extra">
    /* <![CDATA[ */
    var property_vars = {
        "plsfill":"Please fill all the forms!","sending":"Sending Request...",
        "logged_in":"no",
        "notlog":"You need to log in order to book a listing!",
        "viewless":"View less",
        "viewmore":"View more",
        "nostart":"Check-in date cannot be bigger than Check-out date",
        "noguest":"Please select the number of guests",
        "guestoverload":"The number of guests is greater than the property capacity - ",
        "guests":"guests",
        "early_discount":"0",
        "rental_type":"0",
        "book_type":"1",
        "reserved":"reserved",
        "use_gdpr":"no",
        "gdpr_terms":"You must agree to GDPR Terms",
        "is_woo":"no",
        "allDayText":"hours",
        "clickandragtext":"click and drag to select the hours",
        "processing":"Processing..",
        "book_now":"Book Now",
        "instant_booking":"Instant Booking",
        "send_mess":"Send Message",
        "children_as_guests":"0",
        "book_terms":"You must agree to Terms & Conditions"
    };
    /* ]]> */
</script>
<script type="text/javascript" src="../public/content/themes/js/property-ver=1.0.js"></script>

<script type="text/javascript" src="../public/content/sweet-alert/sweet-alert.min.js"></script>


<script>

    var BTN_BOOK_VIEW = $("#btn_booking");
    var LOADING = $("#btn_processing");
    var SESSION = "<?php if(isset($_SESSION['active_user'])){echo $_SESSION['active_user'];}else{echo 0;}?>";

    function book_now(){
        if (SESSION === "0"){
            window.location.replace('login');
        }else{
            LOADING.show();
            BTN_BOOK_VIEW.hide();

            Swal.fire({
                text: "You are about to request for viewing booking?",
                icon: "warning",
                buttonsStyling: !1,
                confirmButtonText: "Ok, got it!",
                customClass: {confirmButton: "btn btn-warning"}
            }).then((function (e) {
                if (e.isConfirmed) {
                    $.ajax({
                        type: "POST",
                        url: "../app/Controllers/set_view_booking.php",
                        data: {
                            listing_id: "<?php echo $listData->list_id ?? null ?>"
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
                                    LOADING.hide();
                                    BTN_BOOK_VIEW.show();
                                }
                            }))
                        },
                        success: function (html) {
                            console.log(html);
                            if (html === "-1") {
                                Swal.fire({
                                    text: "View booking Successful",
                                    icon: "success",
                                    buttonsStyling: !1,
                                    confirmButtonText: "Ok, got it!",
                                    customClass: {confirmButton: "btn btn-success"}
                                }).then((function (e) {
                                    if (e.isConfirmed) {
                                        window.location.reload();
                                    }
                                }))
                            } else {
                                Swal.fire({
                                    text: "Unable to process booking try again later!",
                                    icon: "warning",
                                    buttonsStyling: !1,
                                    confirmButtonText: "Ok, got it!",
                                    customClass: {confirmButton: "btn btn-warning"}
                                }).then((function (e) {
                                    if (e.isConfirmed) {
                                        LOADING.hide();
                                        BTN_BOOK_VIEW.show();
                                    }
                                }))
                            }
                        }
                    });
                }
            }))

        }

    }

</script>
