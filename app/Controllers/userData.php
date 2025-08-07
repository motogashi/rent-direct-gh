<?php

class userData
{
    /** @var string The name of the database table to query */
    private $table = "client";

    /** @var mysqli The database connection object */
    private $conn;

    /** @var string The email or identifier of the session user */
    private $sessionUser;

    /** @var string|null Public properties to hold user data fields */
    public $title,$id_type;
    public $first_name;
    public $last_name;
    public $phoneNo;
    public $user_name;
    public $ghanaCardNo,$otp;
    public $emailAddress;
    public $idFrontIMG;
    public $idBackIMG;
    public $profileIMG;

    /** @var bool Flag to indicate whether the user was found in the database */
    public $found = false;

    /** @var array Holds all fetched user data as an associative array */
    public $data = [];

    /**
     * Constructor initializes the database connection and session user,
     * and loads the user data from the database.
     *
     * @param mysqli $conn The database connection
     * @param string $sessionUser The user_name or unique identifier for the user
     */
    public function __construct($conn, $sessionUser)
    {
        $this->conn = $conn;
        $this->sessionUser = $sessionUser;
        $this->loadData(); // Load the data when the object is created
    }

    /**
     * Loads the user data from the database using a single efficient query.
     * Assigns the results to the class properties and sets the 'found' flag.
     */
    private function loadData()
    {
        /** Sanitize the input to prevent SQL injection */
        $safeUser = mysqli_real_escape_string($this->conn, $this->sessionUser);

        /** Perform a single query to retrieve all columns for the user */
        $query = mysqli_query($this->conn, "SELECT * FROM {$this->table} WHERE user_name = '$safeUser' LIMIT 1");

        /** If the query is successful and returns a row, populate the properties */
        if ($query && mysqli_num_rows($query) > 0) {
            $row = mysqli_fetch_assoc($query);

            /** Use null coalescing operator to assign each value or null */
            $this->title = $row['title'] ?? null;
            $this->first_name = $row['fName'] ?? null;
            $this->last_name = $row['lName'] ?? null;
            $this->phoneNo = $row['phoneNo'] ?? null;
            $this->ghanaCardNo = $row['ghanaCardNo'] ?? null;
            $this->emailAddress = $row['emailAddress'] ?? null;
            $this->profileIMG = $row['profileIMG'] ?? null;
            $this->idFrontIMG = $row['idFrontIMG'] ?? null;
            $this->idBackIMG = $row['idBackIMG'] ?? null;
            $this->otp = $row['otp'] ?? null;
            $this->id_type = $row['id_type'] ?? null;
            $this->user_name = $safeUser ?? null;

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
