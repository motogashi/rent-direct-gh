<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../app/helpers/Env.php';
Env::load(__DIR__ . '/../.env');
include "../config/dbconnect.php";
require_once '../app/Controllers/AuthClass.php';
require_once '../app/helpers/Theme.php';
require_once '../app/Controllers/AuthClass.php';
include '../app/Controllers/adminUserData.php';
include '../app/Models/AdminRoleModalRenderer.php';
include '../app/Models/navigation/PageHelper.php';
include '../app/Models/MiniFooter.php';
include '../app/Models/BreadCramps.php';

$auth = new AuthClass();
$theme = new Theme('en', 'ltr');
$adminData = new adminUserData($conn, $_SESSION['admin_user'] ?? null);
$auth->in_AdminSession();
$pageName = "Fees Collection";


$theme->startDocument();
$theme->startHead(['class' => '']);
$theme->setTitle(Env::get('SYS_NAME').' | '.$pageName);
echo AdminRoleModalRenderer::renderHead($adminData->role ?? null);
$theme->endHead();

$theme->startBody(['class' => 'app-default','id'=>'kt_app_body','data-kt-app-layout'=>'dark-sidebar','data-kt-app-header-fixed'=>'ture','data-kt-app-sidebar-enabled'=>'true','data-kt-app-sidebar-fixed'=>'true','data-kt-app-sidebar-hoverable'=>'true','data-kt-app-sidebar-push-header'=>'true','data-kt-app-sidebar-push-toolbar'=>'true','data-kt-app-sidebar-push-footer'=>'true','data-kt-app-toolbar-enabled'=>'true']);
require_once '../app/Models/themeScriptModel.php';
$theme->openDiv(['class'=>'d-flex flex-column flex-root app-root','id'=>'kt_app_page']);

$theme->openDiv(['class'=>'app-page flex-column flex-column-fluid']);
echo AdminRoleModalRenderer::renderTopMenu($adminData->role ?? null);

$theme->openDiv(['class'=>'app-wrapper flex-column flex-row-fluid ','id'=>'kt_app_wrapper']);
echo AdminRoleModalRenderer::renderSideMenu($adminData->role ?? null);


$theme->openDiv(['class'=>'app-main flex-column flex-row-fluid','id'=>'kt_app_main']);
include '../views/admin/fees_collection.blade.php';
$theme->closeDiv();

echo MiniFooter::renderMiniFooter();
$theme->closeDiv();

$theme->closeDiv(2);

echo MiniFooter::renderJsFooter($pageName);

$theme->endBody();
$theme->closeHtmlTag();