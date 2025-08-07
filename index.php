<?php

$host = $_SERVER["HTTP_HOST"];
$uri = "/users/home";

// Redirect only if HTTPS is not already on
if (empty($_SERVER["HTTPS"]) || $_SERVER["HTTPS"] !== "on") {
    header("Location: https://$host$uri");
    exit();
}

// Optionally: redirect even if HTTPS is already on (but this is redundant)
header("Location: https://$host$uri");
exit();