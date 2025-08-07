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

$userSignupModel->user_name = $_POST['edt_username'];
$userSignupModel->user_pass = $_POST['edt_user_pass'];
$userSignupModel->user_key = $_POST['user_key'];

$TOKEN = hash('sha256',$userSignupModel->get_login_token_key());
$link = $_SESSION['api'];
$link_p = explode("/", $link);
$URL_TOKEN = hash('sha256',$link_p[1]);

if ($TOKEN == $URL_TOKEN) {
    if ($userSignupModel->checkUsername()) {
        $my_password = $userSignupModel->get_data("client","user_name='$userSignupModel->user_name'","pass_word");
        if (password_verify($userSignupModel->user_pass,$my_password)) {
            echo $userSignupModel->logIn();
        } else {
            echo "911";
        }

    } else {
        $userSignupModel->undo_user_security();
        echo "911";
    }
} else {
    $userSignupModel->undo_user_security();
    echo "600";
}
