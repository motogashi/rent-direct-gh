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

$eac_sponsor = $_POST['eac_sponsor'];
$eac_token_sponsor = $_POST['eac_esp'];
$eac_p4m = $_POST['eac_p4m'];
$eac_fName = $_POST['eac_fName'];
$eac_lName = $_POST['eac_lName'];
$eac_phoneNo = $_POST['eac_phoneNo'];
$eac_email = $_POST['eac_email'];
$eac_id_typ = $_POST['eac_id_typ'];
$eac_id_no = $_POST['eac_id_no'];
$eac_country = $_POST['eac_country'];
$eac_password = $_POST['eac_re_password'];
$eac_token = $_POST['eac_token'];
$eac_recap = md5($_POST['eac_recap']);
$process->eac_email = $eac_email;

/**
 * Check if sponsor exist
 */
if ($process->checkEAC_SPONSOR_ID($eac_sponsor)) {
    /**
     * Check signup type
     */
    if ($eac_p4m == "PAY4ME"){
        $process->add_pay4me_to_pool($eac_sponsor, $eac_fName, $eac_lName, $eac_phoneNo, $eac_email, $eac_country, $eac_password, $eac_p4m);
    }else{
        $getRecap = md5($process->get_data("recup", "token='$eac_token'", "code"));
        if ($getRecap == $eac_recap) {
            /**
             * Check if signup is by EAC TOKEN SPONSOR
             */
            if ($eac_token_sponsor == "1") {
                $findToken = $process->get_data("eac_tokens", "token='$eac_p4m'", "sha_Token");
                $token_value = $process->get_data("eac_tokens", "token='$eac_p4m'", "token_value");
                $token_state = $process->get_data("eac_tokens", "token='$eac_p4m'", "token_state");
                $token_typ = $process->get_data("eac_tokens", "token='$eac_p4m'", "token_typ");
                $payingAmount = 50;


                if ($token_state == "0") {
                    if ($payingAmount == $token_value) {
                        if (password_verify($eac_p4m, $findToken)) {
                            /**
                             * Set Token and activate new member
                             */
                            $process->token_sponsor_member($eac_sponsor, $eac_fName, $eac_lName, $eac_phoneNo, $eac_email, $eac_id_typ, $eac_id_no, $eac_country, $eac_password, $eac_token_sponsor, $eac_p4m);
                        } else {
                            /**
                             * Invalid EAC Token error
                             */
                            echo "110";
                        }
                    } else {
                        /**
                         * Invalid EAC Token error
                         * Mismatch token value
                         */
                        echo "110";
                    }
                } else {
                    /**
                     * Invalid token provided
                     */
                    echo "111";
                }

            }else {
                /**
                 * Insert new eac member to db table
                 */
                $process->add_new_member($eac_sponsor, $eac_fName, $eac_lName, $eac_phoneNo, $eac_email, $eac_id_typ, $eac_id_no, $eac_country, $eac_password, $eac_token_sponsor, $eac_p4m);
            }
        } else {
            echo "120";
        }
    }
} else {
    $process->undo_user_security();
    echo "121";
}
