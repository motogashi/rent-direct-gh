<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../app/helpers/Env.php';
Env::load(__DIR__ . '/../.env');
include "../config/dbconnect.php";
require_once '../app/helpers/Theme.php';
include '../app/Models/UserModelRender.php';
include '../app/Controllers/userData.php';
include '../app/Models/MiniFooter.php';
include '../app/Models/userModels/ModelView.php';


$theme = new Theme('en', 'ltr');
$pageName = "Official Page";
$pageID = "Home";

$theme->startDocument();
$theme->startHead(['class' => '']);

$theme->setTitle(Env::get('SYS_NAME').' | '.$pageName);
echo UserModelRender::renderUserHead();
$theme->endHead();

$theme->startBody(['class' => 'paged wp-singular page-template page-template-property_list_half page-template-property_list_half-php page page-id-162 paged-2 page-paged-2 wp-theme-wprentals wp-child-theme-wprentals-child is_half_map elementor-default elementor-kit-7','id'=>'']);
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

$theme->openDiv(['class'=>'website-wrapper is_header_type1 is_half_map is_search_type2 topbar_show_mobile_no mobile_header_wrap_sticky_no slideout-panel slideout-panel-left','id'=>'all_wrapper']);
$theme->openDiv(['class'=>'container main_wrapper  wide']);
    $theme->openDiv(['class'=>'master_header master_ wide google_map_list_header master_header_wide_yes hover_type_1']);
    echo UserModelRender::renderMasterHeader();
    $theme->closeDiv();
    $theme->openDiv(['class'=>'header_media with_search_oldtype']);$theme->closeDiv();

    $theme->openDiv(['class'=>'full_map_container']);
    include '../views/users/home.blade.php';
    $theme->closeDiv();

    echo MiniFooter::renderUserFooter();

$theme->closeDiv(2);

echo ModelView::renderSignUpFooter();

echo MiniFooter::renderUserJsFooter($pageID);

$theme->endBody();
$theme->closeHtmlTag();