<?php

class lynx_class {
    private $service_key = "RENT:DIRECT:125IK46UI35EB7OM8567VSG64GHS8IA8XW20PL2OE:GHX77GW6T2L639"; // Use env() in production
    private $conn;

    public function __construct() {
        require_once "../config/dbconnect.php";
        $this->conn = $conn;
    }

    /**
     * Extract Bearer token from Authorization header
     */
    public function getAuthorizationHeader(){
        $headers = null;

        if (isset($_SERVER['Authorization'])) {
            $headers = trim($_SERVER["Authorization"]);
        } elseif (isset($_SERVER['HTTP_AUTHORIZATION'])) {
            $headers = trim($_SERVER["HTTP_AUTHORIZATION"]);
        } elseif (function_exists('apache_request_headers')) {
            $requestHeaders = apache_request_headers();
            if (isset($requestHeaders['Authorization'])) {
                $headers = trim($requestHeaders['Authorization']);
            }
        }

        return $headers;
    }
    public function getBearerToken() {
        $headers = $this->getAuthorizationHeader();
        if (!empty($headers) && preg_match('/Bearer\s(\S+)/', $headers, $matches)) {
            return $matches[1];
        }
        return null;
    }

    /**
     * Check if username exists
     */
    public function check_username($r_user_name) {
        $stmt = $this->conn->prepare("SELECT COUNT(id) AS total_count FROM users WHERE email = ?");
        $stmt->bind_param("s", $r_user_name);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        return $row['total_count'] > 0;
    }
    public function checkLandlord($phoneNo) {
        $stmt = $this->conn->prepare("SELECT COUNT(id) AS total_count FROM property_owners WHERE phoneNo = ?");
        $stmt->bind_param("s", $phoneNo);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        return $row['total_count'] > 0;
    }
    public function check_property_id($property_id) {
        $stmt = $this->conn->prepare("SELECT COUNT(id) AS total_count FROM listing WHERE property_id = ?");
        $stmt->bind_param("s", $property_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        return $row['total_count'] > 0;
    }

    public function count2DayList($agentID) {
        $stmt = $this->conn->prepare(" SELECT COUNT(id) AS total_count FROM listing WHERE DATE(created_at) = CURDATE() AND listed_by = ?");
        $stmt->bind_param("s", $agentID);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        return $row['total_count'] ?? 0;
    }
    public function countAgentList($agentID) {
        $stmt = $this->conn->prepare(" SELECT COUNT(id) AS total_count FROM listing WHERE verified='1'  AND listed_by = ?");
        $stmt->bind_param("s", $agentID);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        return $row['total_count'] ?? 0;
    }
    public function countPendingList($agentID) {
        $stmt = $this->conn->prepare(" SELECT COUNT(id) AS total_count FROM listing WHERE verified='0'  AND listed_by = ?");
        $stmt->bind_param("s", $agentID);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        return $row['total_count'] ?? 0;
    }
    public function countLandlord($agentID) {
        $stmt = $this->conn->prepare("SELECT COUNT(id) AS total_count FROM property_owners WHERE agent_id = ?");
        $stmt->bind_param("s", $agentID);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        return $row['total_count'] ?? 0;
    }
    public function countProperties($landlordID) {
        $stmt = $this->conn->prepare("SELECT COUNT(id) AS total_count FROM listing WHERE property_owner_id = ?");
        $stmt->bind_param("s", $landlordID);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        return $row['total_count'] ?? 0;
    }

    /**
     * Get agent login data by username
     */
    public function get_agent_log_data($r_user_name) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $r_user_name);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            $data = [
                "id" => $row['id'],
                "user_name" => $row['username'],
                "fName" => $row['fName'],
                "lName" => $row['lName'],
                "t_pin" => $row['pass'],
                "user_role" => $row['role'],
                "avatar" => $row['profile_photo'],
            ];

            $this->encodeToJson("-1", "Connection successful.", $data);
        } else {
            $this->encodeToJson("005", "User not found.");
        }
    }

    /**
     * Return static service token
     */
    public function serviceKey() {
        return $this->service_key;
    }

    /**
     * Encode data as JSON and terminate
     */
    public function encodeToJson($code = "000", $message = "", $data = []) {
        $responses = [
            "-1" => "Success",
            "005" => "Unauthorized Access",
            "007" => "Invalid Action",
            "008" => "Missing Parameters",
            "999" => "Unknown Error"
        ];

        $response = [
            "responseCode" => $code,
            "message" => $message ?: ($responses[$code] ?? "Undefined status code"),
            "data" => $data
        ];

        echo json_encode($response);
        exit;
    }

    /**
     * Sanitize user input
     */
    public function sanitize($input) {
        return htmlspecialchars(strip_tags(trim($input)));
    }
    /**
     * Log messages to file
     */
    public function log($message, $type = "general") {
        $logfile = __DIR__ . "/../logs/{$type}_log.txt";
        $entry = "[" . date('Y-m-d H:i:s') . "] " . $message . PHP_EOL;
        file_put_contents($logfile, $entry, FILE_APPEND);
    }
    /**
     * Get specific column value from row
     */
    public function get_user_data($table, $condition, $return_value) {
        $query = "SELECT * FROM $table WHERE $condition LIMIT 1";
        $result = $this->conn->query($query);

        if ($result && $row = $result->fetch_assoc()) {
            return $return_value === '*' ? $row : ($row[$return_value] ?? null);
        }

        return null;
    }
    public function get_all_data($table, $condition, $return_value, $limit="") {
        $query = "SELECT * FROM $table WHERE $condition $limit";

        $result = $this->conn->query($query);

        if (!$result) {
            die("Query Error: " . $this->conn->error);
        }

        $data = [];

        while ($row = $result->fetch_assoc()) {
            $data[] = ($return_value === '*') ? $row : ($row[$return_value] ?? null);
        }

//        print_r($data); // To test result
        return $data;
    }
    public function insert_new_property($property_id, $user_id, $title, $property_size, $price_per_month, $address, $longitude, $latitude, $packing_space, $property_owner_id, $category_id, $city_id, $listing_typ_id, $bedrooms, $bathrooms, $ac, $celling_fan, $kitchens, $kitchen_wall_cabinet, $water_meter_typ, $ecg_meter_typ, $wardrobe, $advance_period, $has_gate, $has_water_storage, $has_water_heater, $has_wash_line, $has_elevator, $has_phone_line, $has_pool, $has_wheelchair, $has_garden, $has_porch, $pet_allowed, $smoking_allowed){

        $sql = "INSERT INTO listing (
        property_owner_id, listingTYP, title, city_id, area, address, longitude, latidute,
        amount, category_id, property_id, property_size, bedrooms, bathrooms, wardrobe, kitchens,
        kitchen_wall_cabinet, car_park, gate_security, air_conditioner, celling_fan, water_storage,
        bathroom_water_heating, washing_lines, evevator_in_building, ecg_meterTYP,
        water_meterTYP, phone_line, pool, wheelchair_accessible, garden_n_backyard,
        front_porch, allow_pets, allow_smoking, listed_by, advance
    ) VALUES (
        ?, ?, ?, ?, ?, ?, ?, ?,
        ?, ?, ?, ?, ?, ?, ?, ?,
        ?, ?, ?, ?, ?, ?,
        ?, ?, ?, ?,
        ?, ?, ?, ?, ?,
        ?, ?, ?, ?, ?
    )";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            die("Prepare failed: " . $this->conn->error);
        }

        $stmt->bind_param(
            "iisissdddisdiiiiiisiiiiiissiiiiiiiis",
            $property_owner_id, $listing_typ_id, $title, $city_id, $address, $address, $longitude, $latitude,
            $price_per_month, $category_id, $property_id, $property_size, $bedrooms, $bathrooms, $wardrobe, $kitchens,
            $kitchen_wall_cabinet, $packing_space, $has_gate, $ac, $celling_fan,$has_water_storage,
            $has_water_heater, $has_wash_line, $has_elevator, $ecg_meter_typ,
            $water_meter_typ, $has_phone_line, $has_pool, $has_wheelchair, $has_garden,
            $has_porch, $pet_allowed, $smoking_allowed, $user_id, $advance_period
        );

        if ($stmt->execute()) {
            return true;
        } else {
            echo "Execute failed: " . $stmt->error;
            return false;
        }
    }
    public function insert_property_identifier($propertyId,$filename) {

        $sql = "INSERT INTO listingPhotos (rental_id,img_url,publish) VALUES (?, ?, 1)";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {die("Prepare failed: " . $this->conn->error);}
        $stmt->bind_param("is",$propertyId,$filename);

        if ($stmt->execute()) {
            $stmt->close();
            $this->conn->close();
            return true;
        } else {
            echo "Execute failed: " . $stmt->error;
            $stmt->close();
            $this->conn->close();
            return false;
        }
    }
    public function get_last_property_id() {
        $query = "SELECT id FROM listing ORDER BY id DESC LIMIT 1";
        $result = $this->conn->query($query);
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            return $row['id'];
        }
        return null;
    }
    public function insert_new_property_owner($title,$fNamePart,$lNamePart,$phonePart,$idTypePart,$idNoPart,$addressPart,$filename,$agent_Id) {

        $sql = "INSERT INTO property_owners (title,fName,lName,phoneNo,idTYP,idNo,residence_address,profileIMG,agent_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {die("Prepare failed: " . $this->conn->error);}
        $stmt->bind_param("sssssssss",$title,$fNamePart,$lNamePart,$phonePart,$idTypePart,$idNoPart,$addressPart,$filename,$agent_Id);

        if ($stmt->execute()) {
            $stmt->close();
            $this->conn->close();
            return true;
        } else {
            echo "Execute failed: " . $stmt->error;
            $stmt->close();
            $this->conn->close();
            return false;
        }
    }
}
