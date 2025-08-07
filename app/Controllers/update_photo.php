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

if ($userSignupModel->checkOnSession()) {
    if (!isset($_FILES['image'])) {
        http_response_code(400);
        echo "No image uploaded.";
        exit;
    }

    $target = $_POST['target'] ?? 'profile';
    $userSignupModel->update_images($target, $_FILES['image']);
} else {
    $userSignupModel->undo_user_security();
    echo "911";
}