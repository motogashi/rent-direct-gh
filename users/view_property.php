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
include '../app/Controllers/ListData.php';
include '../app/Models/userModels/ModelView.php';


$theme = new Theme('en', 'ltr');
if (isset($_GET['vm'])){
    $vm = $_GET['vm'];
    $properties_name = $theme->get_data("listing","id='$vm'","title");
}
$pageName = $properties_name;
$pageID = "View_Property";


$theme->startDocument();
$theme->startHead(['class' => '']);

$theme->setTitle(Env::get('SYS_NAME').' | '.$pageName);
echo UserModelRender::renderUserHead();
include '../app/headController/property_header.php';
$theme->endHead();

$theme->startBody(['class' => 'wp-singular estate_property-template-default single single-estate_property postid-137 wp-theme-wprentals wp-child-theme-wprentals-child elementor-default elementor-kit-7','id'=>'']);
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
$theme->openDiv(['class'=>'master_header master_ wide master_header_wide_yes hover_type_1']);
echo UserModelRender::renderMasterHeader();
$theme->closeDiv();
$theme->openDiv(['class'=>'header_media with_search_oldtype']);$theme->closeDiv();

$theme->openDiv(['class'=>'content_wrapper ccc listing_wrapper row ']);
    include '../views/users/view_property.blade.php';
    $theme->closeDiv();

    echo MiniFooter::renderUserFooter();

$theme->closeDiv(2);

echo ModelView::renderSignUpFooter();

echo MiniFooter::renderUserJsFooter($pageID);

$theme->endBody();
$theme->closeHtmlTag();