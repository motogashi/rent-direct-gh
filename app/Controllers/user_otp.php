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

$userSignupModel->userSession = $_SESSION['active_user'];
$snt_otp = str_replace("RDG-","",$_POST['edt_otp']);
$userSignupModel->otp = $snt_otp;
$sys_otp = $userSignupModel->get_data("client","user_name='$userSignupModel->userSession'","otp");


if ($userSignupModel->checkOnSession()) {
    if ($sys_otp == $snt_otp) {
        $userSignupModel->verify_otp();
    }else{
        echo "-2";
    }
} else {
    $userSignupModel->undo_user_security();
    echo "911";
}