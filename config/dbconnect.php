<?php

// Get values from .env
$db_host = Env::get('DB_HOST');
$db_user = Env::get('DB_USERNAME');
$db_pass = Env::get('DB_PASSWORD');
$db_name = Env::get('DB_DATABASE');

// Connect using mysqli or PDO
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
