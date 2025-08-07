<?php
/**
 * Created by PhpStorm.
 * User: motogashi
 * Date: 5/21/19
 * Time: 12:58 AM
 */

session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once '../helpers/Env.php';
Env::load(__DIR__ . '/../../.env');

include "../Models/UserSignupModel.php";
$userSignupModel = new UserSignupModel();

$listing_id = $_POST['listing_id'];
$userSignupModel->userSession = $_SESSION['active_user'];

if ($userSignupModel->checkOnSession()) {
    $userSignupModel->add_new_view_booking($listing_id);
} else {
    $userSignupModel->undo_user_security();
    echo "911";
}