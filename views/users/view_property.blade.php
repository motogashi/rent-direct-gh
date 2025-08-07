<?php global $theme, $conn, $listData;

if(isset($_GET['vm'])) {

    $listData = new ListData($conn, $_GET['vm'] ?? null);
}
?>


<div>
    <div class="row row content-fixed-listing listing_type_5">

        <div class="listing_type_title_wrapper">
            <h1 itemprop="name" class="entry-title entry-prop"><?php echo $listData->title ?? null;?> - <?php if ($listData->category_id == "2"){echo "For Sale";} ?></h1>

            <div itemprop="price" class="listing_main_image_price">
                GHs <?php echo number_format($listData->amount ?? null,2);?>
                <?php  if ($listData->category_id == "2"){echo "";}else{echo "A Month";}?>

            </div>
            <div class="property_ratings">
                <div class="property-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
            </div>
            <div class="listing_main_image_location" itemprop="location" itemscope itemtype="http://schema.org/Place">
                <span><?php echo $listData->area ?? null;?> </span>,
                <span rel="tag">
                    <?php echo $theme->get_data("cities","id='$listData->city_id'","name"); ?>
                </span>
            </div>
        </div>

        <div class="listing_main_image header_masonry panel-body imagebody imagebody_new" id="">
            <div class="property_status_wrapper">
                <?php if ($listData->category_id == "1"){?>
                <div class="property_status status_verified">Rentals</div>
                <?php }else if ($listData->category_id == "2"){?>
                <div class="property_status status_verified">On Sale</div>
                <?php }?>
            </div>

            <div class="col-md-6 image_gallery lightbox_trigger special_border" data-slider-no="1" style="background-image:url('../public/content/uploads/2015/04/<?php echo $theme->get_data("listingPhotos","rental_id='$listData->list_id' AND default_photo='1'","img_url");?>')  ">
                <div class="img_listings_overlay"></div>
            </div>
            <?php $theme->getPropertyPhotos($listData->list_id); ?>
        </div>
        <div class="hidden_photos hidden_type3">
            <?php $theme->getALlPropertyPhotos($listData->list_id);?>
        </div>

        <div itemscope class="row content-fixed-listing " >
            <div class=" col-md-8 col-md-push-4" style="left: inherit">

                <div class="single-content listing-content">
                    <div class="category_wrapper ">
                        <div class="category_details_wrapper">
                            <div class="no_link_details ">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32">
                                    <path d="M20.455 3.245h-8.909v1.244h8.909ZM10.273 2h11.455v2.489h2.545V30H8.363V4.489h1.91Zm3.818 21.778h4.455v4.978H23V5.733H9.637v23.023h4.454Zm3.182 1.245h-1.91v3.733h1.91Zm-1.91-8.711h-1.272v-1.867h-1.273v1.867h-1.272V13.2h3.817Zm0 4.977h-1.272v-1.866h-1.273v1.866h-1.272v-3.111h3.817Zm5.728-4.977h-1.273v-1.867h-1.272v1.867h-1.273V13.2h3.818Zm-5.728-4.979h-1.272V9.467h-1.273v1.866h-1.272v-3.11h3.817Zm5.728 0h-1.273V9.467h-1.272v1.866h-1.273v-3.11h3.818Zm0 9.956h-1.273v-1.866h-1.272v1.866h-1.273v-3.111h3.818ZM7.091 30H2V11.956h1.91V9.467h3.181v1.245H5.182v1.244h1.909V13.2H3.273v15.556h3.818ZM30 30h-4.454v-1.244h3.182v-9.333h-3.182v-1.245h1.909v-1.245h-1.909v-1.244h3.182v2.489H30Z"></path>
                                </svg>
                                <?php echo $theme->get_data("listingTYP","id='$listData->listingTYP'","name");?>
                            </div>

                            <div class="no_link_details  ">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32">
                                    <path d="M31 29h-2.961l-1.304-1.903H5.265L3.961 29H1V16.951h2.092l1.951-8.244h2.478c0-1.046.881-1.903 1.957-1.903h5.217c.5 0 .958.185 1.305.488a1.98 1.98 0 0 1 1.305-.488h5.217c1.076 0 1.956.857 1.956 1.903h2.478l1.952 8.244H31ZM14.695 11.878H9.478c-1.076 0-1.957-.856-1.957-1.903H6.086l-1.659 6.976h23.145l-1.659-6.976h-1.435c0 1.047-.88 1.903-1.956 1.903h-5.217c-.5 0-.958-.185-1.305-.488a1.98 1.98 0 0 1-1.305.488Zm14.048 15.853h.953v-9.512H2.304v9.512h.952l1.305-1.902h22.871Zm.953-15.219h-1.305V4.268H3.609v8.244H2.304V3h27.392ZM9.478 8.073a.646.646 0 0 0-.653.634v1.268c0 .349.294.634.653.634h5.217a.645.645 0 0 0 .652-.634V8.707a.645.645 0 0 0-.652-.634Zm7.827 0a.646.646 0 0 0-.653.634v1.268c0 .349.294.634.653.634h5.217a.645.645 0 0 0 .652-.634V8.707a.645.645 0 0 0-.652-.634Z"></path>
                                </svg>
                                <?php echo $listData->bedrooms ?? null?> Bedroom
                            </div>

                            <span class="no_link_details  ">
                               <svg fill="#000000" height="800px" width="800px" version="1.1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 281.026 281.026" xmlns:xlink="http://www.w3.org/1999/xlink" enable-background="new 0 0 281.026 281.026">
                                  <g>
                                    <path d="m281.026,108.835c0-3.866-3.134-7-7-7h-231.7v-28.646h22v13.07c0,3.866 3.134,7 7,7s7-3.134 7-7v-20.07c0-3.866-3.134-7-7-7h-36c-3.866,0-7,3.134-7,7v35.646h-21.326c-3.866,0-7,3.134-7,7 0,43.948 26.415,81.837 64.199,98.64l-2.155,.901c-3.567,1.491-5.25,5.591-3.759,9.158 1.123,2.685 3.723,4.302 6.461,4.302 0.9,0 1.815-0.175 2.697-0.543l17.05-7.128c7.538,1.674 15.367,2.564 23.402,2.564h65.237c9.52,0 18.753-1.245 27.552-3.571l19.459,8.135c0.882,0.369 1.797,0.543 2.697,0.543 2.738,0 5.339-1.618 6.461-4.302 1.491-3.567-0.192-7.667-3.759-9.158l-5.599-2.341c36.114-17.462 61.083-54.47 61.083-97.2zm-107.894,93.894h-65.237c-49.419,0-90.044-38.377-93.636-86.895h252.51c-3.593,48.519-44.218,86.895-93.637,86.895z"/>
                                  </g>
                               </svg>
                                <?php echo $listData->bathrooms ?? null?> Bathroom
                            </span>
                        </div>
                        <?php if ( $theme->checkBooking($listData->list_id,$userData->user_name ?? null)){ ?>
                        <a href="#" class="check_process" >Pending</a>
                        <?php }else{ ?>
                        <a href="#" class="check_process" id="btn_booking" onclick="book_now();">Book Viewing</a>
                        <a href="#" class="check_process" id="btn_processing" style="display: none">Processing...</a>
                        <?php } ?>

                    </div>

                </div>
                <?php if ($listData->category_id == "1"){?>
                <div class="panel-wrapper" id="listing_price">
                    <a class="panel-title" data-toggle="collapse" data-parent="#accordion_prop_addr" href="#collapseOne">
                        <span class="panel-title-arrow"></span>Advance Price Info</a>
                    <div id="collapseOne" class="panel-collapse collapse in">
                        <div class="panel-body panel-body-border" itemprop="priceSpecification">
                            <div class="listing_detail list_detail_prop_price_per_night col-md-6">
                                <span class="item_head">6 Month:</span> GHs <?php echo number_format(($listData->amount*6),2)?>
                            </div>
                            <div class="listing_detail list_detail_prop_price_per_night_7d col-md-6">
                                <span class="item_head">12 Month:</span> GHs <?php echo number_format(($listData->amount*12),2)?>
                            </div>
                            <div class="listing_detail list_detail_prop_price_per_night_30d col-md-6">
                                <span class="item_head">18 Month:</span> GHs <?php echo number_format(($listData->amount*18),2)?>
                            </div>
                            <div class="listing_detail list_detail_prop_price_cleaning_fee col-md-6">
                                <span class="item_head">24 Month:</span> GHs <?php echo number_format(($listData->amount*24),2)?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php }else if ($listData->category_id == "2"){?>
                <div class="panel-wrapper" id="listing_price">
                    <a class="panel-title" data-toggle="collapse" data-parent="#accordion_prop_addr" href="#collapseOne">
                        <span class="panel-title-arrow"></span>Property Payment Policy</a>
                    <div id="collapseOne" class="panel-collapse collapse in">
                        <div class="panel-body panel-body-border" itemprop="priceSpecification">
                            <div class="listing_detail list_detail_prop_price_per_night col-md-6">
                                <span class="item_head"><?php echo $listData->advance?></span>
                            </div>
                        </div>
                    </div>
                </div>
                <?php }?>

                <div class="panel-wrapper">
                    <a class="panel-title" data-toggle="collapse" data-parent="#accordion_prop_addr" href="#collapseTwo">
                        <span class="panel-title-arrow"></span>Address
                    </a>

                    <div id="collapseTwo" class="panel-collapse collapse in">
                        <div class="panel-body panel-body-border">
                            <div class="listing_detail list_detail_prop_address col-md-6">
                                <span class="item_head">Address:</span>
                                <?php echo $listData->address ?? null;?>
                            </div>
                            <div class="listing_detail list_detail_prop_city col-md-6">
                                <span class="item_head">City:</span>
                                <?php echo $theme->get_data("cities","id='$listData->city_id'","region");?>
                            </div>
                            <div class="listing_detail list_detail_prop_area col-md-6">
                                <span class="item_head">Area:</span>
                                <?php echo $listData->area ?? null;?>, <?php echo $theme->get_data("cities","id='$listData->city_id'","name");?>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="panel-wrapper">
                    <a class="panel-title" id="listing_details" data-toggle="collapse" data-parent="#accordion_prop_addr" href="#collapseTree">
                        <span class="panel-title-arrow"></span>Details
                    </a>

                    <div id="collapseTree" class="panel-collapse collapse in">
                        <div class="panel-body panel-body-border">
                            <div class="listing_detail list_detail_prop_id col-md-6">
                                <span class="item_head">Property ID: </span>
                                <?php echo $listData->property_id ?? null?>
                            </div>
                            <div class="listing_detail list_detail_prop_size col-md-6">
                                <span class="item_head">Property Size:</span>
                                <?php echo $listData->property_size ?? null?> m<sup>2</sup>
                            </div>
                            <div class="listing_detail list_detail_prop_bedrooms col-md-6">
                                <span class="item_head">Bedrooms:</span>
                                <?php echo $listData->bedrooms ?? null?>
                            </div>
                            <div class="listing_detail list_detail_prop_bathrooms col-md-6">
                                <span class="item_head">Bathrooms:</span>
                                <?php echo $listData->bathrooms ?? null?>
                            </div>


                            <div class="listing_detail list_detail_prop_optional_services col-md-6">
                                <span class="item_head">Kitchen:</span> <?php echo $listData->kitchens ?? null?>
                            </div>
                            <div class="listing_detail list_detail_prop_outdoor_facilities col-md-6">
                                <span class="item_head">Car Park:</span> <?php echo $listData->car_park ?? null?>
                            </div>
                            <div class="listing_detail list_detail_prop_extra_people col-md-6">
                                <span class="item_head">Security Gate:</span>
                                <?php echo $listData->gate_security ?? null?>
                            </div>
                            <div class="listing_detail list_detail_prop_extra_people col-md-6">
                                <span class="item_head">Air Conditioner:</span>
                                <?php echo $listData->air_conditioner ?? null?>
                            </div>


                        </div>
                    </div>
                </div>
                <div class="panel-wrapper features_wrapper">
                    <a class="panel-title" id="listing_ammenities" data-toggle="collapse" data-parent="#accordion_prop_addr" href="#collapseFour">
                        <span class="panel-title-arrow"></span>Features</a>
                    <div id="collapseFour" class="panel-collapse collapse in">
                        <div class="panel-body panel-body-border">
                            <div class="listing_detail col-md-12 feature_block_Amenities ">
                                <div class="feature_chapter_name col-md-12">Amenities</div>
                                <div class="listing_detail col-md-6"><?php echo checkActive($listData->air_conditioner)?>Air Conditioner</div>
                                <div class="listing_detail col-md-6"><?php echo checkActive($listData->washing_lines)?>Washing Lines</div>
                                <div class="listing_detail col-md-6"><i class="fas fa-check checkon"></i>ECG Meter: <?php echo $listData->ecg_meterTYP ?? null?></div>
                                <div class="listing_detail col-md-6"><i class="fas fa-check checkon"></i>Water Meter: <?php echo $listData->water_meterTYP ?? null?></div>
                            </div>
                            <div class="listing_detail col-md-12 feature_block_Bed and bath ">
                                <div class="feature_chapter_name col-md-12">Bed and bath</div>
                                <div class="listing_detail col-md-6"><?php echo checkActive($listData->bathroom_water_heating)?>Water Heater</div>
                                <div class="listing_detail col-md-6"><?php echo checkActive(0)?>Hair dryer</div>
                                <div class="listing_detail col-md-6"><?php echo checkActive(0)?>Hangers</div>
                            </div>
                            <div class="listing_detail col-md-12 feature_block_Facilities ">
                                <div class="feature_chapter_name col-md-12">Facilities</div>
                                <div class="listing_detail col-md-6"><?php echo checkActive($listData->wardrobe)?>Wardrobe</div>
                                <div class="listing_detail col-md-6"><?php echo checkActive($listData->kitchen_wall_cabinet)?>Kitchen Wall Cabinet</div>
                                <div class="listing_detail col-md-6"><?php echo checkActive($listData->phone_line)?>Phone Line</div>
                                <div class="listing_detail col-md-6"><?php echo checkActive($listData->evevator_in_building)?>Elevator in Building</div>
                                <div class="listing_detail col-md-6"><?php echo checkActive($listData->pool)?>Pool</div>
                                <div class="listing_detail col-md-6"><?php echo checkActive($listData->wheelchair_accessible)?>Wheelchair Accessible</div>
                            </div>
                            <div class="listing_detail col-md-12 feature_block_others ">
                                <div class="feature_chapter_name col-md-12">Other Features</div>
                                <div class="listing_detail col-md-6"><?php echo checkActive($listData->garden_n_backyard)?>Backyard Garden</div>
                                <div class="listing_detail col-md-6"><?php echo checkActive($listData->front_porch)?>Front Porch</div>
                                <div class="listing_detail col-md-6"><?php echo checkActive($listData->car_park)?>Car Park</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="panel-wrapper">

                    <a class="panel-title" data-toggle="collapse" data-parent="#accordion_prop_terns"
                       href="#collapseTerms"> <span class="panel-title-arrow"></span>Terms and Conditions
                    </a>

                    <div id="collapseTerms" class="panel-collapse collapse in">
                        <div class="panel-body panel-body-border">
                            <div class="listing_detail col-md-6"><?php echo checkActive($listData->allow_pets)?>Pet Allowed</div>
                            <div class="listing_detail col-md-6"><?php echo checkActive($listData->allow_smoking)?>Smoking Allowed</div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="clearfix visible-xs"></div>

            <div class="col-md-4 col-md-pull-8  wpestate_sidebar_sticky widget-area-sidebar listingsidebar2 listing_type_5" id="primary" style="right: inherit">
                <ul class="xoxo listingsidebar">
                    <li id="wpestate_footer_latest_widget-2" class="widget-container latest_listings">
                        <h3 class="widget-title-sidebar">Newest Rentals</h3>
                        <?php $theme->getNewestRentals($listData->list_id);?>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php
function checkActive($f)
{
    if ($f > 0){
        return '<i class="fas fa-check checkon"></i>';
    }else{
        return '<i class="fas fa-times"></i>';
    }
}
?>