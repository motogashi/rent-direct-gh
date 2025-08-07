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

$userSignupModel->user_fName = $_POST['edt_fName'];
$userSignupModel->user_lName = $_POST['edt_lName'];
$userSignupModel->user_pass = password_hash($_POST['edt_Password'], PASSWORD_DEFAULT);
$userSignupModel->user_name = $_POST['edt_username'];
$userSignupModel->user_email = $_POST['edt_email'];
$userSignupModel->user_phone = $_POST['edt_phone'];
$userSignupModel->user_key = $_POST['user_key'];

$TOKEN = hash('sha256', $userSignupModel->get_login_token_key());
$link = $_SESSION['api'];
$link_p = explode("/", $link);
$URL_TOKEN = hash('sha256', $link_p[1]);

if ($TOKEN == $URL_TOKEN) {
    if (!$userSignupModel->isUserEmailExist()) {
        if (!$userSignupModel->checkUsername()) {
            $userSignupModel->add_new_member();
        } else {
            $userSignupModel->undo_user_security();
            echo "911";
        }
    } else {
        echo "300";
    }
} else {
    $userSignupModel->undo_user_security();
    echo "600";
}