<?php

session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once '../helpers/Env.php';
Env::load(__DIR__ . '/../../.env');

include "../Models/UserSignupModel.php";
$userSignupModel = new UserSignupModel();
$userSignupModel->userSession = $_SESSION['active_user'];
$booking_id = $_POST['booking_id'];

if ($userSignupModel->checkOnSession()) {
    $userSignupModel->delete_booking($booking_id);
} else {
    $userSignupModel->undo_user_security();
    echo "911";
}
