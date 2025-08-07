<?php
global $theme;

$theme->openDiv(['class'=>'d-flex flex-column flex-column-fluid']);
echo BreadCramps::renderTerminalReportBreadCramps();

$theme->openDiv(['class'=>'app-content flex-column-fluid','id'=>'kt_app_content']);
$theme->openDiv(['class'=>'app-container container-xxl ','id'=>'kt_app_content_container']);
include '../app/Models/adminModels/us_activity_01.php';

$theme->closeDiv(2);


$theme->closeDiv();