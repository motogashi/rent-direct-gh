<?php

use Models\API_Functions;

session_start();
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);

require_once '../app/helpers/Env.php';
include "Models/API_Functions.php";
Env::load(__DIR__ . '/../.env');
include "Controller/StarLynxSolutionClass.php";

$lynx = new lynx_class();

$userName = $lynx->sanitize($_POST['r_user_name'] ?? '');
$action = $lynx->sanitize($_POST['action'] ?? '');

if (empty($userName)) {
    $lynx->encodeToJson("008", "Username is missing");
}

$token = $lynx->getBearerToken();
$expected = $lynx->serviceKey();


if ($lynx->serviceKey() !== $token) {
    $lynx->encodeToJson("005", "Unauthorized access");
}

switch ($action) {
    case "login_logic":
        $passWord = $lynx->sanitize($_POST['r_password'] ?? '');
        $device_id = $lynx->sanitize($_POST['device_id'] ?? '');
        API_Functions::getLoginLogic($lynx,$userName,$passWord,$device_id);
        break;

    case "get_dashboard_list_data":
        $device_id = $lynx->sanitize($_POST['device_id'] ?? '');
        API_Functions::getAgentDashboardData($lynx,$userName,$device_id);
        break;

    case "get_spinner_data":
        $device_id = $lynx->sanitize($_POST['device_id'] ?? '');
        API_Functions::getAgentSpinnerData($lynx,$userName,$device_id);
        break;

    case "find_landlord_data":
        $device_id = $lynx->sanitize($_POST['device_id'] ?? '');
        $landlord_phone = $lynx->sanitize($_POST['landlord_phone'] ?? '');
        API_Functions::getLandlordData($lynx,$userName,$device_id,$landlord_phone);
        break;

    case "lord_new_property":
        $device_id = $lynx->sanitize($_POST['device_id'] ?? '');
        $property_id = $lynx->sanitize($_POST['property_id'] ?? '');
        $title = $lynx->sanitize($_POST['title'] ?? '');
        $property_size = $lynx->sanitize($_POST['property_size'] ?? '');
        $price_per_month = $lynx->sanitize($_POST['price_per_month'] ?? '');
        $address = $lynx->sanitize($_POST['address'] ?? '');
        $longitude = $_POST['latitude'];
        $latitude = $_POST['longitude'];
        $packing_space = $lynx->sanitize($_POST['packing_space'] ?? '');
        $property_owner_id = $lynx->sanitize($_POST['property_owner_id'] ?? '');
        $category_id = $lynx->sanitize($_POST['category_id'] ?? '');
        $city_id = $lynx->sanitize($_POST['city_id'] ?? '');
        $listing_typ_id = $lynx->sanitize($_POST['listing_typ_id'] ?? '');
        $bedrooms = $lynx->sanitize($_POST['bedrooms'] ?? '');
        $bathrooms = $lynx->sanitize($_POST['bathrooms'] ?? '');
        $ac = $lynx->sanitize($_POST['ac'] ?? '');
        $celling_fan = $lynx->sanitize($_POST['celling_fan'] ?? '');
        $kitchens = $lynx->sanitize($_POST['kitchens'] ?? '');
        $kitchen_wall_cabinet = $lynx->sanitize($_POST['kitchen_wall_cabinet'] ?? '');
        $water_meter_typ = $lynx->sanitize($_POST['water_meter_typ'] ?? '');
        $ecg_meter_typ = $lynx->sanitize($_POST['ecg_meter_typ'] ?? '');
        $wardrobe = $lynx->sanitize($_POST['wardrobe'] ?? '');
        $advance_period = $lynx->sanitize($_POST['advance_period'] ?? '');
        $has_gate = $lynx->sanitize($_POST['has_gate'] ?? '');
        $has_water_storage = $lynx->sanitize($_POST['has_water_storage'] ?? '');
        $has_water_heater = $lynx->sanitize($_POST['has_water_heater'] ?? '');
        $has_wash_line = $lynx->sanitize($_POST['has_wash_line'] ?? '');
        $has_elevator = $lynx->sanitize($_POST['has_elevator'] ?? '');
        $has_phone_line = $lynx->sanitize($_POST['has_phone_line'] ?? '');
        $has_pool = $lynx->sanitize($_POST['has_pool'] ?? '');
        $has_wheelchair = $lynx->sanitize($_POST['has_wheelchair'] ?? '');
        $has_garden = $lynx->sanitize($_POST['has_garden'] ?? '');
        $has_porch = $lynx->sanitize($_POST['has_porch'] ?? '');
        $pet_allowed = $lynx->sanitize($_POST['pet_allowed'] ?? '');
        $smoking_allowed = $lynx->sanitize($_POST['smoking_allowed'] ?? '');
        API_Functions::addNewPropertyData($lynx, $userName, $device_id, $property_owner_id, $property_id, $title, $property_size, $price_per_month, $address, $longitude, $latitude, $packing_space, $category_id, $city_id, $listing_typ_id, $bedrooms, $bathrooms,$ac, $celling_fan, $kitchens, $kitchen_wall_cabinet, $water_meter_typ, $ecg_meter_typ, $wardrobe, $advance_period, $has_gate, $has_water_storage, $has_water_heater, $has_wash_line, $has_elevator, $has_phone_line, $has_pool, $has_wheelchair, $has_garden, $has_porch, $pet_allowed, $smoking_allowed);
        break;

    case "lord_property_images":
        $device_id = $lynx->sanitize($_POST['device_id'] ?? '');
        $propertyId = $lynx->sanitize($_POST['property_id'] ?? '');
        $file = $_FILES['file'];
        API_Functions::uploadPropertyPhotos($lynx,$userName,$device_id,$propertyId,$file);
        break;

    case "get_property_owners_list_data":
        $device_id = $lynx->sanitize($_POST['device_id'] ?? '');
        API_Functions::getPropertyOwnerData($lynx,$userName,$device_id);
        break;

    case "add_new_property_owner":
        $device_id = $lynx->sanitize($_POST['device_id'] ?? '');
        $title = $lynx->sanitize($_POST['title'] ?? '');
        $fNamePart = $lynx->sanitize($_POST['fNamePart'] ?? '');
        $lNamePart = $lynx->sanitize($_POST['lNamePart'] ?? '');
        $phonePart = $lynx->sanitize($_POST['phonePart'] ?? '');
        $idTypePart = $lynx->sanitize($_POST['idTypePart'] ?? '');
        $idNoPart = $lynx->sanitize($_POST['idNoPart'] ?? '');
        $addressPart = $lynx->sanitize($_POST['addressPart'] ?? '');
        $file = $_FILES['photo'];
        API_Functions::addNewPropertyOwner($lynx,$userName,$device_id,$title,$fNamePart,$lNamePart,$phonePart,$idTypePart,$idNoPart,$addressPart,$file);
        break;

    case "get_my_list_data":
        $device_id = $lynx->sanitize($_POST['device_id'] ?? '');
        API_Functions::getAgentListData($lynx,$userName,$device_id);
        break;

    default:
        session_destroy();
        $lynx->encodeToJson("007", "Invalid action");
        break;

}