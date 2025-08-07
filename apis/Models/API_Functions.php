<?php

namespace Models;

class API_Functions {
    public static function getLoginLogic($lynx,$userName,$passWord,$device_id)
    {
        return self::AgentLoginLogic($lynx,$userName,$passWord,$device_id);
    }
    public static function getAgentDashboardData($lynx,$userName,$device_id)
    {
        return self::AgentDashboardData($lynx,$userName,$device_id);
    }
    public static function getAgentListData($lynx,$userName,$device_id)
    {
        return self::AgentListData($lynx,$userName,$device_id);
    }
    public static function getAgentSpinnerData($lynx,$userName,$device_id)
    {
        return self::LoadSpinnerData($lynx,$userName,$device_id);
    }
    public static function getLandlordData($lynx,$userName,$device_id,$landlord_phone)
    {
        return self::FindLandlordData($lynx,$userName,$device_id,$landlord_phone);
    }
    public static function addNewPropertyData($lynx, $userName, $device_id, $property_owner_id, $property_id, $title, $property_size, $price_per_month, $address, $longitude, $latitude, $packing_space, $category_id, $city_id, $listing_typ_id, $bedrooms, $bathrooms,$ac, $celling_fan, $kitchens, $kitchen_wall_cabinet, $water_meter_typ, $ecg_meter_typ, $wardrobe, $advance_period, $has_gate, $has_water_storage, $has_water_heater, $has_wash_line, $has_elevator, $has_phone_line, $has_pool, $has_wheelchair, $has_garden, $has_porch, $pet_allowed, $smoking_allowed)
    {
        return self::NewPropertyData($lynx, $userName, $device_id, $property_owner_id, $property_id, $title, $property_size, $price_per_month, $address, $longitude, $latitude, $packing_space, $category_id, $city_id, $listing_typ_id, $bedrooms, $bathrooms,$ac, $celling_fan, $kitchens, $kitchen_wall_cabinet, $water_meter_typ, $ecg_meter_typ, $wardrobe, $advance_period, $has_gate, $has_water_storage, $has_water_heater, $has_wash_line, $has_elevator, $has_phone_line, $has_pool, $has_wheelchair, $has_garden, $has_porch, $pet_allowed, $smoking_allowed);
    }
    public static function uploadPropertyPhotos($lynx,$userName,$device_id,$propertyId,$file)
    {
        return self::PropertyPhotos($lynx,$userName,$device_id,$propertyId,$file);
    }
    public static function addNewPropertyOwner($lynx,$userName,$device_id,$title,$fNamePart,$lNamePart,$phonePart,$idTypePart,$idNoPart,$addressPart,$file)
    {
        return self::NewPropertyOwner($lynx,$userName,$device_id,$title,$fNamePart,$lNamePart,$phonePart,$idTypePart,$idNoPart,$addressPart,$file);
    }
    public static function getPropertyOwnerData($lynx,$userName,$device_id)
    {
        return self::PropertyOwnerData($lynx,$userName,$device_id);
    }
    private static function AgentLoginLogic($lynx,$userName,$passWord,$device_id){

        if (!$lynx->check_username($userName)) {
            session_destroy();
            $lynx->encodeToJson("081", "Invalid Email or Password");
            exit();
        }

        // Fetch all user data once
        $userData = $lynx->get_user_data("users", "email='$userName'", "*");

        if (!$userData) {
            session_destroy();
            $lynx->encodeToJson("086", "User not found");
            exit();
        }


        $sys_pass = $userData['password'];
        $user_device_id = $userData['device_id'];

        if (password_verify($passWord,$sys_pass)) {
            session_destroy();
            $lynx->encodeToJson("080", "Invalid Password");
            exit();
        }

        if ($user_device_id !== $device_id) {
            session_destroy();
            $lynx->encodeToJson("083", "Unauthorized Device");
            exit();
        }

        // Success
        $lynx->encodeToJson("-1", "Login successful", [
            "id" => $userData['id'],
            "user_name" => $userData['email'],
            "fName" => $userData['first_name'],
            "lName" => $userData['last_name'],
            "title" => $userData['title'],
            "user_role" => $userData['role'],
            "phone" => $userData['phone_number'],
            "password" => $userData['password'],
            "avatar" => "https://rentdirectgh.com/".$userData['profileIMG']
        ]);
    }
    private static function AgentDashboardData($lynx,$userName,$device_id){
        if (!$lynx->check_username($userName)) {
            session_destroy();
            $lynx->encodeToJson("088", "Invalid user session");
            exit();
        }

        $user_device_id = $lynx->get_user_data("users", "email='$userName'", "device_id");
        if ($user_device_id !== $device_id) {
            session_destroy();
            $lynx->encodeToJson("083", "Unauthorized Device");
            exit();
        }

// Get agent ID
        $agentID = $lynx->get_user_data("users", "email='$userName'", "id");

        $agentListings = $lynx->get_all_data("listing", "listed_by='$agentID' AND verified='1' ORDER BY id DESC", "*", "LIMIT 20");
        $pendingListings = $lynx->get_all_data("listing", "listed_by='$agentID' AND verified='0' ORDER BY id DESC", "*", "LIMIT 10");

        $agentListing = $agentListings[0] ?? null;
        $pendingList = $pendingListings[0] ?? null;

        if (!$agentListing) {
            $lynx->encodeToJson("089", "No verified listings found.");
            exit();
        }

        $lynx->encodeToJson("-1", "Successful", [
            "listing_details" => array_map(function ($listing) use ($lynx) {
                $cityName = $lynx->get_user_data("cities", "id='{$listing['city_id']}'", "name");
                $listTYP_name = $lynx->get_user_data("listingTYP", "id='{$listing['listingTYP']}'", "name");
                $listIMG = $lynx->get_user_data("listingPhotos", "rental_id='{$listing['id']}' AND default_photo='1'", "img_url");
                return [
                    "listing_id" => $listing['id'],
                    "listIMG" => "https://rentdirectgh.com/public/content/uploads/2015/04/" . $listIMG,
                    "listingTYP" => $listing['listingTYP'],
                    "listTYP_name" => $listTYP_name,
                    "title" => $listing['title'],
                    "city_id" => $listing['city_id'],
                    "city_name" => $cityName,
                    "area" => $listing['area'],
                    "amount" => $listing['amount'],
                    "category_id" => $listing['category_id'],
                    "property_size" => $listing['property_size'],
                    "bedrooms" => $listing['bedrooms'],
                    "bathrooms" => $listing['bathrooms'],
                    "wardrobe" => $listing['wardrobe'],
                    "kitchens" => $listing['kitchens'],
                    "kitchen_wall_cabinet" => $listing['kitchen_wall_cabinet'],
                    "car_park" => $listing['car_park'],
                    "gate_security" => $listing['gate_security'],
                    "air_conditioner" => $listing['air_conditioner'],
                    "celling_fan" => $listing['celling_fan'],
                    "water_storage" => $listing['water_storage'],
                    "bathroom_water_heating" => $listing['bathroom_water_heating'],
                    "washing_lines" => $listing['washing_lines'],
                    "elevator_in_building" => $listing['evevator_in_building'],
                    "ecg_meterTYP" => $listing['ecg_meterTYP'],
                    "water_meterTYP" => $listing['water_meterTYP'],
                    "phone_line" => $listing['phone_line'],
                    "pool" => $listing['pool'],
                    "wheelchair_accessible" => $listing['wheelchair_accessible'],
                    "garden_n_backyard" => $listing['garden_n_backyard'],
                    "front_porch" => $listing['front_porch'],
                    "allow_pets" => $listing['allow_pets'],
                    "allow_smoking" => $listing['allow_smoking'],
                    "start_rating" => $listing['start_rating'],
                    "advance" => $listing['advance'],
                    "updated_at" => $listing['updated_at']
                ];
            }, $agentListings),
            "statistics" => [
                "total_list_today" => sprintf("%02d",$lynx->count2DayList($agentID)),
                "total_landlords" => sprintf("%02d",$lynx->countLandlord($agentID))
            ],
            "pending_listing" => array_map(function ($pendingList) use ($lynx) {
                $pendingListURL = $lynx->get_user_data("listingPhotos", "rental_id='{$pendingList['id']}' AND default_photo='1'", "img_url");
                return [
                    "listing_url" => $pendingListURL ? "https://rentdirectgh.com/public/content/uploads/2015/04/" . $pendingListURL : null,
                    "listing_id" => $pendingList['id']
                ];
            }, $pendingListings)
        ]);

    }
    private static function LoadSpinnerData($lynx,$userName,$device_id){
        if (!$lynx->check_username($userName)) {
            session_destroy();
            $lynx->encodeToJson("088", "Invalid user session");
            exit();
        }

        $user_device_id = $lynx->get_user_data("users", "email='$userName'", "device_id");
        if ($user_device_id !== $device_id) {
            session_destroy();
            $lynx->encodeToJson("083", "Unauthorized Device");
            exit();
        }

        $cityList = $lynx->get_all_data("cities", "publish='1'", "*") ?? [];
        $categoryList = $lynx->get_all_data("listing_categories", "active='1'", "*") ?? [];
        $listingTYP = $lynx->get_all_data("listingTYP", "publish='1'", "*") ?? [];

        $lynx->encodeToJson("-1", "Successful", [
            "city_list" => array_map(function ($cities) use ($lynx) {
                return [
                    "city_id" => $cities['id'],
                    "city_name" => $cities['name'],
                    "city_region" => $cities['region']
                ];
            }, $cityList),
            "listing_typ_list" => array_map(function ($listTYP) use ($lynx) {
                return [
                    "listing_typ_id" => $listTYP['id'],
                    "listing_typ_name" => $listTYP['name']
                ];
            }, $listingTYP),
            "category_list" => array_map(function ($cateList) use ($lynx) {
                return [
                    "category_id" => $cateList['id'],
                    "category_name" => $cateList['categories']
                ];
            }, $categoryList)
        ]);

    }
    private static function FindLandlordData($lynx,$userName,$device_id,$landlord_phone){
        if (!$lynx->check_username($userName)) {
            session_destroy();
            $lynx->encodeToJson("088", "Invalid user session");
            exit();
        }

        $user_device_id = $lynx->get_user_data("users", "email='$userName'", "device_id");
        if ($user_device_id !== $device_id) {
            session_destroy();
            $lynx->encodeToJson("083", "Unauthorized Device");
            exit();
        }


        if (!$lynx->checkLandlord($landlord_phone)) {
            session_destroy();
            $lynx->encodeToJson("019", "Invalid Phone number or invalid Landlord");
            exit();
        }

        $landlord_data = $lynx->get_user_data("property_owners", "phoneNo='$landlord_phone'", "*");

        $lynx->encodeToJson("-1", "Login successful", [
            "landlord_id" => $landlord_data['id'],
            "landlord_name" => $landlord_data['fName']." ".$landlord_data['lName'],
            "landlord_phone" => $landlord_data['phoneNo'],
            "landlord_address" => $landlord_data['residence_address'],
            "landlord_id_typ" => $landlord_data['idTYP'],
            "landlord_id_card" => $landlord_data['idNo']
        ]);

    }
    private static function NewPropertyData($lynx, $userName, $device_id, $property_owner_id, $property_id, $title, $property_size, $price_per_month, $address, $longitude, $latitude, $packing_space, $category_id, $city_id, $listing_typ_id, $bedrooms, $bathrooms,$ac, $celling_fan, $kitchens, $kitchen_wall_cabinet, $water_meter_typ, $ecg_meter_typ, $wardrobe, $advance_period, $has_gate, $has_water_storage, $has_water_heater, $has_wash_line, $has_elevator, $has_phone_line, $has_pool, $has_wheelchair, $has_garden, $has_porch, $pet_allowed, $smoking_allowed){

        if (!$lynx->check_username($userName)) {
            session_destroy();
            $lynx->encodeToJson("088", "Invalid user session");
            exit();
        }

        $user_device_id = $lynx->get_user_data("users", "email='$userName'", "device_id");
        if ($user_device_id !== $device_id) {
            session_destroy();
            $lynx->encodeToJson("083", "Unauthorized Device");
            exit();
        }

        $user_id = $lynx->get_user_data("users", "email='$userName'", "id");

        $landlord_phone = $lynx->get_user_data("property_owners", "id='$property_owner_id'", "phoneNo");
        if (!$lynx->checkLandlord($landlord_phone)) {
            session_destroy();
            $lynx->encodeToJson("019", "Invalid Property Owner");
            exit();
        }

        if (empty($title) || empty($price_per_month) || empty($property_owner_id) || empty($advance_period) || empty($category_id) || empty($city_id) || empty($property_id) || empty($user_id)) {
            $lynx->encodeToJson("091", "Missing required fields.");
            exit();
        }

        $newInsert = $lynx->insert_new_property($property_id, $user_id, $title, $property_size, $price_per_month, $address, $longitude, $latitude, $packing_space, $property_owner_id, $category_id, $city_id, $listing_typ_id, $bedrooms, $bathrooms, $ac, $celling_fan, $kitchens, $kitchen_wall_cabinet, $water_meter_typ, $ecg_meter_typ, $wardrobe, $advance_period, $has_gate, $has_water_storage, $has_water_heater, $has_wash_line, $has_elevator, $has_phone_line, $has_pool, $has_wheelchair, $has_garden, $has_porch, $pet_allowed, $smoking_allowed);
        if ($newInsert) {
            $lynx->encodeToJson("-1", "New Listing Successfully Created.",[
                "property_photo_id" => $lynx->get_last_property_id(),
                "message" => "Successful Added a new property listing, Please add images of the property now."
            ]);
        }else{
            $lynx->encodeToJson("127", "Unable to create new property listing.",[
                "error" => "data insert error",
            ]);
        }
    }
    private static function PropertyPhotos($lynx,$userName,$device_id,$propertyId,$file){

        if (!$lynx->check_username($userName)) {
            session_destroy();
            $lynx->encodeToJson("088", "Invalid user session");
            exit();
        }

        if (!$lynx->check_property_id($propertyId)) {
            session_destroy();
            $lynx->encodeToJson("125", "Unknown property file upload");
            exit();
        }

        $user_device_id = $lynx->get_user_data("users", "email='$userName'", "device_id");
        if ($user_device_id !== $device_id) {
            session_destroy();
            $lynx->encodeToJson("083", "Unauthorized Device");
            exit();
        }


        if (!isset($file)) {
            session_destroy();
            $lynx->encodeToJson("013", "Image file invalid or empty");
            exit();
        }

        $uploadDir = "../public/content/uploads/2015/04/";
        if (!file_exists($uploadDir)) {
//            mkdir($uploadDir, 0755, true);
            session_destroy();
            $lynx->encodeToJson("014", "File destination not found",[
                "upload Dir" => $uploadDir,
            ]);
        }

        $filename = basename($file["name"]);
        $targetFile = $uploadDir . $filename;
        $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

        $allowedTypes = ['jpg', 'jpeg', 'png', 'webp'];
        if (!in_array($fileType, $allowedTypes)) {
            session_destroy();
            $lynx->encodeToJson("016", "Unsupported File Type");
            exit;
        }
        $property_Id = $lynx->get_user_data("listing", "property_id='$propertyId'", "id");
        if (move_uploaded_file($file["tmp_name"], $targetFile)) {
            $imgInsert = $lynx->insert_property_identifier($property_Id,$filename);
            if ($imgInsert) {
                $lynx->encodeToJson("-1", "Photo Successfully Created.",[
                    "filename" => basename($targetFile),
                    "message" => "Successful Added a new property listing photo",
                    "url" => "https://rentdirectgh.com/public/content/uploads/2015/04/" . basename($targetFile),
                ]);
            }else{
                $lynx->encodeToJson("127", "Unable to create new property listing.",[
                    "error" => "data insert error",
                ]);
            }
        } else {
            $lynx->encodeToJson("018", "Unable to upload file");
        }

    }
    private static function PropertyOwnerData($lynx,$userName,$device_id){
        if (!$lynx->check_username($userName)) {
            session_destroy();
            $lynx->encodeToJson("088", "Invalid user session");
            exit();
        }

        $user_device_id = $lynx->get_user_data("users", "email='$userName'", "device_id");
        if ($user_device_id !== $device_id) {
            session_destroy();
            $lynx->encodeToJson("083", "Unauthorized Device");
            exit();
        }

        $agentID = $lynx->get_user_data("users", "email='$userName'", "id");

        $landlordListings = $lynx->get_all_data("property_owners", "agent_id='$agentID' ORDER BY id DESC", "*");
        $landlords = $landlordListings[0] ?? null;
        if (!$landlords) {
            $lynx->encodeToJson("089", "No property owner list found.");
            exit();
        }

        $lynx->encodeToJson("-1", "Successful", [
            "landlords_list" => array_map(function ($listing) use ($lynx) {
                $city = $lynx->get_user_data("cities", "id='{$listing['city_id']}'", "name");
                $list_ls_name = $lynx->get_user_data("listing", "property_owner_id='{$listing['id']}'", "title") ." @ ".$lynx->get_user_data("listing", "property_owner_id='{$listing['id']}'", "area")." - ".$lynx->get_user_data("listing", "property_owner_id='{$listing['id']}'", "area")." - ".$city;
                $propertyCount = $lynx->countProperties($listing['id']);
                $properties = $lynx->get_all_data("listing", "property_owner_id='{$listing['id']}' ORDER BY id DESC", "*");
                return [
                    "owner_id" => $listing['id'],
                    "owner_title" => $listing['title'],
                    "owner_fName" => $listing['fName'],
                    "owner_lName" => $listing['lName'],
                    "owner_phone" => $listing['phoneNo'],
                    "owner_address" => $listing['residence_address'],
                    "owner_idTYP" => $listing['idTYP'],
                    "owner_idNo" => $listing['idNo'],
                    "owner_id_front" => "https://rentdirectgh.com/assets/media/property_owner/" .$listing['id_front_photo'],
                    "owner_id_back" => "https://rentdirectgh.com/assets/media/property_owner/".$listing['id_back_photo'] ,
                    "owner_photo" => "https://rentdirectgh.com/assets/media/property_owner/" . $listing['profileIMG'],
                    "owner_property_count" => $propertyCount,
                    "owner_property_name" => $list_ls_name,
                    "properties" => array_map(function ($pList) use ($lynx) {
                        $photoURL = $lynx->get_user_data("listingPhotos", "rental_id='{$pList['id']}'", "img_url");
                        $location = $lynx->get_user_data("cities", "id='{$pList['city_id']}'", "name")." - ".$pList['area'];
                        return [
                            "property_title" => $pList['title'],
                            "property_img" => "https://rentdirectgh.com/public/content/uploads/2015/04/" . $photoURL,
                            "property_location" => $location,
                            "property_amount" => $pList['amount'],
                            "property_advance" => $pList['advance'],
                            "property_verified" => $pList['verified']
                        ];
                        }, $properties)
                ];
            }, $landlordListings),
            "statistics" => [
                "total_landlords" => sprintf("%02d",$lynx->countLandlord($agentID))
            ]
        ]);

    }
    private static function NewPropertyOwner($lynx,$userName,$device_id,$title,$fNamePart,$lNamePart,$phonePart,$idTypePart,$idNoPart,$addressPart,$file){

        if (!$lynx->check_username($userName)) {
            session_destroy();
            $lynx->encodeToJson("088", "Invalid user session");
            exit();
        }

        $user_device_id = $lynx->get_user_data("users", "email='$userName'", "device_id");
        if ($user_device_id !== $device_id) {
            session_destroy();
            $lynx->encodeToJson("083", "Unauthorized Device");
            exit();
        }

        if ($lynx->checkLandlord($phonePart)) {
            session_destroy();
            $lynx->encodeToJson("044", "Property Owner already exists");
            exit();
        }

        if (!isset($file)) {
            session_destroy();
            $lynx->encodeToJson("013", "Image file invalid or empty");
            exit();
        }

        $uploadDir = "../assets/media/property_owner/";
        if (!file_exists($uploadDir)) {
            session_destroy();
            $lynx->encodeToJson("014", "File destination not found",[
                "upload Dir" => $uploadDir,
            ]);
        }

        $filename = basename($file["name"]);
        $targetFile = $uploadDir . $filename;
        $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

        $allowedTypes = ['jpg', 'jpeg', 'png', 'webp'];
        if (!in_array($fileType, $allowedTypes)) {
            session_destroy();
            $lynx->encodeToJson("016", "Unsupported File Type");
            exit;
        }
        $agent_Id = $lynx->get_user_data("users", "email='$userName'", "id");
        if (move_uploaded_file($file["tmp_name"], $targetFile)) {
            $imgInsert = $lynx->insert_new_property_owner($title,$fNamePart,$lNamePart,$phonePart,$idTypePart,$idNoPart,$addressPart,$filename,$agent_Id);
            if ($imgInsert) {

                $api_key = "54d93ni!f5uqmrmlcsks_@xgv9w(5ve9rfqsaq!k2900tkb)aujl__3(a5!#2to#";
                $sender_id = "RENTDIRECT";
                $api_url = "https://sms.nalosolutions.com/smsbackend/Resl_Nalo/send-message/";

                $otpMSG = "Hello ".$title." ".$fNamePart."\nYour Rent Direct Property Owners account has been successfully created. You will be notified once your account has been verified.";
                $postData = [
                    "key" => $api_key,
                    "sender_id" => $sender_id,
                    "message" => $otpMSG,
                    "msisdn" => $phonePart
                ];

                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $api_url);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

                $response = curl_exec($ch);
                curl_close($ch);

                $lynx->encodeToJson("-1", "New Property Owner Successfully Created.",[
                    "filename" => basename($targetFile),
                    "message" => "Successful Added a new property owner",
                    "url" => "https://rentdirectgh.com/assets/media/property_owner/" . basename($targetFile),
                    "SMS_Message" => [$response]
                ]);
            }else{
                $lynx->encodeToJson("127", "Unable to create new property listing.",[
                    "error" => "data insert error",
                ]);
            }
        } else {
            $lynx->encodeToJson("018", "Unable to upload file");
        }

    }
    private static function AgentListData($lynx,$userName,$device_id){
        if (!$lynx->check_username($userName)) {
            session_destroy();
            $lynx->encodeToJson("088", "Invalid user session");
            exit();
        }

        $user_device_id = $lynx->get_user_data("users", "email='$userName'", "device_id");
        if ($user_device_id !== $device_id) {
            session_destroy();
            $lynx->encodeToJson("083", "Unauthorized Device");
            exit();
        }

// Get agent ID
        $agentID = $lynx->get_user_data("users", "email='$userName'", "id");

        $agentListings = $lynx->get_all_data("listing", "listed_by='$agentID' AND verified='1' ORDER BY id DESC", "*");
        $pendingListings = $lynx->get_all_data("listing", "listed_by='$agentID' AND verified='0' ORDER BY id DESC", "*");

        $agentListing = $agentListings[0] ?? null;
        $pendingList = $pendingListings[0] ?? null;


        $lynx->encodeToJson("-1", "Successful", [
            "listing_details" => array_map(function ($listing) use ($lynx) {
                $cityName = $lynx->get_user_data("cities", "id='{$listing['city_id']}'", "name");
                $listTYP_name = $lynx->get_user_data("listingTYP", "id='{$listing['listingTYP']}'", "name");
                $listIMG = $lynx->get_user_data("listingPhotos", "rental_id='{$listing['id']}'", "img_url");
                return [
                    "listing_id" => $listing['id'],
                    "listIMG" => "https://rentdirectgh.com/public/content/uploads/2015/04/" . $listIMG,
                    "listingTYP" => $listing['listingTYP'],
                    "listTYP_name" => $listTYP_name,
                    "title" => $listing['title'],
                    "city_id" => $listing['city_id'],
                    "city_name" => $cityName,
                    "area" => $listing['area'],
                    "amount" => $listing['amount'],
                    "property_size" => $listing['property_size'],
                    "bedrooms" => $listing['bedrooms'],
                    "bathrooms" => $listing['bathrooms'],
                    "wardrobe" => $listing['wardrobe'],
                    "kitchens" => $listing['kitchens'],
                    "kitchen_wall_cabinet" => $listing['kitchen_wall_cabinet'],
                    "car_park" => $listing['car_park'],
                    "gate_security" => $listing['gate_security'],
                    "air_conditioner" => $listing['air_conditioner'],
                    "bathroom_water_heating" => $listing['bathroom_water_heating'],
                    "washing_lines" => $listing['washing_lines'],
                    "elevator_in_building" => $listing['evevator_in_building'],
                    "ecg_meterTYP" => $listing['ecg_meterTYP'],
                    "water_meterTYP" => $listing['water_meterTYP'],
                    "phone_line" => $listing['phone_line'],
                    "pool" => $listing['pool'],
                    "wheelchair_accessible" => $listing['wheelchair_accessible'],
                    "garden_n_backyard" => $listing['garden_n_backyard'],
                    "front_porch" => $listing['front_porch'],
                    "allow_pets" => $listing['allow_pets'],
                    "allow_smoking" => $listing['allow_smoking'],
                    "start_rating" => $listing['start_rating'],
                    "advance" => $listing['advance'],
                    "updated_at" => $listing['updated_at']
                ];
            }, $agentListings),
            "statistics" => [
                "total_list" => sprintf("%02d",$lynx->countAgentList($agentID)),
                "total_pending" => sprintf("%02d",$lynx->countPendingList($agentID))
            ],
            "pending_listing" => array_map(function ($pendingList) use ($lynx) {

                $cityName = $lynx->get_user_data("cities", "id='{$pendingList['city_id']}'", "name");
                $listTYP_name = $lynx->get_user_data("listingTYP", "id='{$pendingList['listingTYP']}'", "name");
                $listIMG = $lynx->get_user_data("listingPhotos", "rental_id='{$pendingList['id']}'", "img_url");
                return [
                    "listing_id" => $pendingList['id'],
                    "listIMG" => "https://rentdirectgh.com/public/content/uploads/2015/04/" . $listIMG,
                    "listingTYP" => $pendingList['listingTYP'],
                    "listTYP_name" => $listTYP_name,
                    "title" => $pendingList['title'],
                    "city_id" => $pendingList['city_id'],
                    "city_name" => $cityName,
                    "area" => $pendingList['area'],
                    "amount" => $pendingList['amount'],
                    "property_size" => $pendingList['property_size'],
                    "bedrooms" => $pendingList['bedrooms'],
                    "bathrooms" => $pendingList['bathrooms'],
                    "wardrobe" => $pendingList['wardrobe'],
                    "kitchens" => $pendingList['kitchens'],
                    "kitchen_wall_cabinet" => $pendingList['kitchen_wall_cabinet'],
                    "car_park" => $pendingList['car_park'],
                    "gate_security" => $pendingList['gate_security'],
                    "air_conditioner" => $pendingList['air_conditioner'],
                    "bathroom_water_heating" => $pendingList['bathroom_water_heating'],
                    "washing_lines" => $pendingList['washing_lines'],
                    "elevator_in_building" => $pendingList['evevator_in_building'],
                    "ecg_meterTYP" => $pendingList['ecg_meterTYP'],
                    "water_meterTYP" => $pendingList['water_meterTYP'],
                    "phone_line" => $pendingList['phone_line'],
                    "pool" => $pendingList['pool'],
                    "wheelchair_accessible" => $pendingList['wheelchair_accessible'],
                    "garden_n_backyard" => $pendingList['garden_n_backyard'],
                    "front_porch" => $pendingList['front_porch'],
                    "allow_pets" => $pendingList['allow_pets'],
                    "allow_smoking" => $pendingList['allow_smoking'],
                    "start_rating" => $pendingList['start_rating'],
                    "advance" => $pendingList['advance'],
                    "updated_at" => $pendingList['updated_at']
                ];
            }, $pendingListings)
        ]);

    }
}