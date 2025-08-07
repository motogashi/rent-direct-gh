<?php
global $theme;

$theme->openDiv(['class'=>'d-flex flex-column flex-column-fluid']);
echo BreadCramps::renderUserBreadCramps();

$theme->openDiv(['class'=>'app-content flex-column-fluid','id'=>'kt_app_content']);
$theme->openDiv(['class'=>'app-container container-xxl ','id'=>'kt_app_content_container']);
include '../app/Models/adminModels/user_list_table.php';

$theme->closeDiv(2);


$theme->closeDiv();