<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../../../../connect/dbconnect.php";

include "data_process.php";
$process = new data_process();
//$process->eac_email = $_SESSION['eac_user'];

//$cycleOutUsername = $process->getFeeder_CO("matrix_01_feeder_board");
//if ($process->countMembers($cycleOutUsername,"matrix_01_feeder_board")>=30){
//    $account_number = $process->get_data("members","username='$cycleOutUsername'","account_no");
//    $account_sub_type = $process->get_data("activation_tb","userAccNo='$account_number'","subscriptionTYP");
//    if ($process->setFeeder01ToFeeder02($cycleOutUsername,$account_sub_type)){
//        echo "-1";
//    }
////    echo 33;
//}else{
//    echo "400";
//}
//$process->reNumberBoard("A083-010690");

//$fb = 0;
//$x = mysqli_query($conn, "SELECT * FROM members");
//    while ($h = mysqli_fetch_assoc($x)){
//        $mAgentID = $h['username'];
//        $process->setFeeder01Board($mAgentID,"CASH_TOKEN");
//        $fb++;
//    }
//    echo $fb;
//mysqli_close($conn);
//
//$eacUSER_ID = "A083-320938";
//
//$sponsor = $process->get_data("members","username='$eacUSER_ID'","sponsor_username");
//$sponsorBoard_id = $process->get_data("matrix_01_feeder_board","eac_username='$sponsor'","board_id");
//
//
//if($sponsorBoard_id == $process->getBoardWithID($sponsorBoard_id)){
//    $board_id = $process->getBoardWithID($sponsorBoard_id);
//    $nextSponsor = $process->getNextSponsorInLine("matrix_01_feeder_board",$board_id);
//}else{
//    $board_id = $process->getBoardID();
//    $nextSponsor = $process->getNextSponsorInLine("matrix_01_feeder_board",$board_id);
//}
//
//
//echo "sponsor =".$sponsor."<br>";
//echo "sponsorBoard_id = ".$sponsorBoard_id."<br>";
//
//echo "eacUSER_ID =".$eacUSER_ID."<br>";
//echo "board_id = ".$board_id."<br>";
//echo "nextSponsor = ".$nextSponsor."<br>";