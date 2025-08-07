<?php
global $theme;

$theme->openDiv(['class'=>'d-flex flex-column flex-column-fluid']);
echo BreadCramps::renderDashboardBreadCramps();

$theme->openDiv(['class'=>'app-content flex-column-fluid','id'=>'kt_app_content']);
$theme->openDiv(['class'=>'app-container container-xxl ','id'=>'kt_app_content_container']);
include '../app/Models/adminModels/ds_activity_01.php';
$theme->openDiv(['class'=>'row g-5 g-xl-10 mb-5 mb-xl-10']);
include '../app/Models/adminModels/ds_activity_02.php';
include '../app/Models/adminModels/ds_activity_03.php';
$theme->closeDiv();
$theme->openDiv(['class'=>'row g-5 g-xl-10 mb-xl-10']);
include '../app/Models/adminModels/ds_activity_04.php';
$theme->closeDiv(3);


$theme->closeDiv();