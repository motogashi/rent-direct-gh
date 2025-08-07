<?php

class ListData
{
    /** @var string The name of the database table to query */
    private $table = "listing";

    /** @var mysqli The database connection object */
    private $conn;

    /** @var string The email or identifier of the session user */
    private $selectedListing;

    /** @var string|null Public properties to hold user data fields */
    public $title,$address;
    public $listingTYP;
    public $city_id;
    public $area;
    public $amount;
    public $property_id;
    public $property_size;
    public $bedrooms,$list_id;
    public $bathrooms, $celling_fan, $water_storage;
    public $category_id, $wardrobe,$kitchens,$kitchen_wall_cabinet,$car_park,$gate_security,$air_conditioner,$bathroom_water_heating,$washing_lines,$evevator_in_building,$ecg_meterTYP;
    public $water_meterTYP, $phone_line, $pool, $wheelchair_accessible, $garden_n_backyard, $front_porch, $allow_pets, $allow_smoking, $start_rating,$advance;

    /** @var bool Flag to indicate whether the user was found in the database */
    public $found = false;

    /** @var array Holds all fetched user data as an associative array */
    public $data = [];

    /**
     * Constructor initializes the database connection and session user,
     * and loads the user data from the database.
     *
     * @param mysqli $conn The database connection
     * @param string $activeListing The user_name or unique identifier for the user
     */
    public function __construct($conn, $activeListing)
    {
        $this->conn = $conn;
        $this->selectedListing = $activeListing;
        $this->loadData(); // Load the data when the object is created
    }

    /**
     * Loads the user data from the database using a single efficient query.
     * Assigns the results to the class properties and sets the 'found' flag.
     */
    private function loadData()
    {
        /** Sanitize the input to prevent SQL injection */
        $listing_id = mysqli_real_escape_string($this->conn, $this->selectedListing);

        /** Perform a single query to retrieve all columns for the user */
        $query = mysqli_query($this->conn, "SELECT * FROM {$this->table} WHERE id = '$listing_id' LIMIT 1");

        /** If the query is successful and returns a row, populate the properties */
        if ($query && mysqli_num_rows($query) > 0) {
            $row = mysqli_fetch_assoc($query);

            /** Use null coalescing operator to assign each value or null */
            $this->title = $row['title'] ?? null;
            $this->city_id = $row['city_id'] ?? null;
            $this->area = $row['area'] ?? null;
            $this->listingTYP = $row['listingTYP'] ?? null;
            $this->address = $row['address'] ?? null;
            $this->amount = $row['amount'] ?? null;
            $this->property_id = $row['property_id'] ?? null;
            $this->property_size = $row['property_size'] ?? null;
            $this->bedrooms = $row['bedrooms'] ?? null;
            $this->bathrooms = $row['bathrooms'] ?? null;
            $this->wardrobe = $row['wardrobe'] ?? null;
            $this->kitchens = $row['kitchens'] ?? null;
            $this->kitchen_wall_cabinet = $row['kitchen_wall_cabinet'] ?? null;
            $this->car_park = $row['car_park'] ?? null;
            $this->gate_security = $row['gate_security'] ?? null;
            $this->air_conditioner = $row['air_conditioner'] ?? null;
            $this->bathroom_water_heating = $row['bathroom_water_heating'] ?? null;
            $this->washing_lines = $row['washing_lines'] ?? null;
            $this->celling_fan = $row['celling_fan'] ?? null;
            $this->water_storage = $row['water_storage'] ?? null;
            $this->category_id = $row['category_id'] ?? null;
            $this->evevator_in_building = $row['evevator_in_building'] ?? null;
            $this->ecg_meterTYP = $row['ecg_meterTYP'] ?? null;
            $this->water_meterTYP = $row['water_meterTYP'] ?? null;
            $this->phone_line = $row['phone_line'] ?? null;
            $this->pool = $row['pool'] ?? null;
            $this->wheelchair_accessible = $row['wheelchair_accessible'] ?? null;
            $this->garden_n_backyard = $row['garden_n_backyard'] ?? null;
            $this->front_porch = $row['front_porch'] ?? null;
            $this->allow_pets = $row['allow_pets'] ?? null;
            $this->allow_smoking = $row['allow_smoking'] ?? null;
            $this->advance = $row['advance'] ?? null;
            $this->start_rating = $row['start_rating'] ?? null;
            $this->list_id = $listing_id;

            /** Store the full row in the data array for flexible use */
            $this->data = $row;

            /** Mark that the user was found */
            $this->found = true;
        } else {
            /** Mark that the user was not found */
            $this->found = false;

            /** Optional: log or handle user-not-found cases */
            // error_log("User not found or query failed for email: {$this->sessionUser}");
        }
    }
}
