<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../app/helpers/Env.php';
Env::load(__DIR__ . '/../.env');
include "../config/dbconnect.php";
require_once '../app/helpers/Theme.php';
include '../app/Models/UserModelRender.php';
include '../app/Models/MiniFooter.php';
include '../app/Controllers/userData.php';
include '../app/Models/userModels/ModelView.php';

$theme = new Theme('en', 'ltr');
$pageName = "Terms & Conditions";
$pageID = "Tmc_p";

$theme->startDocument();
$theme->startHead(['class' => '']);

$theme->setTitle(Env::get('SYS_NAME').' | '.$pageName);
echo UserModelRender::renderUserHead();
$theme->endHead();

$theme->startBody(['class' => 'wp-singular page-template page-template-terms_conditions page-template-terms_conditions-php page page-id-356 wp-theme-wprentals wp-child-theme-wprentals-child elementor-default elementor-kit-7','id'=>'']);
$theme->openDiv(['class'=>'mobilewrapper','id'=>'mobilewrapper_links']);
$theme->openDiv(['class'=>'snap-drawers']);
echo UserModelRender::renderMobile();
$theme->closeDiv(2);

$theme->openDiv(['class'=>'mobilewrapper-user','id'=>'mobilewrapperuser']);
$theme->openDiv(['class'=>'snap-drawers']);
if (isset($_SESSION['active_user'])){
    echo UserModelRender::renderAccountRightMobile();
}else{
    echo UserModelRender::renderRightMobile();
}
$theme->closeDiv(2);

$theme->openDiv(['class'=>'website-wrapper is_header_type1 is_search_type2 topbar_show_mobile_no mobile_header_wrap_sticky_no slideout-panel slideout-panel-left','id'=>'all_wrapper']);
$theme->openDiv(['class'=>'container main_wrapper  wide']);
$theme->openDiv(['class'=>'master_header master_ wide master_header_wide_yes hover_type_1 navbar-fixed-top-master']);
echo UserModelRender::renderMasterHeader();
$theme->closeDiv();
$theme->openDiv(['class'=>'header_media with_search_oldtype']);
echo '
            <div class="wpestate_header_image full_screen_no parallax_effect_yes" style="background-image:url(../public/content/uploads/2015/04/jorge-gardner-5DqvsOPKdlk-unsplash.jpg); height:500px; ">
                <div class="wpestate_header_image_overlay" style="background-color:#484848;opacity:0.5;background-image:url();"></div>
                    <div class="heading_over_image_wrapper">
                    <h1 class="heading_over_image">Planning to relocate?</h1>
                    <div class="subheading_over_image">Contact us to make all the necessary arrangements</div>
                </div>
            </div>
            <div class="search_wrapper  advpos_image search_wr_oldtype    with_search_form_float " id="search_wrapper" data-postid="254">
            </div>
';
$theme->closeDiv();

$theme->openDiv(['class'=>'content_wrapper row ']);
include '../views/users/terms.blade.php';
$theme->closeDiv();

echo MiniFooter::renderUserFooter();

$theme->closeDiv(2);

echo ModelView::renderSignUpFooter();

echo MiniFooter::renderUserJsFooter($pageID);

$theme->endBody();
$theme->closeHtmlTag();