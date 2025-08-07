<?php
/**
 * Created by PhpStorm.
 * User: motogashi
 * Date: 2/10/20
 * Time: 12:38 PM
 */

session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include "data_process.php";
$process = new data_process();
$process->email = $_SESSION['eac_user'];
$action = $_POST['action'];

if ($action == "GET_DEFAULT_LOCATION"){
   $process->getDefaultLocation();
}