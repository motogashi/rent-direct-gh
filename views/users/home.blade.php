<?php
global $theme;
?>

<div class="">
    <div id="google_map_prop_list_wrapper" class="google_map_prop_list half_header_type1">
        <div id="gmap-control-list">
            <span id="gmapzoomplus"></span>
            <span id="gmapzoomminus"></span>
            <span id="geolocation-button"></span>
            <span id="gmap-full"></span>
            <span id="gmap-prev"></span>
            <span id="gmap-next"></span>
        </div>

        <div id="google_map_prop_list">
            <div id="gmap-loading">Loading Maps
                <div class="spinner map_loader" id="listing_loader_maps">
                    <div class="double-bounce1"></div>
                    <div class="double-bounce2"></div>
                </div>
            </div>
        </div>

        <div class="search_wrapper  advpos_map search_wr_oldtype    with_search_form_float " id="search_wrapper" data-postid="356">
            <div class="adv-1-wrapper"></div>
            <div class="adv-search-1 adv_lower_class  356 advanced_search_form_wrapper" data-postid="356">
                <form role="search" method="post" action="#">
                    <div class=" col-md-4 Where_do_you_want_to_go_? map_icon ">
                        <input type="text" autocomplete="off" id="search_location_autoFilter" class="form-control" name="search_location" placeholder="Enter your location" value="">
                        <script type="text/javascript">
                            //<![CDATA[
                            jQuery(document).ready(function () {
                                var availableTags = [
                                    <?php $theme->getLocationList()?>
                                    <?php $theme->getCitiesList()?>
                                    <?php $theme->getSuburbList()?>
                                ];
                                var inputId = "search_location_autoFilter";
                                wprentalsInitializeAutocomplete(availableTags, inputId);
                            });
                            //]]>
                        </script>
                    </div>
                    <div class=" col-md-4 guest types_icon ">
                        <div class="dropdown custom_icon_class  form-control ">
                            <div data-toggle="dropdown" id="property_type_toggle" class=" filter_menu_trigger  "   data-value="">Apartment Type
                                <span class="caret  caret_filter "></span>
                            </div>
                            <input type="hidden" name="property_type" id="property_type" value="">
                            <ul  class="dropdown-menu filter_menu" role="menu" aria-labelledby="property_type_toggle">
                                <?php $theme->getPropertyTyp()?>
                            </ul>
                        </div>
                    </div>

                    <div class=" col-md-2 Check-In bedrooms_icon  ">
                        <div class="dropdown custom_icon_class  form-control ">
                            <div data-toggle="dropdown" id="property_bedrooms_toogle" class=" filter_menu_trigger  "   data-value="">No. Rooms
                                <span class="caret  caret_filter "></span>
                            </div>
                            <input type="hidden" name="property_bedrooms" id="property_bedrooms" value="">
                            <ul  class="dropdown-menu filter_menu" role="menu" aria-labelledby="property_bedrooms_toogle">
                                <li data-value="1"  value="1">1</li>
                                <li data-value="2"  value="2">2</li>
                                <li data-value="3"  value="3">3</li>
                                <li data-value="4"  value="4">4</li>
                                <li data-value="5"  value="5">5</li>
                                <li data-value="6"  value="6">6</li>
                            </ul>
                        </div>
                    </div>


                    <div class="col-md-2">
                        <input name="submit" type="submit" class="advanced_search_submit_button " value="Search">
                    </div>
                </form>

            </div>
        </div>


    </div>


</div>
