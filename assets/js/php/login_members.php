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
include "data_process.php";
$process = new data_process();

$process->eac_email = $_POST['user_email'];
$process->user_pass = $_POST['user_pass'];
$process->user_key = $_POST['user_key'];

$TOKEN = md5($process->get_login_token_key());
$link = $_SESSION['api'];
$link_p = explode("/", $link);
$URL_TOKEN = md5($link_p[1]);

if ($TOKEN == $URL_TOKEN) {
    if ($process->isUserIDExist()) {
        if (!$process->checkUserBlock()) {
            $user_id = $process->checkUserID();
            $my_password = $process->get_data("members","id='$user_id'","pass_b");
            if (password_verify($process->user_pass, $my_password)) {
                echo $process->logIn();
            } else {
                echo "110";
            }
        } else {
            $process->undo_user_security();
            echo "911";
        }
    }else {
        echo "300";
    }
} else {
    $process->undo_user_security();
    echo "600";
}
