<?php global  $theme?>

<script type="text/javascript" src="../public/includes/js/jquery.min.js" ></script>
<script type="text/javascript" src="../public/includes/js/jquery/ui/core.min-ver=1.13.3.js" ></script>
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
<script type="text/javascript">
    /* <![CDATA[ */
    var mapfunctions_vars = {
        "path":"https:\/\/paphos.wprentals.org\/wp-content\/themes\/wprentals\/\/css\/css-images",
        "pin_images":"{\"entire-home\":\"\",\"private-room\":\"\",\"shared-room\":\"\",\"apartment\":\"\",\"bungalow\":\"\",\"cabin\":\"\",\"condos\":\"\",\"house\":\"\",\"loft\":\"\",\"villa\":\"\",\"apartmententire-home\":\"\",\"bungalowentire-home\":\"\",\"cabinentire-home\":\"\",\"condosentire-home\":\"\",\"houseentire-home\":\"\",\"loftentire-home\":\"\",\"villaentire-home\":\"\",\"apartmentprivate-room\":\"\",\"bungalowprivate-room\":\"\",\"cabinprivate-room\":\"\",\"condosprivate-room\":\"\",\"houseprivate-room\":\"\",\"loftprivate-room\":\"\",\"villaprivate-room\":\"\",\"apartmentshared-room\":\"\",\"bungalowshared-room\":\"\",\"cabinshared-room\":\"\",\"condosshared-room\":\"\",\"houseshared-room\":\"\",\"loftshared-room\":\"\",\"villashared-room\":\"\",\"single_pin\":\"https:\\\/\\\/paphos.wprentals.org\\\/wp-content\\\/themes\\\/wprentals-child\\\/css\\\/css-images\\\/sale.png\",\"cloud_pin\":\"https:\\\/\\\/paphos.wprentals.org\\\/wp-content\\\/uploads\\\/2024\\\/04\\\/cluster-paphos.png\",\"userpin\":\"https:\\\/\\\/paphos.wprentals.org\\\/wp-content\\\/themes\\\/wprentals-child\\\/css\\\/css-images\\\/userpin.png\"}",
        "use_single_image_pin":"no",
        "geolocation_radius":"1000",
        "adv_search":"0",
        "in_text":" in ",
        "zoom_cluster":"15",
        "user_cluster":"yes",
        "open_close_status":"0",
        "open_height":"650",
        "closed_height":"550",
        "generated_pins":"0",
        "geo_no_pos":"The browser couldn't detect your position!",
        "geo_no_brow":"Geolocation is not supported by this browser.",
        "geo_message":"m radius",
        "show_adv_search":"",
        "custom_search":"no",
        "listing_map":"top",
        "slugs":["","check-in","check-out"],
        "hows":["like","date bigger","date smaller"],
        "measure_sys":"m",
        "close_map":"close map",
        "show_g_search_status":"",
        "slider_price":"no",
        "slider_price_position":"0",
        "map_style":"[\r\n    {\r\n        \"featureType\": \"poi\",\r\n        \"elementType\": \"geometry.fill\",\r\n        \"stylers\": [\r\n            {\r\n                \"color\": \"#C5E3BF\"\r\n            }\r\n        ]\r\n    },\r\n    {\r\n        \"featureType\": \"road\",\r\n        \"elementType\": \"geometry\",\r\n        \"stylers\": [\r\n            {\r\n                \"lightness\": 100\r\n            },\r\n            {\r\n                \"visibility\": \"simplified\"\r\n            }\r\n        ]\r\n    },\r\n    {\r\n        \"featureType\": \"road\",\r\n        \"elementType\": \"geometry.fill\",\r\n        \"stylers\": [\r\n            {\r\n                \"color\": \"#D1D1B8\"\r\n            }\r\n        ]\r\n    },\r\n    {\r\n        \"featureType\": \"water\",\r\n        \"elementType\": \"geometry\",\r\n        \"stylers\": [\r\n            {\r\n                \"visibility\": \"on\"\r\n            },\r\n            {\r\n                \"color\": \"#C6E2FF\"\r\n            }\r\n        ]\r\n    },\r\n    {\r\n        \"featureType\": \"water\",\r\n        \"elementType\": \"geometry.fill\",\r\n        \"stylers\": [\r\n            {\r\n                \"color\": \"#50a9f4\"\r\n            }\r\n        ]\r\n    }\r\n]",
        "is_tax":"0",
        "is_property_list":"0",
        "bypass_fit_bounds":"0",
        "useprice":"yes",
        "use_price_pins_full_price":"no",
        "adv_search_type":"oldtype",
        "fields_no":"3",
        "hidden_map":"1"
    };
    /* ]]> */
</script>
<script type="text/javascript" src="../public/content/themes/js/google_js/mapfunctions-ver=1.0.js" ></script>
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
<script type="text/javascript" src="../public/content/themes/js/google_js/maps_base-ver=1.0.js" ></script>
<script type="text/javascript">
    var googlecode_regular_vars,googlecode_regular_vars2;
    /* <![CDATA[ */
    <?php if (isset($_POST['submit'])){
        $city = $_POST['search_location'];
        $apartmentTYP = $_POST['property_type'];
        $roomNumber = $_POST['property_bedrooms'];
        $theme->getDefaultLocation($city,$apartmentTYP,$roomNumber);
        ?>
    $('#search_location_autoFilter').val("<?php echo $city?>");
     <?php }else{
         $theme->getDefaultLocation("","","");
    } ?>
    /* ]]> */
</script>
<script type="text/javascript" src="../public/content/themes/js/google_js/google_map_code-ver=1.0.js"></script>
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