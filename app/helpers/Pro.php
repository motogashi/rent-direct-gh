<?php

class Pro{
    var $dbLink = "../config/dbconnect.php";
    public function log_key($token_key,$token){
        include "$this->dbLink";
        $stmt = $conn->prepare("SELECT page_token FROM form_security WHERE token_id = ?");
        $stmt->bind_param("s", $token_key);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 0) {
            $insert = $conn->prepare("INSERT INTO form_security (token_id, page_token) VALUES (?, ?)");
            $insert->bind_param("ss", $token_key, $token);
            $insert->execute();
            $insert->close();

            $stmt->close();

            return $token;
        } else {
            // Token exists, fetch and return it
            $stmt->bind_result($existing_token);
            $stmt->fetch();
            $stmt->close();

            return $existing_token;
        }

        $conn->close();
    }

}