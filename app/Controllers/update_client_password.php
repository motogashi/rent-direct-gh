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
$new_pass = $_POST['new_pass'];
$old_pass = $_POST['old_pass'];


if ($userSignupModel->checkOnSession()) {
    $my_password = $userSignupModel->get_data("client","user_name='$userSignupModel->userSession'","pass_word");
    if (password_verify($old_pass, $my_password)){
        $userSignupModel->update_password_member($new_pass);
    }else{
        echo "761";
    }
} else {
    $userSignupModel->undo_user_security();
    echo "911";
}
