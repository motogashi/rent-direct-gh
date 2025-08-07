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
$userSignupModel->fName = $_POST['edt_fName'];
$userSignupModel->lName = $_POST['edt_lName'];
$userSignupModel->user_id_typ = $_POST['edt_id_typ'];
$userSignupModel->idCardNo = $_POST['edt_idCardNo'];

if ($userSignupModel->checkOnSession()) {
    $userSignupModel->update_data_member();
} else {
    $userSignupModel->undo_user_security();
    echo "911";
}
