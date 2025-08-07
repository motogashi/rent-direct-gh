<?php
global $userData;
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../app/helpers/Env.php';
Env::load(__DIR__ . '/../.env');
include "../config/dbconnect.php";
require_once '../app/helpers/Theme.php';
require_once '../app/Controllers/AuthClass.php';
include '../app/Controllers/userData.php';
include '../app/Models/UserModelRender.php';
include '../app/Models/MiniFooter.php';
include '../app/Models/userModels/ModelView.php';

$auth = new AuthClass();
$auth->in_userSession();
$theme = new Theme('en', 'ltr');
$pageName = "Member";
$pageID = "Member";


$theme->startDocument();
$theme->startHead(['class' => '']);

$theme->setTitle(Env::get('SYS_NAME').' | '.$pageName);
echo UserModelRender::renderUserHead();
echo "<link rel='stylesheet' id='bootstrap-css' href='../public/content/themes/dashboard/css/media_dashboard_style-ver=6.8.2.css' type='text/css' media='all' />";
$theme->endHead();

$theme->startBody(['class' => 'wp-singular page-template page-template-user_dashboard_profile page-template-user_dashboard_profile-php page page-id-16 logged-in wp-theme-wprentals wp-child-theme-wprentals-child wprentals_dashboard_page elementor-default elementor-kit-7','id'=>'']);
$theme->openDiv(['class'=>'mobilewrapper','id'=>'mobilewrapper_links']);
$theme->openDiv(['class'=>'snap-drawers']);
echo UserModelRender::renderMobile();
$theme->closeDiv(2);

$theme->openDiv(['class'=>'mobilewrapper-user','id'=>'mobilewrapperuser']);
$theme->openDiv(['class'=>'snap-drawers']);
echo UserModelRender::renderAccountRightMobile();
$theme->closeDiv(2);

$theme->openDiv(['class'=>'website-wrapper is_header_type1 is_search_type2 topbar_show_mobile_no mobile_header_wrap_sticky_no slideout-panel slideout-panel-left','id'=>'all_wrapper']);
$theme->openDiv(['class'=>'container main_wrapper wide is_dashboard_page ']);
$theme->openDiv(['class'=>'master_header master_ wide master_header_wide_yes hover_type_1']);
echo UserModelRender::renderMasterHeader();
$theme->closeDiv();
$theme->openDiv(['class'=>'header_media with_search_oldtype']);$theme->closeDiv();

$theme->openDiv(['class'=>'container content_wrapper_dashboard ']);
    $theme->openDiv(['class'=>'row is_dashboard']);
    include '../views/users/account.menu.blade.php';

        if (isset($_GET['my_rentals']) && $_GET['my_rentals'] == 'my_list' ) {
            include '../views/users/member.rentals.blade.php';
        }else if (isset($_GET['my_rentals']) && $_GET['my_rentals'] == 'my_pass' ) {
            include '../views/users/member.passw.blade.php';
        }else if (isset($_GET['my_rentals']) && $_GET['my_rentals'] == 'edit_profile'){
            include '../views/users/member.profile.update.blade.php';
        }else if (isset($_GET['my_rentals']) && $_GET['my_rentals'] == 'my_profile'){
            include '../views/users/member.profile.blade.php';
        }else{
            include '../views/users/member.profile.blade.php';
        }

    $theme->closeDiv();
    $theme->closeDiv();
    echo MiniFooter::renderUserFooter();

$theme->closeDiv(2);

echo ModelView::renderSignUpFooter();

echo MiniFooter::renderUserJsFooter($pageID);

$theme->endBody();
$theme->closeHtmlTag();