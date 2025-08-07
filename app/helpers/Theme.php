<?php
/**
 * HTML Theme Generator
 *
 * Improved version with better security, consistency, and modern practices
 */
class Theme
{
    protected $html5 = true;
    protected $language = 'en';
    protected $direction = 'ltr';
    protected $dbLink = "../config/dbconnect.php";

    public function __construct(string $language = 'en', string $direction = 'ltr', bool $html5 = true)
    {
        $this->language = htmlspecialchars($language, ENT_QUOTES, 'UTF-8');
        $this->direction = in_array(strtolower($direction), ['ltr', 'rtl']) ? $direction : 'ltr';
        $this->html5 = $html5;
    }

    public function get_data($table, $where, $return_value, $order = false) {
        include "$this->dbLink";

        // Ensure `$table` and `$return_value` are sanitized to prevent SQL injection.
        $table = mysqli_real_escape_string($conn, $table);
        $return_value = mysqli_real_escape_string($conn, $return_value);

        // Construct the SQL query with optional ordering.
        $query = "SELECT * FROM `$table` WHERE $where";
        if ($order) {
            $query .= " ORDER BY $order";
        }

        $result = mysqli_query($conn, $query);
        if (!$result) {
            error_log("Query failed: " . mysqli_error($conn));
            return false;
        }
        $row = mysqli_fetch_assoc($result);
        return $row[$return_value] ?? false;
    }

    // Document Structure Methods
    public function startDocument(): void
    {
        echo $this->html5
            ? '<!DOCTYPE html>'
            : '<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">';
        $this->openHtmlTag();
    }

    public function openHtmlTag(): void
    {
        echo sprintf(
            '<html lang="%s" dir="%s">',
            $this->language,
            $this->direction
        );
    }

    public function closeHtmlTag(): void
    {
        echo '</html>';
    }

    // Head Section Methods
    public function startHead(array $attributes = []): void
    {
        echo '<head';
        $this->renderAttributes($attributes);
        echo '>';
    }

    public function setTitle(string $title): void
    {
        echo '<title>' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '</title>';
    }

    public function endHead(): void
    {
        echo '</head>';
    }

    // Body Section Methods
    public function startBody(array $attributes = []): void
    {
        echo '<body';
        $this->renderAttributes($attributes);
        echo '>';
    }

    public function endBody(): void
    {
        echo '</body>';
    }

    // Structural Elements
    public function openHeader(array $attributes = []): void
    {
        echo '<header';
        $this->renderAttributes($attributes);
        echo '>';
    }

    public function closeHeader(): void
    {
        echo '</header>';
    }

    public function openFooter(array $attributes = []): void
    {
        echo '<footer';
        $this->renderAttributes($attributes);
        echo '>';
    }

    public function closeFooter(): void
    {
        echo '</footer>';
    }

    public function openSection(array $attributes = []): void
    {
        echo '<section';
        $this->renderAttributes($attributes);
        echo '>';
    }

    public function closeSection(): void
    {
        echo '</section>';
    }

    public function openDiv(array $attributes = []): void
    {
        echo '<div';
        $this->renderAttributes($attributes);
        echo '>';
    }

    public function closeDiv(int $block = 1): void
    {
        echo str_repeat('</div>', $block);
    }

    public function openUl(array $attributes = []): void
    {
        echo '<ul';
        $this->renderAttributes($attributes);
        echo '>';
    }

    public function closeUl(): void
    {
        echo '</ul>';
    }

    // Helper Methods
    public function setActive(string $pageName): string
    {
        $currentPage = pathinfo($_SERVER['PHP_SELF'], PATHINFO_FILENAME);
        return $pageName === $currentPage ? 'current-menu-item' : '';
    }

    protected function renderAttributes(array $attributes): void
    {
        foreach ($attributes as $name => $value) {
            if (is_bool($value) && $value) {
                echo ' ' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
            } elseif (!is_bool($value)) {
                echo sprintf(
                    ' %s="%s"',
                    htmlspecialchars($name, ENT_QUOTES, 'UTF-8'),
                    htmlspecialchars($value, ENT_QUOTES, 'UTF-8')
                );
            }
        }
    }

    public function countListing($city_ID) {
        include "$this->dbLink";

        // Use prepared statement to prevent SQL injection
        $query = "SELECT COUNT(id) AS inDATA FROM listing WHERE city_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $city_ID);
        $stmt->execute();

        // Check for errors in the query execution
        if ($stmt->errno) {
            // Handle the error appropriately (log it, throw an exception, etc.)
            // Example: error_log("Database error: " . $stmt->error);
            $stmt->close();
            $conn->close();
            return false;
        }

        // Get the result
        $result = $stmt->get_result();
        $userData = mysqli_fetch_assoc($result);

        // Close the statement and the database connection
        $stmt->close();
        $conn->close();

        // Check if a record was found
        return ($userData['inDATA'] > 0);
    }
    public function countPhotos($listingID) {
        include "$this->dbLink";

        // Use prepared statement to prevent SQL injection
        $query = "SELECT COUNT(id) AS inDATA FROM listingPhotos WHERE rental_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $listingID);
        $stmt->execute();
        if ($stmt->errno) {
            $stmt->close();
            $conn->close();
            return 0;
        }
        $result = $stmt->get_result();
        $userData = mysqli_fetch_assoc($result);
        $stmt->close();
        $conn->close();

        return ($userData['inDATA']);
    }
    public function countListingTYP($typ_id) {
        include "$this->dbLink";

        // Use prepared statement to prevent SQL injection
        $query = "SELECT COUNT(id) AS inDATA FROM listing WHERE listingTYP = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $typ_id);
        $stmt->execute();

        // Check for errors in the query execution
        if ($stmt->errno) {
            // Handle the error appropriately (log it, throw an exception, etc.)
            // Example: error_log("Database error: " . $stmt->error);
            $stmt->close();
            $conn->close();
            return false;
        }

        // Get the result
        $result = $stmt->get_result();
        $userData = mysqli_fetch_assoc($result);

        // Close the statement and the database connection
        $stmt->close();
        $conn->close();

        // Check if a record was found
        return ($userData['inDATA'] > 0);
    }
    // Back-to-top button
    public function backToTop(string $id = 'back-to-top', string $class = 'back-to-top'): void
    {
        $this->openDiv(['id' => $id, 'class' => $class]);
        $this->closeDiv();
    }
    public function getDefaultLocation($city,$apartmentTYP,$roomNumber){
        include "$this->dbLink";
        if ($city !="" && $apartmentTYP =="" && $roomNumber ==""){
            $general_latitude = $this->get_data("cities","name='$city'","latitude");
            $general_longitude = $this->get_data("cities","name='$city'","longitude");
            $city_id = $this->get_data("cities","name='$city'","id");
            ?>
            googlecode_regular_vars = {
            "general_latitude": "<?php echo $general_latitude?>",
            "general_longitude": "<?php echo $general_longitude?>",
            "path": "",
            "markers": "[]",
            "idx_status": "0",
            "page_custom_zoom": "15",
            "generated_pins": "1",
            "on_demand_pins": "no"
            };
            <?php if ($this->countListing($city_id)){?>
            googlecode_regular_vars2 = {"markers2": "[<?php $this->geoListing($city_id);?>]"};
            <?php }
        }else if ($city =="" && $apartmentTYP !="" && $roomNumber ==""){
            $general_latitude = "5.5590832764089395"; //accra
            $general_longitude = "-0.18762891574188084";
            $listingTYP_ID = $this->get_data("listingTYP","name='$apartmentTYP'","id");
            ?>
            googlecode_regular_vars = {
            "general_latitude": "<?php echo $general_latitude?>",
            "general_longitude": "<?php echo $general_longitude?>",
            "path": "",
            "markers": "[]",
            "idx_status": "0",
            "page_custom_zoom": "15",
            "generated_pins": "1",
            "on_demand_pins": "no"
            };
            <?php if ($this->countListingTYP($listingTYP_ID)){?>
                googlecode_regular_vars2 = {"markers2": "[<?php $this->geoListingByTYP($listingTYP_ID);?>]"};
            <?php }
        }else if ($city =="" && $apartmentTYP =="" && $roomNumber !=""){
            $general_latitude = "5.5590832764089395"; //accra
            $general_longitude = "-0.18762891574188084";

            ?>
            googlecode_regular_vars = {
            "general_latitude": "<?php echo $general_latitude?>",
            "general_longitude": "<?php echo $general_longitude?>",
            "path": "",
            "markers": "[]",
            "idx_status": "0",
            "page_custom_zoom": "15",
            "generated_pins": "1",
            "on_demand_pins": "no"
            };
            <?php if ($roomNumber){?>
                googlecode_regular_vars2 = {"markers2": "[<?php $this->geoListingByRoom($roomNumber);?>]"};
            <?php }
        }else if ($city !="" && $apartmentTYP !="" && $roomNumber !=""){
            $general_latitude = $this->get_data("cities","name='$city'","latitude");
            $general_longitude = $this->get_data("cities","name='$city'","longitude");
            $city_id = $this->get_data("cities","name='$city'","id");
            $listingTYP_ID = $this->get_data("listingTYP","name='$apartmentTYP'","id");

            ?>
            googlecode_regular_vars = {
            "general_latitude": "<?php echo $general_latitude?>",
            "general_longitude": "<?php echo $general_longitude?>",
            "path": "",
            "markers": "[]",
            "idx_status": "0",
            "page_custom_zoom": "15",
            "generated_pins": "1",
            "on_demand_pins": "no"
            };
            googlecode_regular_vars2 = {"markers2": "[<?php $this->geoListingAll($city_id,$listingTYP_ID,$roomNumber);?>]"};

            <?php
        }else if ($city !="" && $apartmentTYP !="" && $roomNumber ==""){
            $general_latitude = $this->get_data("cities","name='$city'","latitude");
            $general_longitude = $this->get_data("cities","name='$city'","longitude");
            $city_id = $this->get_data("cities","name='$city'","id");
            $listingTYP_ID = $this->get_data("listingTYP","name='$apartmentTYP'","id");

            ?>
            googlecode_regular_vars = {
            "general_latitude": "<?php echo $general_latitude?>",
            "general_longitude": "<?php echo $general_longitude?>",
            "path": "",
            "markers": "[]",
            "idx_status": "0",
            "page_custom_zoom": "15",
            "generated_pins": "1",
            "on_demand_pins": "no"
            };
            googlecode_regular_vars2 = {"markers2": "[<?php $this->geoListingCA($city_id,$listingTYP_ID);?>]"};
            <?php
        }else if ($city !="" && $apartmentTYP =="" && $roomNumber !=""){
            $general_latitude = $this->get_data("cities","name='$city'","latitude");
            $general_longitude = $this->get_data("cities","name='$city'","longitude");
            $city_id = $this->get_data("cities","name='$city'","id");
            ?>
            googlecode_regular_vars = {
            "general_latitude": "<?php echo $general_latitude?>",
            "general_longitude": "<?php echo $general_longitude?>",
            "path": "",
            "markers": "[]",
            "idx_status": "0",
            "page_custom_zoom": "15",
            "generated_pins": "1",
            "on_demand_pins": "no"
            };
            googlecode_regular_vars2 = {"markers2": "[<?php $this->geoListingCR($city_id,$roomNumber);?>]"};

            <?php
        }else if ($city =="" && $apartmentTYP !="" && $roomNumber !=""){
            $general_latitude = $this->get_data("cities","name='$city'","latitude");
            $general_longitude = $this->get_data("cities","name='$city'","longitude");

            $listingTYP_ID = $this->get_data("listingTYP","name='$apartmentTYP'","id");

            ?>
            googlecode_regular_vars = {
            "general_latitude": "<?php echo $general_latitude?>",
            "general_longitude": "<?php echo $general_longitude?>",
            "path": "",
            "markers": "[]",
            "idx_status": "0",
            "page_custom_zoom": "15",
            "generated_pins": "1",
            "on_demand_pins": "no"
            };
            googlecode_regular_vars2 = {"markers2": "[<?php $this->geoListingAR($listingTYP_ID,$roomNumber);?>]"};

            <?php
        }else{
            $general_latitude = "5.5590832764089395"; //accra
            $general_longitude = "-0.18762891574188084";
            ?>
            googlecode_regular_vars = {
            "general_latitude": "<?php echo $general_latitude?>",
            "general_longitude": "<?php echo $general_longitude?>",
            "path": "",
            "markers": "[]",
            "idx_status": "0",
            "page_custom_zoom": "15",
            "generated_pins": "1",
            "on_demand_pins": "no"
            };

            googlecode_regular_vars2 = {"markers2": "[<?php $this->geoListing('');?>]"};
            <?php
        }
    }
    public function geoListing($cityID=""){
        include "$this->dbLink";
        if ($cityID != ""){
            $x = mysqli_query($conn, "SELECT * FROM listing WHERE city_id = '$cityID' AND verified='1'");
        }else{
            $x = mysqli_query($conn, "SELECT * FROM listing  WHERE verified='1'");
        }

        $listings = [];

        while ($h = mysqli_fetch_array($x)) {
            $photo = $this->get_data("listingPhotos","rental_id='{$h['id']}' AND default_photo='1'","img_url");
            $name = addslashes($h["title"]);
            $lat = $h["latidute"]; // Replace with dynamic if needed
            $lng = $h["longitude"]; // Replace if needed
            $area = $h["area"];
            $bedrooms = $h["bedrooms"];
            $bathrooms = $h["bathrooms"];
            $cityName = $this->get_data("cities","id='$h[city_id]'","name");
            $img = "../public/content/uploads/2015/04/".$photo;
            $rawPrice = (float)$h["amount"]; // or adjust to your field
            $price = "GHs " . number_format($rawPrice, 0);
            $category_id = $h["category_id"];
            if ($category_id == "1"){
                $cateTYP = "RENTALS";
                $prettyPrice = number_format($rawPrice, 0, '.', ',') . ".00 GHs <div>For Rent</div>";
            }else if ($category_id == "2"){
                $cateTYP = "FOR SALE";
                $prettyPrice = number_format($rawPrice, 0, '.', ',') . ".00 GHs <div>For Sale</div>";
            }


            $listings[] = "[\\\"$name\\\",\\\"$lng\\\",\\\"$lat\\\",1,\\\"$img\\\",\\\"$price\\\",\\\"null\\\",\\\"null\\\",\\\"null\\\",\\\"view_property?vm={$h["id"]}\\\",null,\\\"null\\\",\\\"null\\\",$rawPrice,\\\"$bedrooms\\\",\\\"$bathrooms\\\",\\\"null\\\",\\\"$cityName\\\",\\\"$area\\\",\\\"$cateTYP\\\",\\\"$prettyPrice\\\"]";
        }

        echo implode(",", $listings);
    }
    public function geoListingByTYP($typ_id){
        include "$this->dbLink";
        $x = mysqli_query($conn, "SELECT * FROM listing WHERE listingTYP = '$typ_id' AND verified='1'");

        $listings = [];

        while ($h = mysqli_fetch_array($x)) {
            $photo = $this->get_data("listingPhotos","rental_id='{$h['id']}' AND default_photo='1'","img_url");
            $name = addslashes($h["title"]);
            $lat = $h["latidute"]; // Replace with dynamic if needed
            $lng = $h["longitude"]; // Replace if needed
            $area = $h["area"];
            $bedrooms = $h["bedrooms"];
            $bathrooms = $h["bathrooms"];
            $cityName = $this->get_data("cities","id='$h[city_id]'","name");
            $img = "../public/content/uploads/2015/04/".$photo;
            $rawPrice = (float)$h["amount"]; // or adjust to your field
            $price = "GHs " . number_format($rawPrice, 0);
            $prettyPrice = number_format($rawPrice, 0, '.', ',') . ".00 GHs <div>A Month</div>";

            $listings[] = "[\\\"$name\\\",\\\"$lng\\\",\\\"$lat\\\",1,\\\"$img\\\",\\\"$price\\\",\\\"null\\\",\\\"null\\\",\\\"null\\\",\\\"view_property?vm={$h["id"]}\\\",null,\\\"null\\\",\\\"null\\\",$rawPrice,\\\"$bedrooms\\\",\\\"$bathrooms\\\",\\\"null\\\",\\\"$cityName\\\",\\\"$area\\\",\\\"verified\\\",\\\"$prettyPrice\\\"]";
        }

        echo implode(",", $listings);
    }
    public function geoListingByRoom($roomCount){
        include "$this->dbLink";
        $x = mysqli_query($conn, "SELECT * FROM listing WHERE bedrooms = '$roomCount' AND verified='1'");

        $listings = [];

        while ($h = mysqli_fetch_array($x)) {
            $photo = $this->get_data("listingPhotos","rental_id='{$h['id']}' AND default_photo='1'","img_url");
            $name = addslashes($h["title"]);
            $lat = $h["latidute"]; // Replace with dynamic if needed
            $lng = $h["longitude"]; // Replace if needed
            $area = $h["area"];
            $bedrooms = $h["bedrooms"];
            $bathrooms = $h["bathrooms"];
            $cityName = $this->get_data("cities","id='{$h['city_id']}'","name");
            $img = "../public/content/uploads/2015/04/".$photo;
            $rawPrice = (float)$h["amount"]; // or adjust to your field
            $price = "GHs " . number_format($rawPrice, 0);
            $prettyPrice = number_format($rawPrice, 0, '.', ',') . ".00 GHs <div>A Month</div>";

            $listings[] = "[\\\"$name\\\",\\\"$lng\\\",\\\"$lat\\\",1,\\\"$img\\\",\\\"$price\\\",\\\"null\\\",\\\"null\\\",\\\"null\\\",\\\"view_property?vm={$h["id"]}\\\",null,\\\"null\\\",\\\"null\\\",$rawPrice,\\\"$bedrooms\\\",\\\"$bathrooms\\\",\\\"null\\\",\\\"$cityName\\\",\\\"$area\\\",\\\"verified\\\",\\\"$prettyPrice\\\"]";
        }

        echo implode(",", $listings);
    }
    public function geoListingAll($city_id,$listingTYP_ID,$roomNumber){
        include "$this->dbLink";
        $x = mysqli_query($conn, "SELECT * FROM listing WHERE bedrooms = '$roomNumber' AND city_id='$city_id' AND listingTYP = '$listingTYP_ID' AND verified='1'");

        $listings = [];

        while ($h = mysqli_fetch_array($x)) {
            $photo = $this->get_data("listingPhotos","rental_id='{$h['id']}' AND default_photo='1'","img_url");
            $name = addslashes($h["title"]);
            $lat = $h["latidute"]; // Replace with dynamic if needed
            $lng = $h["longitude"]; // Replace if needed
            $area = $h["area"];
            $bedrooms = $h["bedrooms"];
            $bathrooms = $h["bathrooms"];
            $cityName = $this->get_data("cities","id='{$h['city_id']}'","name");
            $img = "../public/content/uploads/2015/04/".$photo;
            $rawPrice = (float)$h["amount"]; // or adjust to your field
            $price = "GHs " . number_format($rawPrice, 0);
            $prettyPrice = number_format($rawPrice, 0, '.', ',') . ".00 GHs <div>A Month</div>";

            $listings[] = "[\\\"$name\\\",\\\"$lng\\\",\\\"$lat\\\",1,\\\"$img\\\",\\\"$price\\\",\\\"null\\\",\\\"null\\\",\\\"null\\\",\\\"view_property?vm={$h["id"]}\\\",null,\\\"null\\\",\\\"null\\\",$rawPrice,\\\"$bedrooms\\\",\\\"$bathrooms\\\",\\\"null\\\",\\\"$cityName\\\",\\\"$area\\\",\\\"verified\\\",\\\"$prettyPrice\\\"]";
        }

        echo implode(",", $listings);
    }
    public function geoListingCA($city_id,$listingTYP_ID){
        include "$this->dbLink";
        $x = mysqli_query($conn, "SELECT * FROM listing WHERE city_id='$city_id' AND listingTYP = '$listingTYP_ID' AND verified='1'");

        $listings = [];

        while ($h = mysqli_fetch_array($x)) {
            $photo = $this->get_data("listingPhotos","rental_id='{$h['id']}' AND default_photo='1'","img_url");
            $name = addslashes($h["title"]);
            $lat = $h["latidute"]; // Replace with dynamic if needed
            $lng = $h["longitude"]; // Replace if needed
            $area = $h["area"];
            $bedrooms = $h["bedrooms"];
            $bathrooms = $h["bathrooms"];
            $cityName = $this->get_data("cities","id='{$h['city_id']}'","name");
            $img = "../public/content/uploads/2015/04/".$photo;
            $rawPrice = (float)$h["amount"]; // or adjust to your field
            $price = "GHs " . number_format($rawPrice, 0);
            $prettyPrice = number_format($rawPrice, 0, '.', ',') . ".00 GHs <div>A Month</div>";

            $listings[] = "[\\\"$name\\\",\\\"$lng\\\",\\\"$lat\\\",1,\\\"$img\\\",\\\"$price\\\",\\\"null\\\",\\\"null\\\",\\\"null\\\",\\\"view_property?vm={$h["id"]}\\\",null,\\\"null\\\",\\\"null\\\",$rawPrice,\\\"$bedrooms\\\",\\\"$bathrooms\\\",\\\"null\\\",\\\"$cityName\\\",\\\"$area\\\",\\\"verified\\\",\\\"$prettyPrice\\\"]";
        }

        echo implode(",", $listings);
    }
    public function geoListingCR($city_id,$roomNumber){
        include "$this->dbLink";
        $x = mysqli_query($conn, "SELECT * FROM listing WHERE bedrooms = '$roomNumber' AND city_id='$city_id' AND verified='1'");

        $listings = [];

        while ($h = mysqli_fetch_array($x)) {
            $photo = $this->get_data("listingPhotos","rental_id='{$h['id']}' AND default_photo='1'","img_url");
            $name = addslashes($h["title"]);
            $lat = $h["latidute"]; // Replace with dynamic if needed
            $lng = $h["longitude"]; // Replace if needed
            $area = $h["area"];
            $bedrooms = $h["bedrooms"];
            $bathrooms = $h["bathrooms"];
            $cityName = $this->get_data("cities","id='{$h['city_id']}'","name");
            $img = "../public/content/uploads/2015/04/".$photo;
            $rawPrice = (float)$h["amount"]; // or adjust to your field
            $price = "GHs " . number_format($rawPrice, 0);
            $prettyPrice = number_format($rawPrice, 0, '.', ',') . ".00 GHs <div>A Month</div>";

            $listings[] = "[\\\"$name\\\",\\\"$lng\\\",\\\"$lat\\\",1,\\\"$img\\\",\\\"$price\\\",\\\"null\\\",\\\"null\\\",\\\"null\\\",\\\"view_property?vm={$h["id"]}\\\",null,\\\"null\\\",\\\"null\\\",$rawPrice,\\\"$bedrooms\\\",\\\"$bathrooms\\\",\\\"null\\\",\\\"$cityName\\\",\\\"$area\\\",\\\"verified\\\",\\\"$prettyPrice\\\"]";
        }

        echo implode(",", $listings);
    }
    public function geoListingAR($listingTYP_ID,$roomNumber){
        include "$this->dbLink";
        $x = mysqli_query($conn, "SELECT * FROM listing WHERE listingTYP = '$listingTYP_ID' AND bedrooms='$roomNumber' AND verified='1'");

        $listings = [];

        while ($h = mysqli_fetch_array($x)) {
            $photo = $this->get_data("listingPhotos","rental_id='{$h['id']}' AND default_photo='1'","img_url");
            $name = addslashes($h["title"]);
            $lat = $h["latidute"]; // Replace with dynamic if needed
            $lng = $h["longitude"]; // Replace if needed
            $area = $h["area"];
            $bedrooms = $h["bedrooms"];
            $bathrooms = $h["bathrooms"];
            $cityName = $this->get_data("cities","id='{$h['city_id']}'","name");
            $img = "../public/content/uploads/2015/04/".$photo;
            $rawPrice = (float)$h["amount"]; // or adjust to your field
            $price = "GHs " . number_format($rawPrice, 0);
            $prettyPrice = number_format($rawPrice, 0, '.', ',') . ".00 GHs <div>A Month</div>";

            $listings[] = "[\\\"$name\\\",\\\"$lng\\\",\\\"$lat\\\",1,\\\"$img\\\",\\\"$price\\\",\\\"null\\\",\\\"null\\\",\\\"null\\\",\\\"view_property?vm={$h["id"]}\\\",null,\\\"null\\\",\\\"null\\\",$rawPrice,\\\"$bedrooms\\\",\\\"$bathrooms\\\",\\\"null\\\",\\\"$cityName\\\",\\\"$area\\\",\\\"verified\\\",\\\"$prettyPrice\\\"]";
        }

        echo implode(",", $listings);
    }
    public function getPropertyTyp(){
        include "$this->dbLink";
        $x = mysqli_query($conn, "SELECT * FROM listingTYP");
        while ($h = mysqli_fetch_array($x)){ ?>
            <li data-value="<?php echo $h['name']?>"  value="<?php echo $h['name']?>"><?php echo $h['name']?></li>
        <?php }
    }
    public function getLocationList(){
        include "$this->dbLink";
        $x = mysqli_query($conn, "SELECT * FROM cities");
        while ($h = mysqli_fetch_array($x)){ ?>
            {label: "<?php echo $h['name']?>",
            category: "<?php echo $h['region']?>",
            category_tax: "Area",
            labelcategory: "area"},
       <?php }
    }
    public function getSuburbList(){
        include "$this->dbLink";
        $x = mysqli_query($conn, "SELECT * FROM listing WHERE verified='1'");
        while ($h = mysqli_fetch_array($x)){ $city_id = $h['city_id'];  ?>
            {
            label: "<?php echo $h['area']?>",
            category: "<?php echo $this->get_data('cities',"id='$city_id'",'name')?>",
            category_tax: "Suburb",
            labelcategory: "suburb"
            },
        <?php }
    }
    public function getCitiesList(){
        include "$this->dbLink";
        $x = mysqli_query($conn, "SELECT region FROM cities GROUP BY region");
        while ($h = mysqli_fetch_array($x)){ ?>
            {
            label: "<?php echo $h['region']?>",
            category: "Ghana",
            category_tax: "City",
            labelcategory: "city"
            },
        <?php }
    }
    public function getPropertyPhotos($listingID){
        include "$this->dbLink";
        $c=0;
        $countIMG = $this->countPhotos($listingID);
        $x = mysqli_query($conn, "SELECT * FROM listingPhotos WHERE rental_id = '$listingID' AND default_photo='0' LIMIT 4");
        while ($h = mysqli_fetch_array($x)){ $c++;
            if ($c==4){ ?>
                <div class="col-md-3 image_gallery" data-slider-no="<?php echo $c?>" style="background-image:url('../public/content/uploads/2015/04/<?php echo $h['img_url']?>')">
                    <div class="img_listings_overlay img_listings_overlay_last"></div>
                    <span class="img_listings_mes">See all <?php echo $countIMG?> photos</span>
                </div>
           <?php }else{ ?>
            <div class="col-md-3 image_gallery special_border_top" data-slider-no="<?php echo $c?>" style="background-image:url('../public/content/uploads/2015/04/<?php echo $h['img_url']?>')">
                <div class="img_listings_overlay"></div>
            </div>
        <?php }
        }
    }
    public function getALlPropertyPhotos($listingID){
        include "$this->dbLink";
        $x = mysqli_query($conn, "SELECT * FROM listingPhotos WHERE rental_id = '$listingID'");
        while ($h = mysqli_fetch_array($x)){
            $title = $this->get_data("listing","id='{$h['rental_id']}'","title");
            ?>
            <a href="../public/content/uploads/2015/04/<?php echo $h['img_url']?>" rel="data-fancybox-thumb" data-fancybox="website_rental_gallery" title="featured image" data-caption="<?php echo $title ?? null ?>" class="fancybox-thumb prettygalery listing_main_image">
                <img src="../public/content/uploads/2015/04/<?php echo $h['img_url']?>" data-original="../public/content/uploads/2015/04/<?php echo $h['img_url']?>" alt="<?php echo $title ?? null;?>" class="img-responsive"/>
            </a>
            <?php
        }
    }
    public function getNewestRentals($list_id){
        include "$this->dbLink";
        $x = mysqli_query($conn, "SELECT * FROM listing WHERE id !='$list_id' ORDER BY id DESC LIMIT 5");
        while ($h = mysqli_fetch_array($x)){ ?>
            <div class="listing_wrapper col-md-12 property_unit_v2  property_flex " data-org="12" data-listid="<?php echo $h['property_id']?>">
                <div class="property_listing ">
                    <div class="listing-unit-img-wrapper">
                        <a href="view_property?vm=<?php echo $h['id']?>">
                            <img itemprop="image" src="../public/content/uploads/2015/04/<?php echo $this->get_data("listingPhotos","rental_id='{$h['id']}' AND default_photo='1'","img_url");?>" class="b-lazy img-responsive wp-post-image lazy-hidden" alt="image"/>
                        </a>
                        <div class="price_unit_wrapper"></div>
                    </div>
                    <div class="title-container">
                        <div class="category_name">
                            <a itemprop="url" href="view_property?vm=<?php echo $h['id']?>" class="listing_title_unit">
                                <span itemprop="name"><?php echo $h['title']?></span>
                            </a>
                        </div>
                        <div class="category_tagline">
                            <a href="#" rel="tag"><?php echo $h['address']?></a>,
                            <a href="#" rel="tag"><?php echo $this->get_data("cities","id='{$h['city_id']}'","name") ?></a>
                        </div>

                        <div class="" itemprop="offers" >
                            <link itemprop="url" href="view_property?vm=<?php echo $h['title']?>"/>
                            <meta itemprop="priceCurrency" content="GHs"/>
                            <div class="price_unit">
                                            <span itemprop="price" content="134">
                                                GHs <?php echo number_format($h['amount'],2)?>
                                                <span class="pernight">/
                                                    <?php
                                                    if ($h['category_id'] == 1){
                                                        echo $h['advance'];
                                                    }elseif ($h['category_id'] == 2){
                                                        echo "<br>On Sales";
                                                    } ?>
                                                </span>
                                            </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
        }
    }
    public function checkBooking($listingID,$session) {
        include "$this->dbLink";

        // Use prepared statement to prevent SQL injection
        $query = "SELECT COUNT(id) AS inDATA FROM view_booking WHERE user_name = ? AND listing_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ss", $session,$listingID);
        $stmt->execute();

        // Check for errors in the query execution
        if ($stmt->errno) {
            // Handle the error appropriately (log it, throw an exception, etc.)
            // Example: error_log("Database error: " . $stmt->error);
            $stmt->close();
            $conn->close();
            return false;
        }

        // Get the result
        $result = $stmt->get_result();
        $userData = mysqli_fetch_assoc($result);

        // Close the statement and the database connection
        $stmt->close();
        $conn->close();

        // Check if a record was found
        return ($userData['inDATA'] > 0);
    }
    public function getMyBooking($user_name){
        include "$this->dbLink";
        $x = mysqli_query($conn, "SELECT * FROM view_booking WHERE user_name = '$user_name'");
        while ($h = mysqli_fetch_array($x)){
            $title = $this->get_data("listing","id='{$h['listing_id']}'","title");
            $area = $this->get_data("listing","id='{$h['listing_id']}'","area");
            $amount = $this->get_data("listing","id='{$h['listing_id']}'","amount");
            $advance = $this->get_data("listing","id='{$h['listing_id']}'","advance");
            ?>
            <tr>
                <td class="text-left"><?php echo $title." [ ".$area." ".number_format($amount,2)." GHs /".$advance." ]"?></td>
                <td class="text-left"><span class="badge bg-success">Your Booking is <?php echo $h['view_state']?></span></td>
                <td><?php if ($h['view_state'] == "Pending"){echo 'Waiting ';}else{echo $h['viewing_date'];}?></td>
                <td><a href="https://rentdirectgh.com/users/view_property?vm=<?php echo $h['listing_id']?>"><i class="fa fa-globe"></i> View Page</a></td>
                <td>
                    <a id="btn_delete<?php echo $h['id']?>" href="#" onclick="delete_booking_<?php echo $h['id']?>()"><i class="fa fa-trash-can"></i> Delete Booking</a>
                    <a id="btn_delete_loading<?php echo $h['id']?>" href="#" style="display: none"><i class="fa fa-trash-can"></i> <img src="../assets/media/loaders/AjaxLoader.gif" style="max-width: 6%"></a>
                </td>
                <script>
                    function delete_booking_<?php echo $h['id']?>() {
                        Swal.fire({
                            text: "Are you sure you want to delete your booking for viewing?",
                            icon: "warning",
                            buttonsStyling: !1,
                            confirmButtonText: "Ok, got it!",
                            customClass: {confirmButton: "btn btn-warning"}
                        }).then((function (e) {
                            if (e.isConfirmed) {
                                $("#btn_delete<?php echo $h['id']?>").hide();
                                $("#btn_delete_loading<?php echo $h['id']?>").show();
                                $.ajax({
                                    type: "POST",
                                    url: "../app/Controllers/delete_booking.php",
                                    data: {
                                        booking_id: "<?php echo $h['id']?>"
                                    },
                                    timeout: 100000,
                                    error: function (jqXHR) {
                                        console.log(jqXHR);
                                        Swal.fire({
                                            text: "Server Time Out",
                                            icon: "warning",
                                            buttonsStyling: !1,
                                            confirmButtonText: "Ok, got it!",
                                            customClass: {confirmButton: "btn btn-primary"}
                                        }).then((function (e) {
                                            if (e.isConfirmed) {
                                                $("#btn_delete<?php echo $h['id']?>").show();
                                                $("#btn_delete_loading<?php echo $h['id']?>").hide();
                                            }
                                        }))
                                    },
                                    success: function (html) {
                                        console.log(html);
                                        if (html === "-1") {
                                            Swal.fire({
                                                text: "Booking Deleted Successfully",
                                                icon: "success",
                                                buttonsStyling: !1,
                                                confirmButtonText: "Ok, got it!",
                                                customClass: {confirmButton: "btn btn-success"}
                                            }).then((function (e) {
                                                if (e.isConfirmed) {
                                                    window.location.replace('?my_rentals=my_list');
                                                }
                                            }))
                                        } else {
                                            Swal.fire({
                                                text: "Unknow error, Try again!",
                                                icon: "warning",
                                                buttonsStyling: !1,
                                                confirmButtonText: "Ok, got it!",
                                                customClass: {confirmButton: "btn btn-warning"}
                                            }).then((function (e) {
                                                if (e.isConfirmed) {
                                                    $("#btn_delete<?php echo $h['id']?>").show();
                                                    $("#btn_delete_loading<?php echo $h['id']?>").hide();
                                                }
                                            }))
                                        }
                                    }
                                });
                            }
                        }))
                    }
                </script>
            </tr>
            <?php
        }
    }
}