<?php
class AdminLoginModel{

    var $user_email, $user_pass, $user_key;
    var $dbLink = '../../config/dbconnect.php';


    /**
     * Checks if a login token exists and retrieves it.
     *
     * @return mixed
     */
    public function get_login_token_key(): mixed
    {
        include "$this->dbLink";

        // Use prepared statement to prevent SQL injection
        $query = "SELECT * FROM form_security WHERE token_id=?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $this->user_key);
        $stmt->execute();

        // Check for errors in the query execution
        if ($stmt->errno) {
            // Handle the error appropriately (log it, throw an exception, etc.)
            // Example: error_log("Database error: " . $stmt->error);
            $stmt->close();
            $conn->close();
            return '0';
        }

        // Get the result
        $result = $stmt->get_result();
        $userData = mysqli_fetch_assoc($result);

        // Close the statement and the database connection
        $stmt->close();
        $conn->close();

        // Check if a record was found
        if ($userData) {
            return $userData['page_token'];
        } else {
            return '0';
        }
    }
    /**
     * Deletes the used token to ensure security.
     *
     * @return bool
     */
    public function undo_user_security(): bool
    {
        include "$this->dbLink";

        $query = "DELETE FROM form_security WHERE token_id=?";
        $stmt = $conn->prepare($query);

        if (!$stmt) {
            error_log("Prepared statement error: " . $conn->error);
            return false;  // Optionally return false or throw an exception
        }

        $stmt->bind_param("s", $this->user_key);
        $stmt->execute();

        if ($stmt->affected_rows === 0) {
            error_log("No record found with token_id: " . $this->user_key);
            return false;  // Optionally return false or handle this case differently
        }

        if ($stmt->errno) {
            error_log("SQL error: " . $stmt->error);
            return false;  // Optionally return false or throw an exception
        }
        $stmt->close();
        $conn->close();

        return true;
    }
    /**
     * Checks if the provided email exists in the users table.
     *
     * @return bool
     */
    public function isUserEmailExist(): bool
    {
        include "$this->dbLink";
        $query = "SELECT COUNT(id) as inData FROM users WHERE email = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $this->user_email);
        $stmt->execute();

        if ($stmt->errno) {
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
        return ($userData['inData'] > 0);
    }
    /**
     * Checks if the user is blocked.
     *
     * @return bool
     */
    public function checkUserBlock(): bool
    {
        include "$this->dbLink";

        $query = "SELECT COUNT(id) AS inDATA FROM users WHERE blocked = 1 AND email = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $this->user_email);
        $stmt->execute();

        if ($stmt->errno) {
            $stmt->close();
            $conn->close();
            return false;
        }

        // Get the result
        $result = $stmt->get_result();
        $userData = mysqli_fetch_assoc($result);

        $stmt->close();
        $conn->close();

        // Check if a record was found
        return ($userData['inDATA'] > 0);
    }
    /**
     * Generic data retrieval method.
     *
     * @param $table
     * @param $where
     * @param $return_value
     * @param bool $order
     * @return mixed
     */
    public function get_data($table, $where, $return_value, $order = false): mixed
    {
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
    /**
     * Logs the user in by starting a session and cleaning up token usage.
     *
     * @return string
     */
    public function logIn(): string
    {
        $_SESSION['admin_user'] = $this->user_email;
        $_SESSION['LAST_ACTIVITY'] = time();
        $this->undo_user_security();
        return "-1";
    }

}