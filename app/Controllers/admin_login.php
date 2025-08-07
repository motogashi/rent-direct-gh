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

include "../Models/AdminLoginModel.php";
$loginModel = new AdminLoginModel();

$loginModel->user_email = $_POST['user_email'];
$loginModel->user_pass = $_POST['user_pass'];
$loginModel->user_key = $_POST['user_key'];

$TOKEN = hash('sha256',$loginModel->get_login_token_key());
$link = $_SESSION['api'];
$link_p = explode("/", $link);
$URL_TOKEN = hash('sha256',$link_p[1]);

if ($TOKEN == $URL_TOKEN) {
    if ($loginModel->isUserEmailExist()) {
        if (!$loginModel->checkUserBlock()) {
            $my_password = $loginModel->get_data("users","email='$loginModel->user_email'","password");
            if (password_verify($loginModel->user_pass, $my_password)) {
                echo $loginModel->logIn();
            } else {
                echo "110";
            }
        } else {
            $loginModel->undo_user_security();
            echo "911";
        }
    }else {
        echo "300";
    }
} else {
    $loginModel->undo_user_security();
    echo "600";
}
