<?php /** @noinspection ALL */

/**
 * Created by PhpStorm.
 * User: motogashi
 * Date: 5/20/19
 * Time: 1:33 AM
 * @noinspection PhpUndefinedVariableInspection
 */

class data_process{
    /**
     * @var string
     */
    var $dbLink = "../../../../connect/dbconnect.php";
    var $email, $user_pass, $user_key;



    /**
     * @param $returnLabel
     * @return mixed
     */
    private function getUserData($returnLabel) {
        require "$this->dbLink";
        $query = "SELECT * FROM members WHERE email = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "s", $this->eac_email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $userData = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        if (!empty($userData)) {
            return $userData[$returnLabel];
        } else {
            return null;
        }
    }

    /**
     * @param int $length
     * @return string
     */
    public function generateRandomNumeric($length = 10){
        $characters = '1234567890';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters [rand(0, $charactersLength - 1)];
        }
        return $randomString;
    }

    /**
     * @param int $length
     * @return string
     */
    public function generateRandomString($length = 10){
        $characters = '0123456789ABCDEFGHJKLMNPQRSTUVWXYZ0987654321';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters [rand(0, $charactersLength - 1)];
        }
        return $randomString;
    }

    /**
     * @param $addedHours
     * @param int $addedDays
     * @return false|string
     */
    public function localDate($addedHours, $addedDays = 0){
        $h = gmdate("H") + $addedHours;
        $d = gmdate("d") + $addedDays;

        if ($h == "24") {
            $t = "00";
            return gmdate("Y-m-$d $t:i:s");
        } else {
            return gmdate("Y-m-$d $h:i:s");
        }
    }
    /**
     * @return mixed|string
     */
    public function get_login_token_key(){
        include "$this->dbLink";

        // Use prepared statement to prevent SQL injection
        $query = "SELECT * FROM form_security WHERE token_id=?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $this->user_key);
        $stmt->execute();

        // Check for errors in the query execution
        if ($stmt->errno) {
            // Handle the error appropriately (log it, throw an exception, etc.)
            // Example: error_log("Database error: " . $stmt->error);
            $stmt->close();
            $conn->close();
            return '0';
        }

        // Get the result
        $result = $stmt->get_result();
        $userData = mysqli_fetch_assoc($result);

        // Close the statement and the database connection
        $stmt->close();
        $conn->close();

        // Check if a record was found
        if ($userData) {
            return $userData['page_token'];
        } else {
            return '0';
        }
    }
    /**
     * @return bool
     */
    public function isUserIDExist() {
        include "$this->dbLink";

        // Use prepared statement to prevent SQL injection
        $query = "SELECT COUNT(id) as inData FROM members WHERE username = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $this->eac_email);
        $stmt->execute();

        // Check for errors in the query execution
        if ($stmt->errno) {
            // Handle the error appropriately (log it, throw an exception, etc.)
            // Example: error_log("Database error: " . $stmt->error);
            $stmt->close();
            $conn->close();
            return false;
        }

        // Get the result
        $result = $stmt->get_result();
        $userData = mysqli_fetch_assoc($result);

        // Close the statement and the database connection
        $stmt->close();
        $conn->close();

        // Check if a record was found
        return ($userData['inData'] > 0);
    }
    public function checkUserBlock() {
        include "$this->dbLink";

        // Use prepared statement to prevent SQL injection
        $query = "SELECT COUNT(id) AS inDATA FROM members WHERE blocked = 1 AND username = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $this->eac_email);
        $stmt->execute();

        // Check for errors in the query execution
        if ($stmt->errno) {
            // Handle the error appropriately (log it, throw an exception, etc.)
            // Example: error_log("Database error: " . $stmt->error);
            $stmt->close();
            $conn->close();
            return false;
        }

        // Get the result
        $result = $stmt->get_result();
        $userData = mysqli_fetch_assoc($result);

        // Close the statement and the database connection
        $stmt->close();
        $conn->close();

        // Check if a record was found
        return ($userData['inDATA'] > 0);
    }
    public function checkUserID() {
        include "$this->dbLink";

        // Use prepared statement to prevent SQL injection
        $query = "SELECT id FROM members WHERE username=?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $this->eac_email);
        $stmt->execute();

        // Check for errors in the query execution
        if ($stmt->errno) {
            // Handle the error appropriately (log it, throw an exception, etc.)
            // Example: error_log("Database error: " . $stmt->error);
            $stmt->close();
            $conn->close();
            return null; // or handle the error accordingly
        }

        // Get the result
        $result = $stmt->get_result();
        $userData = $result->fetch_assoc();

        // Close the statement and the database connection
        $stmt->close();
        $conn->close();

        // Check if a record was found
        return $userData ? $userData['id'] : null;
    }
    public function checkEAC_SPONSOR_ID($eac_sponsor_name) {
        include "$this->dbLink";

        $query = "SELECT id FROM members WHERE username=?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $eac_sponsor_name);
        $stmt->execute();

        if ($stmt->errno) {
            $stmt->close();
            $conn->close();
            return null; // or handle the error accordingly
        }

        // Get the result
        $result = $stmt->get_result();
        $userData = $result->fetch_assoc();

        $stmt->close();
        $conn->close();
        return $userData ? $userData['id'] : null;
    }
    public function undo_user_security(){
        $this->removeToken();
    }
    private function removeToken() {
        include "$this->dbLink";

        // Use prepared statement to prevent SQL injection
        $query = "DELETE FROM form_security WHERE token_id=?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $this->user_key);
        $stmt->execute();

        // Check for errors in the query execution
        if ($stmt->errno) {
            // Handle the error appropriately (log it, throw an exception, etc.)
            // Example: error_log("Database error: " . $stmt->error);
        }

        // Close the prepared statement and the database connection
        $stmt->close();
        $conn->close();
    }
    /**
     * @return string
     */
    public function logIn(){
        session_start();
        $_SESSION['eac_user'] = $this->eac_email;
        $_SESSION['LAST_ACTIVITY'] = time();
        $this->removeToken();
        return "-1";
    }
    /**
     * @param $table
     * @param $where
     * @param $return_value
     * @param bool $order
     * @return mixed
     */
    public function get_data($table, $where, $return_value, $order = false) {
        include "$this->dbLink";

        // Ensure `$table` and `$return_value` are sanitized to prevent SQL injection.
        $table = mysqli_real_escape_string($conn, $table);
        $return_value = mysqli_real_escape_string($conn, $return_value);

        // Construct the SQL query with optional ordering.
        $query = "SELECT * FROM `$table` WHERE $where";
        if ($order) {
            $query .= " ORDER BY $order";
        }

        $result = mysqli_query($conn, $query);
        if (!$result) {
            error_log("Query failed: " . mysqli_error($conn));
            return false;
        }
        $row = mysqli_fetch_assoc($result);
        return $row[$return_value] ?? false;
    }
    public function token_sponsor_member($eac_sponsor, $eac_fName, $eac_lName, $eac_phoneNo, $eac_email, $eac_id_typ, $eac_id_no, $eac_country, $eac_password, $eac_esp, $eac_p4m){
        include "$this->dbLink";
        $passV = password_hash($eac_password, PASSWORD_DEFAULT);
        $countryPrefix = $this->get_data("countries","id='$eac_country'","prefix");
        $accNo = $this->generateRandomNumeric(6);
        $countryName = $this->get_data("countries","id='$eac_country'","name");
        $eacUserID = $this->getPrefix().$countryPrefix.'-'.$accNo;
        $ecaAccNo = 'EAC'.$countryPrefix.$accNo;
        $defaultIMG = "assets/media/avatars/istockphoto-1337144146-612x612.jpg";
        $fullName = $eac_fName.' '.$eac_lName;
        try {
            $conn = new PDO ("mysql:host=$servername;dbname=$dbname", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $sql = "INSERT INTO members(activation,verified,pass_b,firstName,lastName,email,phone,blocked,log_count,gender,board,country,address,dob,username,sponsor_username,id_typ,id_no,account_no,t_pin,img_url,trans_recovery_code,trans_pin)
                          VALUES ('0','0','$passV','$eac_fName','$eac_lName','$eac_email','$eac_phoneNo','0','0','0','0','$countryName','0','01.01.1990','$eacUserID','$eac_sponsor','$eac_id_typ','$eac_id_no','$ecaAccNo','0','$defaultIMG','0','0')";
            $stmt = $conn->prepare($sql);

            if ($stmt->execute()) {

                $transactionID = $this->generateRandomNumeric();
                $handlingFee = 0;
                $payingAmount = 50;
                $subscription = "PAY4ME";
                $token_typ = $this->get_data("eac_tokens", "token='$eac_p4m'", "token_typ");

                if ($this->p4mTokenSignup($transactionID,$handlingFee,$payingAmount,$subscription,$eac_p4m,$eacUserID)) {
                    if ($this->setFeeder01Board($eacUserID,$token_typ)){

                        $accInfo = "Username: $eacUserID<br>EAC Account Number: $ecaAccNo<br>";
                        $alert01 = $this->welcomeNote($fullName,$accInfo);
                        $this->welcomeMember("$fullName","$eac_email",$alert01,"Welcome to Eagle Ace Club (EAC)");

                        $cycleOutUsername = $this->getFeeder_CO("matrix_01_feeder_board");
                        if ($cycleOutUsername != null){
                            if ($this->countMembers($cycleOutUsername,"matrix_01_feeder_board")>=30){
                                $account_number = $this->get_data("members","username='$cycleOutUsername'","account_no");
                                $account_sub_type = $this->get_data("activation_tb","userAccNo='$account_number'","subscriptionTYP");
                                if ($this->setFeeder01ToFeeder02($cycleOutUsername,$account_sub_type)){
                                    echo "-1";
                                }
                            }else{
                                echo "-1";
                            }
                        }else{
                            echo "-1";
                        }

                    }else{
                        return "110";
                    }
                }else{
                    return "110";
                }
            }
        } catch (PDOException $e) {
            echo $e;
            return false;
        }
        $conn = null;
    }
    public function add_new_member($eac_sponsor, $eac_fName, $eac_lName, $eac_phoneNo, $eac_email, $eac_id_typ, $eac_id_no, $eac_country, $eac_password, $eac_esp, $eac_p4m){
        include "$this->dbLink";
        $passV = password_hash($eac_password, PASSWORD_DEFAULT);
        $countryPrefix = $this->get_data("countries","id='$eac_country'","prefix");
        $accNo = $this->generateRandomNumeric(6);
        $countryName = $this->get_data("countries","id='$eac_country'","name");
        $eacUserID = $this->getPrefix().$countryPrefix.'-'.$accNo;
        $ecaAccNo = 'EAC'.$countryPrefix.$accNo;
        $defaultIMG = "assets/media/avatars/istockphoto-1337144146-612x612.jpg";
        $fullName = $eac_fName.' '.$eac_lName;

        try {
            $conn = new PDO ("mysql:host=$servername;dbname=$dbname", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $sql = "INSERT INTO members(activation,verified,pass_b,firstName,lastName,email,phone,blocked,log_count,gender,board,country,address,dob,username,sponsor_username,id_typ,id_no,account_no,t_pin,img_url,trans_recovery_code,trans_pin)
                          VALUES ('0','0','$passV','$eac_fName','$eac_lName','$eac_email','$eac_phoneNo','0','0','0','0','$countryName','0','01.01.1990','$eacUserID','$eac_sponsor','$eac_id_typ','$eac_id_no','$ecaAccNo','0','$defaultIMG','0','0')";
            $stmt = $conn->prepare($sql);

            if ($stmt->execute()) {

                $accInfo = "Username: $eacUserID<br>EAC Account Number: $ecaAccNo<br>";
                $alert01 = $this->welcomeNote($fullName,$accInfo);
                $this->welcomeMember("$fullName","$eac_email","$alert01","Welcome to Eagle Ace Club (EAC)");
                echo "-1";
            }
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return false;
        }
        $conn = null;
    }
    public function add_pay4me_to_pool($eac_sponsor, $eac_fName, $eac_lName, $eac_phoneNo, $eac_email, $eac_country, $eac_password, $eac_p4m){
        include "$this->dbLink";
        $passV = password_hash($eac_password, PASSWORD_DEFAULT);
        $fullName = $eac_fName.' '.$eac_lName;
        try {
            $conn = new PDO ("mysql:host=$servername;dbname=$dbname", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $sql = "INSERT INTO pay4me_pool(eac_sponsor_id,fName,lName,phone,eac_email,country,eac_passb)
                    VALUES ('$eac_sponsor','$eac_fName','$eac_lName','$eac_phoneNo','$eac_email','$eac_country','$passV')";
            $stmt = $conn->prepare($sql);

            if ($stmt->execute()) {

                $alert02 = "Hi $fullName,<br>Thank you for signing up using the EAC Pay4Me link. Please be aware that your account will remain inactive until your sponsor completes the necessary steps for activation.<br><br><strong>Sponsor Payment Required:</strong><br>The sponsor associated with your account must make the required payment on your behalf, by activating your account through their back office to finalize the process.";
                $this->userMailAlert("$fullName","$eac_email",$alert02,"Eagle Ace Club Account Activation");

                echo "-1";
            }
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return false;
        }
        $conn = null;
    }
    function userMailAlert($fullName, $email, $msg, $subject){

        $sendMail = $this->notifications($msg);
        require '../../../../vendor/autoload.php';

        $mail = new  PHPMailer\PHPMailer\PHPMailer(true);

        $mail->isSMTP();
        $mail->Host = 'mail.eagleaceclub.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'notification@eagleaceclub.com';
        $mail->Password = 'Light123!@#Light123!@#';
        $mail->SMTPSecure = 'tls';
        $mail->Port = '587';
        $mail->setFrom('notification@eagleaceclub.com', 'EAC Global');
        $mail->addAddress($email, $fullName);
        $mail->isHTML(true);
        $mail->Subject = "$subject";
        $mail->Body =  "$sendMail" ;
        $mail->send();
    }
    function welcomeMember($fullName, $email, $msg, $subject){
        require '../../../../vendor/autoload.php';

        $mail = new  PHPMailer\PHPMailer\PHPMailer(true);

        $mail->isSMTP();
        $mail->Host = 'mail.eagleaceclub.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'notification@eagleaceclub.com';
        $mail->Password = 'Light123!@#Light123!@#';
        $mail->SMTPSecure = 'tls';
        $mail->Port = '587';
        $mail->setFrom('notification@eagleaceclub.com', 'EAC Global');
        $mail->addAddress($email, $fullName);
        $mail->isHTML(true);
        $mail->Subject = "$subject";
        $mail->Body = "$msg";
        $mail->send();
    }
    private function notifications($msg){
        return '<div style="margin:0;padding:0" bgcolor="#FFFFFF"><table width="100%" height="100%" style="min-width:348px" border="0" cellspacing="0" cellpadding="0" lang="en"><tbody><tr height="32" style="height:32px"><td></td></tr><tr align="center"><td><div><div></div></div><table border="0" cellspacing="0" cellpadding="0" style="padding-bottom:20px;max-width:516px;min-width:220px"><tbody><tr><td width="8" style="width:8px"></td><td><div style="border-style:solid;border-width:thin;border-color:#dadce0;border-radius:8px;padding:40px 20px" align="center" class="m_6127297298360850946mdv2rw"><img src="https://eagleaceclub.com/home/img/logo_color.png" width="74" height="74" aria-hidden="true" style="margin-bottom:16px" alt="Google" class="CToWUd" data-bit="iit"><div style="font-family:Google Sans,Roboto,RobotoDraft,Helvetica,Arial,sans-serif;border-bottom:thin solid #dadce0;color:rgba(0,0,0,0.87);line-height:32px;padding-bottom:4px;text-align:center;word-break:break-word"> </div><div style="font-family:Roboto-Regular,Helvetica,Arial,sans-serif;font-size:14px;color:rgba(0,0,0,0.87);line-height:20px;padding-top:20px;text-align: left;">'.$msg.'<div style="padding-top:32px;text-align:center"></div></div></div><div style="text-align:left"><div style="font-family:Roboto-Regular,Helvetica,Arial,sans-serif;color:rgba(0,0,0,0.54);font-size:11px;line-height:18px;padding-top:12px;text-align:center"><div>You are receiving this email because you are a valued member of the Eagle Ace Club.</div><div style="direction:ltr">&#169; 2024 EAC Global, <a class="m_6127297298360850946afal" style="font-family:Roboto-Regular,Helvetica,Arial,sans-serif;color:rgba(0,0,0,0.54);font-size:11px;line-height:18px;padding-top:12px;text-align:center">Singapore</a></div></div></div></td><td width="8" style="width:8px"></td></tr></tbody></table></td></tr><tr height="32" style="height:32px"><td></td></tr></tbody></table></div>';
    }
    public function getAccountBalance(){
        include "$this->dbLink";
        $user_ID = $this->get_data("users","email='$this->eac_email'","id");
        $getTableName = $this->get_data("ss_role_uses","user_id='$user_ID'","getTable");
        $xc = mysqli_query($conn, "SELECT SUM(amount) as total_input FROM $getTableName WHERE TransactionType='input'");
        $yc = mysqli_query($conn, "SELECT SUM(amount) as total_output FROM $getTableName WHERE TransactionType='output_OK'");
        $input = mysqli_fetch_assoc($xc);
        $output = mysqli_fetch_assoc($yc);
        return $input['total_input'] - $output['total_output'];
    }
    private function getPrefix(){
        include "$this->dbLink";
        $xc = mysqli_query($conn, "SELECT COUNT(id) as totalActive FROM members");
        $TAC = mysqli_fetch_assoc($xc)['totalActive'];
        if ($TAC < 128) {
            return "A";
        } else if ($TAC < 478) {
            return "B";
        } else if ($TAC < 988) {
            return "C";
        } else if ($TAC < 2008) {
            return "D";
        } else if ($TAC < 2288) {
            return "E";
        } else if ($TAC < 3000) {
            return "F";
        } else {
            return "G";
        }
    }
    private function welcomeNote($fullName,$accInfo): string{
        return '<div class=""><div id=":p5" tabindex="-1"></div><div id=":ov" class="ii gt" jslog="20277; u014N:xr6bB; 1:WyIjdGhyZWFkLWY6MTgxMDIxMDY0NDIxODMyNjI1NiJd; 4:WyIjbXNnLWY6MTgxMDIxMDY0NDIxODMyNjI1NiIsbnVsbCxudWxsLG51bGwsbnVsbCxudWxsLG51bGwsbnVsbCxudWxsLG51bGwsbnVsbCxudWxsLG51bGwsbnVsbCxudWxsLG51bGwsbnVsbCxudWxsLG51bGwsbnVsbCxudWxsLG51bGwsbnVsbCxudWxsLDBd"><div id=":ou" class="a3s aiL msg6127297298360850946"><u></u><div style="margin:0;padding:0" bgcolor="#FFFFFF"><table width="100%" height="100%" style="min-width:348px" border="0" cellspacing="0" cellpadding="0" lang="en"><tbody><tr height="32" style="height:32px"><td></td></tr><tr align="center"><td><div><div></div></div><table border="0" cellspacing="0" cellpadding="0" style="padding-bottom:20px;max-width:516px;min-width:220px"><tbody><tr><td width="8" style="width:8px"></td><td><div style="border-style:solid;border-width:thin;border-color:#dadce0;border-radius:8px;padding:40px 20px" align="center" class="m_6127297298360850946mdv2rw"><img src="https://eagleaceclub.com/home/img/logo_color.png" width="74" height="74" aria-hidden="true" style="margin-bottom:16px" alt="Google" class="CToWUd" data-bit="iit"><div style="font-family:Google Sans,Roboto,RobotoDraft,Helvetica,Arial,sans-serif;border-bottom:thin solid #dadce0;color:rgba(0,0,0,0.87);line-height:32px;padding-bottom:24px;text-align:center;word-break:break-word"><div style="font-size:24px">Welcome to Eagle Ace Club</div> </div><div style="font-family:Roboto-Regular,Helvetica,Arial,sans-serif;font-size:14px;color:rgba(0,0,0,0.87);line-height:20px;padding-top:20px;text-align: left;">Dear '.$fullName.',<br> We are thrilled to have you as part of our dynamic community of philanthropic entrepreneurs. By joining EAC, you&#39;ve taken the first step toward unlocking incredible financial opportunities while contributing to social and economic development.<p></p><h3>What to Expect:</h3><ul><li><strong>Multiple Income Streams</strong>: Our crowdfunding matrix ensures you earn from various sources, maximizing your financial potential.</li><li><strong>Referral Bonuses</strong>: Earn $20 for each person you refer and help others join the EAC family.</li><li><strong>Matching Bonuses</strong>: Receive a 500% matching bonus every time you cycle out of a board.</li><li><strong>Residual Income</strong>: With free re-entry into multiple boards, you can secure lifelong earnings.</li></ul><h3>Your Next Steps:</h3><ol><li><strong>Login Details:</strong><br>'.$accInfo.'</li><li><strong>Complete Your Profile</strong>: Log in to your account and make sure your details are up-to-date.</li><li><strong>Invite Others</strong>: Start referring new members to grow your network and unlock more rewards.</li><li><strong>Stay Connected</strong>: Keep an eye on your inbox for updates, tips, and opportunities to maximize your EAC experience.</li></ol><p>At EAC, we&#39;re committed to supporting you every step of the way. Should you have any questions or need assistance, our team is always here to help. Together, we will achieve financial freedom and make a positive impact on the world.</p><p>Once again, welcome aboard! We look forward to seeing you thrive in the EAC community.</p><p>Best regards,<br>The Eagle Ace Club Team<br></p><div style="padding-top:32px;text-align:center"></div></div></div><div style="text-align:left"><div style="font-family:Roboto-Regular,Helvetica,Arial,sans-serif;color:rgba(0,0,0,0.54);font-size:11px;line-height:18px;padding-top:12px;text-align:center"><div>You are receiving this email because you are a valued member of the Eagle Ace Club.</div><div style="direction:ltr">&#169; 2024 EAC Global, <a class="m_6127297298360850946afal" style="font-family:Roboto-Regular,Helvetica,Arial,sans-serif;color:rgba(0,0,0,0.54);font-size:11px;line-height:18px;padding-top:12px;text-align:center">Singapore</a></div></div></div></td><td width="8" style="width:8px"></td></tr></tbody></table></td></tr><tr height="32" style="height:32px"><td></td></tr></tbody></table></div></div><div class="yj6qo"></div><div class="yj6qo"></div><div class="yj6qo"></div></div><div class="WhmR8e" data-hash="0"></div></div>';
    }
    public function updateTNC(){
        include "$this->dbLink";
        try {
            $conn = new PDO ("mysql:host=$servername;dbname=$dbname", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $sql = "UPDATE members SET tnc='1' WHERE username='$this->eac_email'";
            $stmt = $conn->prepare($sql);
            if ($stmt->execute()) {return true;}
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return false;
        }
        $conn = null;
    }
    public function newActivation($transactionID,$handlingFee,$payingAmount,$subscription,$paymentWallet){
        include "$this->dbLink";
        $userAccNo = $this->get_data("members","username='$this->eac_email'","account_no");
        $wallet_id = $this->get_data("wallet_ads","address_tokens='$paymentWallet'","id");
        $receivingWallet = $this->get_data("wallet_ads","address_tokens='$paymentWallet'","wallet_id");
        $member_id = '['.$this->eac_email.']'." - ".$this->get_data("members","username='$this->eac_email'","firstName")." ".$this->get_data("members","username='$this->eac_email'","lastName");

        try {
            $conn = new PDO ("mysql:host=$servername;dbname=$dbname", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $sql = "INSERT INTO activation_tb(narration,transactionID,handlingFees,payingAmount,subscriptionTYP,receivingWallet,status,userAccNo,senders_trs_id,play_load)
                    VALUES ('SIGNUP_FEE','$transactionID','$handlingFee','$payingAmount','$subscription','$wallet_id','PENDING','$userAccNo','USDT-PAYMENT','')";
            $stmt = $conn->prepare($sql);
            $api_url = 'https://api.starlynxsolutions.com/usdt_api';
            $api_key = $this->get_data("app_settings","id='1'","api_key");
            $api_sec_id = $this->get_data("app_settings","id='1'","api_sec_id");
            $server_base_url = $this->get_data("app_settings","id='1'","server_base_url");
            $product_id = $this->get_data("app_settings","id='1'","product_id");
            $data = array(
                "action" => "usdt_payment",
                "api_sec_id" => $api_sec_id,
                "sec_key" => $api_sec_id,
                "transID" => $transactionID,
                "payAmount" => $payingAmount,
                "base_url" => $server_base_url,
                "handlingFee" => $handlingFee,
                "product_id" => $product_id,
                "receivingWallet" => $receivingWallet,
                "member_id" => $member_id,
            );
            $ch = curl_init($api_url);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Authorization: Bearer ' . $api_key,
                'Content-Type: application/x-www-form-urlencoded'
            ));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
            $response = curl_exec($ch);
            curl_close($ch);
            $res = json_decode($response, true);
            if ($res && isset($res[0]['responseCode'])) {
                $responseCode = $res[0]['responseCode'];
            }
            if ($responseCode == "-1"){
                if ($stmt->execute()) {
                    $alert02 = "Hi System Admin,<br>New Payment in progress<br>Amount:$payingAmount<br>Handling Fee:$handlingFee<br>Wallet No:$receivingWallet<br>Tranasction ID:$transactionID<br><br>Best regards,<br>Eagle Ace Club";
                    $this->userMailAlert("Christian Turkson","xcubeghana@gmail.com",$alert02,"EAC New USDT Payment");
                    return true;
                }
            }else{
                return false;
            }

        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return false;
        }
        $conn = null;
    }
    private function apiCallUSDT($transactionID,$payAmount,$handlingFee){
        $api_url = 'https://api.starlynxsolutions.com/usdt_api';
        $api_key = $this->get_data("app_settings","id='1'","api_key");
        $api_sec_id = $this->get_data("app_settings","id='1'","api_sec_id");
        $server_base_url = $this->get_data("app_settings","id='1'","server_base_url");
        $product_id = $this->get_data("app_settings","id='1'","product_id");
        $data = array(
            "action" => "usdt_payment",
            "api_sec_id" => $api_sec_id,
            "sec_key" => $api_sec_id,
            "transID" => $transactionID,
            "payAmount" => $payAmount,
            "base_url" => $server_base_url,
            "handlingFee" => $handlingFee,
            "product_id" => $product_id
        );
        $ch = curl_init($api_url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Authorization: Bearer ' . $api_key,
            'Content-Type: application/x-www-form-urlencoded'
        ));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        $response = curl_exec($ch);
        curl_close($ch);
        $res = json_decode($response, true);
        if ($res && isset($res[0]['responseCode'])) {
            $responseCode = $res[0]['responseCode'];
        }
       if ($responseCode == "-1"){
           return true;
       }else{
           return false;
       }
    }
    public function updateTransState($transID){
        include "$this->dbLink";
        try {
            $conn = new PDO ("mysql:host=$servername;dbname=$dbname", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $sql = "UPDATE activation_tb SET status='CANCELED' WHERE transactionID='$transID'";
            $stmt = $conn->prepare($sql);
            if ($stmt->execute()) {return true;}
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return false;
        }
        $conn = null;
    }
    public function newTokenActivation($transactionID,$handlingFee,$payingAmount,$subscription,$eacToken){
        include "$this->dbLink";
        $placement = "";
        $userAccNo = $this->get_data("members","username='$this->eac_email'","account_no");
        $paymentWallet = "EACwd1dhQUPceiRncPnYwQ6owXHwzeCius";
        $wallet_id = $this->get_data("wallet_ads","address_tokens='$paymentWallet'","id");
        $locDate = $this->localDate(0);
        $fullName = $this->get_data("members","username='$this->eac_email'","firstName")." ".$this->get_data("members","username='$this->eac_email'","lastName");
        $eac_email = $this->get_data("members","username='$this->eac_email'","email");
        $subscription = "PAY4SELF";

        try {
            $conn = new PDO ("mysql:host=$servername;dbname=$dbname", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $sql = "INSERT INTO activation_tb(narration,transactionID,handlingFees,payingAmount,subscriptionTYP,receivingWallet,status,userAccNo,senders_trs_id,play_load)
                    VALUES ('SIGNUP_FEE','$transactionID','$handlingFee','$payingAmount','$subscription','$wallet_id','COMPLETE','$userAccNo','--','CASH-TOKEN')";
            $sql01 = "UPDATE eac_tokens SET token_state='1',lastUpdated='$locDate',used_by='$this->eac_email' WHERE token='$eacToken'";

            $sql02 = "UPDATE members SET activation='1',board='FEEDER_01',promo_bonus='1',paidFor='$subscription', dob='01.01.1990', payment_state='PAID', acc_typ='PAY4SELF' WHERE username='$this->eac_email'";
            $freeToken = "INSERT INTO member_token_wallet(eac_account_no,amount,tansTYP,narration,transFrom) VALUES ('$userAccNo','50','INPUT','EAC-ASSITS TOKEN PAYMENT','TOKEN SYSTEM')";

            $stmt = $conn->prepare($sql);
            $stmt01 = $conn->prepare($sql01);
            $stmt02 = $conn->prepare($sql02);
            $token_stmt = $conn->prepare($freeToken);

            if ($stmt->execute()) {
                $stmt01->execute();

                $token_stmt->execute();
                $stmt02->execute();

                $alert0 = "Hello $fullName,<br>Congratulations! You've taken a great step forward! Your EAC account has been successfully activated, and we're excited to support you on this journey.<br><br>Remember, every achievement starts with the decision to try, and you're already on the path to success. Keep moving forward!<br><br>To view your invoice, click the link below: <br><a href='https://eagleaceclub.com/member_app/eac_invoice'>View Invoice</a><br><br><br>Thank you for choosing to grow with us!<br><br>Best regards,<br>Eagle Ace Club<br>";
                //$this->userMailAlert("$fullName","$eac_email",$alert0,"Eagle Ace Club Activation Successfully");

                return true;
            }
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return false;
//            echo  $e;
        }
        $conn = null;
    }
    public function p4mTokenSignup($transactionID,$handlingFee,$payingAmount,$subscription,$eac_p4m,$eacUserID){
        include "$this->dbLink";

        $userAccNo = $this->get_data("members","username='$eacUserID'","account_no");
        $locDate = $this->localDate(0);
        $fullName = $this->get_data("members","username='$eacUserID'","firstName")." ".$this->get_data("members","username='$eacUserID'","lastName");
        $eac_email = $this->get_data("members","username='$eacUserID'","email");

        $paidByID = $this->get_data("eac_tokens","token='$eac_p4m'","created_by");
        try {
            $conn = new PDO ("mysql:host=$servername;dbname=$dbname", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $sql = "INSERT INTO activation_tb(narration,transactionID,handlingFees,payingAmount,subscriptionTYP,receivingWallet,status,userAccNo,senders_trs_id)
                    VALUES ('SIGNUP_FEE','$transactionID','$handlingFee','$payingAmount','$subscription','0','COMPLETE','$userAccNo','--')";
            $sql02 = "UPDATE members SET activation='1',board='FEEDER_01',promo_bonus='1',paidFor='$paidByID',dob='01.01.1990',payment_state='PAID',acc_typ='FREETOKEN' WHERE username='$eacUserID'";
            $sql03 = "UPDATE eac_tokens SET token_state='1',used_by='$eacUserID',lastUpdated='$locDate' WHERE token='$eac_p4m'";

            $stmt = $conn->prepare($sql);
            $stmt02 = $conn->prepare($sql02);
            $stmt03 = $conn->prepare($sql03);

            if ($stmt->execute()) {
                $stmt02->execute();
                $stmt03->execute();
                return true;
            }
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return false;
//            echo  $e;
        }
        $conn = null;
    }
    public function p4mTokenActivation($transactionID,$handlingFee,$payingAmount,$subscription,$eacUserID){
        include "$this->dbLink";

        $userAccNo = $this->get_data("members","username='$eacUserID'","account_no");
        $locDate = $this->localDate(0);
        $fullName = $this->get_data("members","username='$eacUserID'","firstName")." ".$this->get_data("members","username='$eacUserID'","lastName");
        $eac_email = $this->get_data("members","username='$eacUserID'","email");

        $paidByID = $this->eac_email;
        try {
            $conn = new PDO ("mysql:host=$servername;dbname=$dbname", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $sql = "INSERT INTO activation_tb(narration,transactionID,handlingFees,payingAmount,subscriptionTYP,receivingWallet,status,userAccNo,senders_trs_id)
                    VALUES ('SIGNUP_FEE','$transactionID','$handlingFee','$payingAmount','$subscription','0','COMPLETE','$userAccNo','--')";
            $sql02 = "UPDATE members SET activation='1',board='FEEDER_01',promo_bonus='1',paidFor='$paidByID',dob='01.01.1990',payment_state='PAID' WHERE username='$eacUserID'";

            $stmt = $conn->prepare($sql);
            $stmt02 = $conn->prepare($sql02);

            if ($stmt->execute()) {
                $stmt02->execute();
                return true;
            }
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return false;
//            echo  $e;
        }
        $conn = null;
    }
    public function balanceActivation($transactionID,$handlingFee,$payingAmount,$subscription,$eacUserID){
        include "$this->dbLink";

        $userAccNo = $this->get_data("members","username='$eacUserID'","account_no");
        $locDate = $this->localDate(0);
        $fullName = $this->get_data("members","username='$eacUserID'","firstName")." ".$this->get_data("members","username='$eacUserID'","lastName");
        $eac_email = $this->get_data("members","username='$eacUserID'","email");

        try {
            $conn = new PDO ("mysql:host=$servername;dbname=$dbname", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $sql = "INSERT INTO activation_tb(narration,transactionID,handlingFees,payingAmount,subscriptionTYP,receivingWallet,status,userAccNo,senders_trs_id)
                    VALUES ('SIGNUP_FEE','$transactionID','$handlingFee','$payingAmount','$subscription','0','COMPLETE','$userAccNo','--')";
            $sql02 = "UPDATE members SET activation='1',board='FEEDER_01',promo_bonus='1',paidFor='$subscription',dob='01.01.1990',payment_state='PAID', acc_typ='CASH-BALANCE' WHERE username='$eacUserID'";

            $stmt = $conn->prepare($sql);
            $stmt02 = $conn->prepare($sql02);

            if ($stmt->execute()) {
                $stmt02->execute();
                return true;
            }
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return false;
//            echo  $e;
        }
        $conn = null;
    }
    private function getEmpoFundNextInLine(){
        include "$this->dbLink";
        $mt = null;
        $x = mysqli_query($conn, "SELECT * FROM board_epo_fund WHERE filled='0' || filled='1'");
        while ($h = mysqli_fetch_assoc($x)) {
            $activeMember = $h['eac_username'];
            $memberHasDownlines = $this->countEmpoFundDownline($activeMember);
            if ($memberHasDownlines >= 2) {continue;}
            $mt = $h['eac_username'];
            break;
        }
        return $mt;
    }
    private function getPhoenixGratitudeNextInLine(){
        include "$this->dbLink";
        $mt = null;
        $x = mysqli_query($conn, "SELECT * FROM board_phoenix_gratitude WHERE filled='0' || filled='1'");
        while ($h = mysqli_fetch_assoc($x)) {
            $activeMember = $h['eac_username'];
            $memberHasDownlines = $this->countPhoenixGratitudeDownline($activeMember);
            if ($memberHasDownlines >= 2) {continue;}
            $mt = $h['eac_username'];
            break;
        }
        return $mt;
    }
    public function updateWalletAddress($trc_wallet)
    {
        include "$this->dbLink";
        try {

            $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $sql = "UPDATE members SET address_wallet = :trc_wallet WHERE username = :eac_email";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':trc_wallet', $trc_wallet);
            $stmt->bindParam(':eac_email', $this->eac_email);
            if ($stmt->execute()) {
                return true;
            }
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return false;
        } finally {
            $conn = null;
        }
    }
    public function updateUserProfileData($fName,$lName,$myGender,$dob,$myPhoneNum,$myAddress,$myTypID,$myIDNum,$savePath)
    {
        include "$this->dbLink";
        try {

            $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $sql = "UPDATE members 
            SET firstName = :fName, lastName = :lName, gender = :myGender, phone = :myPhone, address = :myAddress, id_typ = :myTypID, id_no = :myIDnum, img_url = :imgProfile, dob = :dob WHERE username = :eac_email";
            $stmt = $conn->prepare($sql);

            $stmt->bindParam(':eac_email', $this->eac_email);
            $stmt->bindParam(':fName', $fName);
            $stmt->bindParam(':lName', $lName);
            $stmt->bindParam(':myGender', $myGender);
            $stmt->bindParam(':myPhone', $myPhoneNum);
            $stmt->bindParam(':myAddress', $myAddress);
            $stmt->bindParam(':myTypID', $myTypID);
            $stmt->bindParam(':myIDnum', $myIDNum);
            $stmt->bindParam(':imgProfile', $savePath);
            $stmt->bindParam(':dob', $dob);
            if ($stmt->execute()) {
                return true;
            }
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return false;
        } finally {
            $conn = null;
        }
    }
    public function countEmpoFundDownline($activeMember){
        include "$this->dbLink";
        $x = mysqli_query($conn, "SELECT COUNT(id) AS mem_count FROM board_epo_fund WHERE sponsor='$activeMember'");
        $y = mysqli_fetch_assoc($x);
        if ($y['mem_count']){
            return $y['mem_count'];
        }else{
            return 0;
        }
    }
    public function countPhoenixGratitudeDownline($activeMember){
        include "$this->dbLink";
        $x = mysqli_query($conn, "SELECT COUNT(id) AS mem_count FROM board_phoenix_gratitude WHERE sponsor='$activeMember'");
        $y = mysqli_fetch_assoc($x);
        if ($y['mem_count']){
            return $y['mem_count'];
        }else{
            return 0;
        }
    }
    public function eacBonusAcc(){
        include "$this->dbLink";
        $pass_b = $this->get_data("members","username='$this->eac_email'","pass_b");
        $eac_fName = $this->get_data("members","username='$this->eac_email'","firstName")." 01";
        $eac_fName2 = $this->get_data("members","username='$this->eac_email'","firstName")." 02";
        $eac_lName = $this->get_data("members","username='$this->eac_email'","lastName");
        $eac_email = $this->get_data("members","username='$this->eac_email'","email");
        $eac_phoneNo = $this->get_data("members","username='$this->eac_email'","phone");
        $board = $this->get_data("members","username='$this->eac_email'","board");
        $countryName = $this->get_data("members","username='$this->eac_email'","country");
        $dob = $this->get_data("members","username='$this->eac_email'","dob");
        $eac_u = explode("-",$this->eac_email);

        $countryPrefix = $eac_u[0];
        $accNo1 = $this->generateRandomNumeric(6);
        $accNo2 = $this->generateRandomNumeric(6);

        $eacUserID_1 = $countryPrefix.'-'.$accNo1;
        $ecaAccNo_1 = 'EAC'.substr($countryPrefix,2).$accNo1;
        $eacUserID_2 = $countryPrefix.'-'.$accNo2;
        $ecaAccNo_2 = 'EAC'.substr($countryPrefix,2).$accNo2;
        $defaultIMG = "assets/media/avatars/istockphoto-1337144146-612x612.jpg";
        $fullName = $this->get_data("members","username='$this->eac_email'","firstName")." ".$this->get_data("members","username='$this->eac_email'","lastName");
        $eac_email = $this->get_data("members","username='$this->eac_email'","email");

        try {
            $conn = new PDO ("mysql:host=$servername;dbname=$dbname", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $bonus01 = "INSERT INTO members(activation,verified,pass_b,firstName,lastName,email,phone,blocked,log_count,gender,board,country,address,dob,username,sponsor_username,id_typ,id_no,account_no,t_pin,img_url,trans_recovery_code,trans_pin,promo_bonus,paidFor,eac_bonus_account,payment_state)
                          VALUES ('1','0','$pass_b','$eac_fName','$eac_lName','$eac_email','$eac_phoneNo','0','0','0','$board','$countryName','0','$dob','$eacUserID_1','A083-010690','0','0','$ecaAccNo_1','0','$defaultIMG','0','0','1','PROMO','$this->eac_email','PAID')";
            $bonus02 = "INSERT INTO members(activation,verified,pass_b,firstName,lastName,email,phone,blocked,log_count,gender,board,country,address,dob,username,sponsor_username,id_typ,id_no,account_no,t_pin,img_url,trans_recovery_code,trans_pin,promo_bonus,paidFor,eac_bonus_account,payment_state)
                          VALUES ('1','0','$pass_b','$eac_fName2','$eac_lName','$eac_email','$eac_phoneNo','0','0','0','$board','$countryName','0','$dob','$eacUserID_2','A083-010690','0','0','$ecaAccNo_2','0','$defaultIMG','0','0','1','PROMO','$this->eac_email','PAID')";
            $lockBonus = "UPDATE members SET promo_bonus='1' WHERE username='$this->eac_email'";

            $stmt01 = $conn->prepare($bonus01);
            $stmt02 = $conn->prepare($bonus02);
            $stmt03 = $conn->prepare($lockBonus);

            if ($stmt01->execute()) {
                $stmt03->execute();
                $stmt02->execute();
                $this->setFeederBoard($eacUserID_1,"PROMO_BONUS");
                $this->setFeederBoard($eacUserID_2,"PROMO_BONUS");

                $alert0 = "Hello $fullName,<br>Congratulations! Your EAC Bonus account has been successfully activated, Kindly find the login detils.<br><br>Username 1: $eacUserID_1<br>Username 2: $eacUserID_2<br>Kindly use your current password to login on both accounts.<br><br>Thank you for choosing to grow with us!<br><br>Best regards,<br>Eagle Ace Club<br>";
                $this->userMailAlert("$fullName","$eac_email",$alert0,"ECA bonus account is active");
                return true;
            }
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return false;
        }
        $conn = null;
    }
    public function generateEAC_Token($eac_quantity, $token_value, $token_typ,$total) {
        include "$this->dbLink";
        $dated = $this->localDate(0);
        $myTokenBalance = $this->get_data("members","username='$this->eac_email'","token_balance")-$total;
        $accNo = $this->get_data("members","username='$this->eac_email'","account_no");
        $nar = "GENERATED $eac_quantity SIGNUP-LINK";
        try {
            $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $sql = "INSERT INTO eac_tokens(token, token_value, token_state, token_typ, created_by, used_by, sha_Token) 
                VALUES (:token, :token_value, '0', :token_typ, :created_by, '0', :sha_Token)";
            $sql03 = "INSERT INTO member_token_wallet(eac_account_no,amount,tansTYP,created_date,narration,transFrom) 
                VALUES (:accNo, :total, 'OUTPUT',NOW(),:nar,'TOKEN-MANAGER')";

            $stmt = $conn->prepare($sql);
            $stmt03 = $conn->prepare($sql03);

            for ($i = $eac_quantity; $i > 0; $i--) {
                $token = strtoupper($this->generateRandomString(15));
                $sha_Token = password_hash($token, PASSWORD_DEFAULT);

                $stmt->bindParam(':token', $token);
                $stmt->bindParam(':token_value', $token_value);
                $stmt->bindParam(':token_typ', $token_typ);
                $stmt->bindParam(':created_by', $this->eac_email);
                $stmt->bindParam(':sha_Token', $sha_Token);

                $stmt03->bindParam(':accNo',$accNo);
                $stmt03->bindParam(':total',$total);
                $stmt03->bindParam(':nar',$nar);

                if (!$stmt->execute()&&$stmt03->execute()) {
                    return false;
                }
            }

            $stmt03->execute();

            $conn = null;
            return true;

        } catch (PDOException $e) {
            echo $e;
            return false;
        }
    }
    public function setAdminIncentive($ceo_amount,$all_amount)
    {
        include "$this->dbLink";

        try {
            $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $sql_01 = "INSERT INTO transactions(eac_account_no,trans_type,amount,trans_label,trans_from,trans_to)VALUES ('EAC83267084','INPUT','$ceo_amount','ADMIN SYSTEM BONUS','SYS-ADMIN','-')"; //CEO
            $sql_02 = "INSERT INTO transactions(eac_account_no,trans_type,amount,trans_label,trans_from,trans_to)VALUES ('EAC83051057','INPUT','$all_amount','ADMIN SYSTEM BONUS','SYS-ADMIN','-')"; //MOTOGASHI
            $sql_03 = "INSERT INTO transactions(eac_account_no,trans_type,amount,trans_label,trans_from,trans_to)VALUES ('EAC83026632','INPUT','$all_amount','ADMIN SYSTEM BONUS','SYS-ADMIN','-')"; //HANSONIC
            $sql_04 = "INSERT INTO transactions(eac_account_no,trans_type,amount,trans_label,trans_from,trans_to)VALUES ('EAC83769832','INPUT','$all_amount','ADMIN SYSTEM BONUS','SYS-ADMIN','-')"; //PRAGMATIC
            $sql_05 = "INSERT INTO transactions(eac_account_no,trans_type,amount,trans_label,trans_from,trans_to)VALUES ('EAC83423397','INPUT','$all_amount','ADMIN SYSTEM BONUS','SYS-ADMIN','-')"; //ERICBANS
            $stmt01 = $conn->prepare($sql_01);
            $stmt02 = $conn->prepare($sql_02);
            $stmt03 = $conn->prepare($sql_03);
            $stmt04 = $conn->prepare($sql_04);
            $stmt05 = $conn->prepare($sql_05);
            $stmt01->execute();
            $stmt02->execute();
            $stmt03->execute();
            $stmt04->execute();
            $stmt05->execute();
            return true;
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return false;
        } finally {
            $conn = null;
        }
    }
    public function getNextSponsorInLine($tableName,$eac_username){
        include "$this->dbLink";

        $downlineCount = $this->countDownline($eac_username, $tableName);
        if ($downlineCount < 2) {
            return $eac_username;
        }

        $checkDownline = function($sponsor, $depth = 1) use ($conn, $tableName, &$checkDownline) {
            if ($depth > 3) { // Stop recursion after depth 3
                return null;
            }

            $result = mysqli_query($conn, "SELECT * FROM $tableName WHERE sponsor='$sponsor'");
            while ($row = mysqli_fetch_assoc($result)) {
                if ($this->countDownline($row['eac_username'], $tableName) < 2) {
                    return $row['eac_username'];
                }
                // Recursively check the next level, increasing depth
                $downlineResult = $checkDownline($row['eac_username'], $depth + 1);
                if ($downlineResult !== null) {
                    return $downlineResult;
                }
            }
            return null;
        };

        return $checkDownline($eac_username, 1);
    }
    private function getNextInLine($tableName){
        include "$this->dbLink";
        $mt = null;
        $x = mysqli_query($conn, "SELECT * FROM $tableName WHERE filled='0' || filled='1'");
        while ($h = mysqli_fetch_assoc($x)) {
            $activeMember = $h['eac_username'];
            $memberHasDownlines = $this->countDownline($activeMember,$tableName);
            if ($memberHasDownlines >= 2) {continue;}
            $mt = $h['eac_username'];
            break;
        }
        return $mt;
    }
    public function countDownline($activeMember,$table){
        include "$this->dbLink";
        $x = mysqli_query($conn, "SELECT COUNT(id) AS mem_count FROM $table WHERE sponsor='$activeMember'");
        $y = mysqli_fetch_assoc($x);
        if ($y['mem_count']){
            return $y['mem_count'];
        }else{
            return 0;
        }
    }
    public function countBoardID($activeMember){
        include "$this->dbLink";
        $x = mysqli_query($conn, "SELECT COUNT(id) AS mem_count FROM matrix_01_feeder_board WHERE board_id='$activeMember'");
        $y = mysqli_fetch_assoc($x);
        if ($y['mem_count']){
            return $y['mem_count'];
        }else{
            return 0;
        }
    }
    public function countDirectDownline($activeMember,$table){
        include "$this->dbLink";
        $x = mysqli_query($conn, "SELECT COUNT(id) AS mem_count FROM $table WHERE sponsor_username='$activeMember'");
        $y = mysqli_fetch_assoc($x);
        if ($y['mem_count']){
            return $y['mem_count'];
        }else{
            return 0;
        }
    }
    public function getAccTotal($activeMember){
        include "$this->dbLink";
        $INPUT = mysqli_query($conn, "SELECT SUM(amount) AS sum_input FROM transactions WHERE eac_account_no='$activeMember' AND trans_type = 'INPUT'");
        $OUTPUT = mysqli_query($conn, "SELECT SUM(amount) AS sum_output FROM transactions WHERE eac_account_no='$activeMember' AND trans_type = 'OUTPUT'");
        $credit = mysqli_fetch_assoc($INPUT);
        $debit = mysqli_fetch_assoc($OUTPUT);
        $accBalance = $credit['sum_input'] - $debit['sum_output'];
        return $accBalance ?? 0;
    }
    public function getTokenTotal($activeMember){
        include "$this->dbLink"; // Include the database connection
        $INPUT = mysqli_query($conn, "SELECT SUM(amount) AS sum_input FROM member_token_wallet WHERE eac_account_no='$activeMember' AND tansTYP = 'INPUT'");
        $OUTPUT = mysqli_query($conn, "SELECT SUM(amount) AS sum_output FROM member_token_wallet WHERE eac_account_no='$activeMember' AND tansTYP = 'OUTPUT'");
        $credit = mysqli_fetch_assoc($INPUT);
        $debit = mysqli_fetch_assoc($OUTPUT);
        $accBalance = $credit['sum_input'] - $debit['sum_output'];
        return $accBalance ?? 0;
    }
    public function getCycleOut($table){
        include "$this->dbLink";
        $query = "SELECT * FROM $table WHERE completed != '1' LIMIT 1";
        $result = mysqli_query($conn, $query);
        if ($result) {
            $row = mysqli_fetch_assoc($result);
            if (isset($row['eac_username'])) {
                return $row['eac_username'];
            }
            return 0;
        } else {
            error_log("Query failed: " . mysqli_error($conn));
            return 0;
        }
    }
    public function checkJumper($table){
        include "$this->dbLink";
        $query = "SELECT * FROM $table WHERE completed != '1' LIMIT 1";
        $result = mysqli_query($conn, $query);
        if ($result) {
            $row = mysqli_fetch_assoc($result);
            if (isset($row['id'])) {
                return $row['id'];
            }
            return 0;
        } else {
            error_log("Query failed: " . mysqli_error($conn));
            return 0;
        }
    }
    public function getFeeder_CO($table){
        include "$this->dbLink";
        $query = mysqli_query($conn, "SELECT eac_username FROM $table WHERE completed = '0' LIMIT 1");
        while ($row = mysqli_fetch_assoc($query)) {
            $ids = $row['eac_username'];
            $ff = $this->countMembers($ids, $table, 4, $conn);
            if ($ff >= 30) {
                return $ids;
            }
        }
        return null;
    }

    public function getFeeder_nCO($table,$count=30,$depth=4){
        include "$this->dbLink";
        $query = mysqli_query($conn, "SELECT eac_username FROM $table WHERE completed = '0'");
        while ($row = mysqli_fetch_assoc($query)) {
            $ids = $row['eac_username'];
            $ff = $this->countMembers($ids, $table, $depth, $conn);
            if ($ff >= $count) {
                return $ids;
            }
        }
        return null;
    }

    public function countMembers($sponsor_id, $table, $depth = 4) {
        include "$this->dbLink";  // Open the database connection once
        return $this->countUsersRecursive($sponsor_id,$table, $depth, $conn);
    }
    private function countUsersRecursive($sponsor_id,$table, $depth, $conn) {
        if ($depth == 0) {
            return 0; // Stop the recursion if depth is 0
        }
        // Query to get all users sponsored by the current sponsor
        $query = "SELECT eac_username FROM $table WHERE sponsor = '$sponsor_id'";
        $result = mysqli_query($conn, $query);
        $count = 0;
        while ($row = mysqli_fetch_assoc($result)) {
            $count++; // Count the direct user
            // Recursive call for each sponsored user, decreasing depth by 1
            $count += $this->countUsersRecursive($row['eac_username'],$table, $depth - 1, $conn);
        }
        return $count;
    }
    private function getMemberData($db,$eac_username){
        $query = "SELECT username, account_no, firstName AS first_name, lastName AS last_name, email, sponsor_username, cash_balance, token_balance, paidFor, acc_typ FROM members WHERE username = :eac_username";
        $stmt = $db->prepare($query);
        $stmt->bindValue(':eac_username', $eac_username, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    private function getActivationData($db,$userAccNo){
        $query = "SELECT subscriptionTYP, userAccNo, senders_trs_id, status, payingAmount FROM activation_tb WHERE userAccNo = :userAccNo";
        $stmt = $db->prepare($query);
        $stmt->bindValue(':userAccNo', $userAccNo, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    private function getSponsorData($db,$username){
        $query = "SELECT username, account_no, sponsor_username FROM members WHERE username = :username";
        $stmt = $db->prepare($query);
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    private function insertTransaction($db, $accountNo, $type, $amount, $label,$trans_from='SYSTEM', $trans_to='-'){
        $query = "INSERT INTO transactions (eac_account_no, trans_type, amount, trans_label, trans_from, trans_to) VALUES (:accountNo, :type, :amount, :label, :trans_from, :trans_to)";
        $stmt = $db->prepare($query);
        $stmt->bindValue(':accountNo', $accountNo, PDO::PARAM_STR);
        $stmt->bindValue(':type', $type, PDO::PARAM_STR);
        $stmt->bindValue(':amount', $amount, PDO::PARAM_INT);
        $stmt->bindValue(':label', $label, PDO::PARAM_STR);
        $stmt->bindValue(':trans_from', $trans_from, PDO::PARAM_STR);
        $stmt->bindValue(':trans_to', $trans_to, PDO::PARAM_STR);
        $stmt->execute();
    }
    private function insertSysTransaction($db, $accountNo, $type, $amount, $label, $fromAccount){
        $query = "INSERT INTO sys_transactions (eac_account_no, trans_type, amount, trans_label, trans_from, trans_to) VALUES (:accountNo, :type, :amount, :label, 'SYSTEM', :fromAccount)";
        $stmt = $db->prepare($query);
        $stmt->bindValue(':accountNo', $accountNo, PDO::PARAM_STR);
        $stmt->bindValue(':type', $type, PDO::PARAM_STR);
        $stmt->bindValue(':amount', $amount, PDO::PARAM_INT);
        $stmt->bindValue(':label', $label, PDO::PARAM_STR);
        $stmt->bindValue(':fromAccount', $fromAccount, PDO::PARAM_STR);
        $stmt->execute();
    }
    private function insertMLM_Program($db, $eac_username, $program_name, $amount, $label, $transTyp, $payment_status){
        $query = "INSERT INTO mlm_networks (eac_username, program_name, amount, label, transTyp, payment_status) VALUES (:eac_username, :program_name, :amount, :label, :transTyp, :payment_status)";
        $stmt = $db->prepare($query);
        $stmt->bindValue(':eac_username', $eac_username);
        $stmt->bindValue(':program_name', $program_name);
        $stmt->bindValue(':amount', $amount);
        $stmt->bindValue(':label', $label);
        $stmt->bindValue(':transTyp', $transTyp);
        $stmt->bindValue(':payment_status', $payment_status);
        $stmt->execute();
    }
    private function updateMemberBoard($db, $username, $board, $cashBalance, $tokenBalance){
        $query = "UPDATE members SET board = :board, cash_balance = :cashBalance, token_balance = :tokenBalance, last_update = NOW()  WHERE username = :username";
        $stmt = $db->prepare($query);
        $stmt->bindValue(':board', $board, PDO::PARAM_STR);
        $stmt->bindValue(':cashBalance', $cashBalance, PDO::PARAM_INT);
        $stmt->bindValue(':tokenBalance', $tokenBalance, PDO::PARAM_INT);
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        $stmt->execute();
    }
    private function completeUserBoard($db, $username, $table){
        $jump_over="";
        if ($table == "matrix_01_feeder_board"){
            $jumper = $this->checkJumper($table);
            $getID = $this->get_data($table,"eac_username='$username'","id");
            if ($getID != $jumper){
                $jump_over=" jump_over='1',";
            }else{
                $jump_over="";
            }
        }else{
            $jump_over="";
        }
        $query = "UPDATE $table SET completed = 1, $jump_over last_update = NOW()  WHERE eac_username = :username";
        $stmt = $db->prepare($query);
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        $stmt->execute();
    }
    private function addUserToNextBoard($db, $username, $table, $sponsorUsername){
        $query = "INSERT INTO $table (eac_username, sponsor, pay_type, filled, completed) VALUES (:username, :sponsor, 'AUTO_PAYMENT', 0, 0)";
        $stmt = $db->prepare($query);
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        $stmt->bindValue(':sponsor', $sponsorUsername, PDO::PARAM_STR);
        $stmt->execute();
    }
    private function addUserToOtherNetworks($db, $username, $table, $sponsorUsername, $amount){
        $query = "INSERT INTO $table (eac_username, sponsor, amount, filled, completed) VALUES (:username, :sponsor, :amount, 0,0)";
        $stmt = $db->prepare($query);
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        $stmt->bindValue(':sponsor', $sponsorUsername, PDO::PARAM_STR);
        $stmt->bindValue(':amount', $amount, PDO::PARAM_STR);
        $stmt->execute();
    }
    private function logMemberNetwork($db,$networkName, $eacUsername){
        $query = "INSERT INTO eac_networks (name,eac_username) VALUES (:networkName, :eacUsername)";
        $stmt = $db->prepare($query);
        $stmt->bindValue(':networkName', $networkName, PDO::PARAM_STR);
        $stmt->bindValue(':eacUsername', $eacUsername, PDO::PARAM_STR);
        $stmt->execute();
    }
    private function updateFilled($db, $username, $table, $filledCount){
        $query = "UPDATE $table SET filled = :filledCount  WHERE eac_username = :username";
        $stmt = $db->prepare($query);
        $stmt->bindValue(':filledCount', $filledCount, PDO::PARAM_INT);
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        $stmt->execute();
    }
    private function getFilled($starterNext,$table){
        return $this->get_data($table, "eac_username='$starterNext'", "filled") ?: 0;
    }


    private function getFeeder01RewardConstants(){
        return [
            'COB' => 230,
            'SPONSOR_BONUS' => 20,
            'UPGRADE' => 220,
            'GEN01' => 50,
            'GEN02' => 5,
            'LEV01' => 30,
            'LEV02' => 10,
            'LEV03' => 10,
        ];
    }
    private function getFeeder02RewardConstants(){
        return [
            'COB' => 750,
            'SPONSOR_BONUS' => 0,
            'UPGRADE' => 700,
            'GEN01' => 250,
            'GEN02' => 25,
            'LEV01' => 40,
            'LEV02' => 40,
            'LEV03' => 20,
        ];
    }
    private function getFeeder03RewardConstants(){
        return [
            'COB' => 2100,
            'SPONSOR_BONUS' => 0,
            'UPGRADE' => 2000,
            'GEN01' => 500,
            'GEN02' => 50,
            'LEV01' => 80,
            'LEV02' => 80,
            'LEV03' => 40,
        ];
    }
    private function getStaterRewardConstants(){
        return [
            'COB' => 5300,
            'SPONSOR_BONUS' => 0,
            'UPGRADE' => 5000,
            'GEN01' => 1500,
            'GEN02' => 150,
            'LEV01' => 150,
            'LEV02' => 150,
            'LEV03' => 200,
        ];
    }
    private function getDiscoveryRewardConstants(){
        return [
            'COB' => 1000,
            'SPONSOR_BONUS' => 0,
            'UPGRADE' => 0,
            'GEN01' => 5000,
            'GEN02' => 500,
            'LEV01' => 0,
            'LEV02' => 0,
            'LEV03' => 0,
        ];
    }
    public function getBoardID(){
        include "$this->dbLink";
        $result = mysqli_query($conn, "SELECT * FROM matrix_01_feeder_board WHERE completed='0' LIMIT 1");
        while ($row = mysqli_fetch_assoc($result)) {
            if ($this->countBoardID($row['eac_username']) < 31) {
                return $row['board_id'];
            }else{
                return $row['eac_username'];
            }
        }
    }
    public function getBoardWithID($eacUSER_ID){
        include "$this->dbLink";
        $result = mysqli_query($conn, "SELECT * FROM matrix_01_feeder_board WHERE completed='0' AND sponsor='$eacUSER_ID' LIMIT 1");
        while ($row = mysqli_fetch_assoc($result)) {
            if ($this->countBoardID($row['eac_username']) < 31) {
                return $row['board_id'];
            }
        }
    }

    public function setFeeder01Board($eacUSER_ID, $paymentTYP) {
        include "$this->dbLink";
        $board_id="";
        $board_id_nn="";
        if ($eacUSER_ID == "A083-010690"){
            $board_id = "A083-010690";
        }

        $sponsor = $this->get_data("members","username='$eacUSER_ID'","sponsor_username");
        $sponsorBoard_id = $this->get_data("matrix_01_feeder_board","eac_username='$sponsor'","board_id");

        if($sponsorBoard_id == $this->getBoardWithID($sponsorBoard_id)){
            $board_id = $this->getBoardWithID($sponsorBoard_id);
            $nextSponsor = $this->getNextSponsorInLine("matrix_01_feeder_board",$board_id);
        }else{
            $board_id = $this->getBoardID();
            $nextSponsor = $this->getNextSponsorInLine("matrix_01_feeder_board",$board_id);
        }

        $acc_typ = "PAY4SELF";
        if ($nextSponsor != null){
            $getFilled = ($this->get_data("matrix_01_feeder_board","eac_username='$nextSponsor'","filled")+1);
        }else{
            $nextSponsor = "A083-000000";
            $getFilled = 0;
        }

        $n = 0;
        try {
            $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $sql = "INSERT INTO matrix_01_feeder_board(eac_username, sponsor, board_id, pay_type, filled, completed) VALUES (:eacUSER_ID, :nextSponsor, :board_id, :paymentTYP, :filled, :completed)";
            $stmt = $conn->prepare($sql);

            $upDate = "UPDATE matrix_01_feeder_board SET filled = :filled WHERE eac_username = :nextSponsor";
            $stmtUpDate = $conn->prepare($upDate);

            $plm = "UPDATE members SET placement = :placement WHERE username = :nSponsor";
            $stmt_plm = $conn->prepare($plm);

            $stmt->bindParam(':eacUSER_ID', $eacUSER_ID);
            $stmt->bindParam(':nextSponsor', $nextSponsor);
            $stmt->bindParam(':board_id', $board_id);
            $stmt->bindParam(':paymentTYP', $paymentTYP);
            $stmt->bindParam(':filled', $n);
            $stmt->bindParam(':completed', $n);

            $stmtUpDate->bindParam(':filled', $getFilled);
            $stmtUpDate->bindParam(':nextSponsor', $nextSponsor);

            $stmt_plm->bindParam(':placement', $sponsor);
            $stmt_plm->bindParam(':nSponsor', $eacUSER_ID);

            if ($this->countDownline("$sponsor","matrix_01_feeder_board") >= 2){
                $stmt_plm->execute();
            }

            if ($stmt->execute()) {
                $stmtUpDate->execute();
                return true;
            }
        } catch (PDOException $e) {
            echo $e;
            return false;
        } finally {
            $conn = null;
        }
    }
    public function setFeeder01ToFeeder02($cycleOutUsername,$account_sub_type){
        include "$this->dbLink";
        $previuesTable = "matrix_01_feeder_board";
        $nextTable = "matrix_02_feeder_board";
        $this->reNumberBoard($cycleOutUsername);
        try {
            $db = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Fetch necessary member data
            $memberData = $this->getMemberData($db,$cycleOutUsername);
            $sponsorDataG1 = $this->getSponsorData($db,$memberData['sponsor_username'] ?? null);
            $sponsorDataG2 = $this->getSponsorData($db,$sponsorDataG1['sponsor_username'] ?? null);


            // Determine starter next in line
            $feeder02Next = $this->getNextInLine($nextTable);
            $feeder02Next = $feeder02Next ?: "A083-000000";
            $feeder02Filled = $this->getFilled($feeder02Next,$nextTable) + 1;

            // Calculate rewards and balances
            $constants = $this->getFeeder01RewardConstants();

            // Prepare database transactions
            $db->beginTransaction();

            // Log transactions
            $this->insertTransaction($db, $memberData['account_no'], 'INPUT', $constants['COB'], 'COB REWARD');
            $this->insertTransaction($db, $memberData['account_no'], 'OUTPUT', $constants['UPGRADE'], 'FEEDER 02 BOARD ENTRY FEE');

            if ($memberData['sponsor_username'] == "A083-000000"){
                $this->insertTransaction($db, "EAC83010690", 'INPUT', $constants['GEN01'], 'x5 1st GEN CASH MATCHING BONUS 10.00 USDT',$cycleOutUsername);
                if ($sponsorDataG2['account_no'] != ""){
                    $this->insertTransaction($db, $sponsorDataG2['account_no'], 'INPUT', $constants['GEN02'], 'x5 2nd GEN CASH MATCHING BONUS 5.00 USDT',$cycleOutUsername);
                }

//                if ($memberData['acc_typ'] == "CASHSPONSOR" || $memberData['acc_typ'] == "PAY4SELF"){
//                    $this->insertTransaction($db, "EAC83010690", 'INPUT', $constants['SPONSOR_BONUS'], 'SPONSOR REFERRAL BONUS');
//                }
            }else{
                $this->insertTransaction($db, $sponsorDataG1['account_no'], 'INPUT', $constants['GEN01'], 'x5 1st GEN CASH MATCHING BONUS 10.00 USDT',$cycleOutUsername);
                if (isset($sponsorDataG2['account_no'])){
                    if ($sponsorDataG2['account_no'] != "A083-000000"){
                        $this->insertTransaction($db, $sponsorDataG2['account_no'], 'INPUT', $constants['GEN02'], 'x5 2nd GEN CASH MATCHING BONUS 1.00 USDT',$cycleOutUsername);
                    }
                }

//                if ($memberData['acc_typ'] == "CASHSPONSOR" || $memberData['acc_typ'] == "PAY4SELF"){
//                    $this->insertTransaction($db, $sponsorDataG1['account_no'], 'INPUT', $constants['SPONSOR_BONUS'], 'SPONSOR REFERRAL BONUS');
//                }
            }

            // Log system transactions
            $this->insertSysTransaction($db, 'Z01-0001', 'INPUT', $constants['UPGRADE'], 'FEEDER 02 ENTRY FEE', $memberData['account_no']);

            // Update member details
            $this->updateMemberBoard($db, $cycleOutUsername, 'FEEDER_02', 0, 0);
            $this->completeUserBoard($db, $cycleOutUsername,$previuesTable);

            // Update starter board
            $this->addUserToNextBoard($db,$cycleOutUsername,$nextTable,$feeder02Next);
            $this->updateFilled($db, $feeder02Next,$nextTable, $feeder02Filled);

            //Reset Member Board

            $db->commit();

            // Level up payment
            $this->setLevelUp($cycleOutUsername,1,$constants['LEV01'],$constants['LEV02'],$constants['LEV03'],$previuesTable);

            // Handle post-completion actions
            $findCycleOut = $this->getFeeder_nCO($nextTable,14,3);
            if ($findCycleOut != null){
                $account_number = $this->get_data("members","username='$findCycleOut'","account_no");
                $account_sub_type = $this->get_data("activation_tb","userAccNo='$account_number'","subscriptionTYP");
                if ($this->countMembers($findCycleOut,$nextTable,3) >= 14) {
                    $this->setFeeder02ToFeeder03($findCycleOut,$account_sub_type);
                }
            }

//             Notify user
            $this->userMailAlert("{$memberData['first_name']} {$memberData['last_name']}", $memberData['email'], "Congratulations! You have successfully cycled out of EAC Feeder Board 1 to EAC Feeder Board 2.<br>Kindly login to view your reward.", "Welcome To EAC Feeder Board 2");

            return true;
        } catch (PDOException $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            error_log("Database error: " . $e->getMessage());
            echo $e;
            return false;
        }
    }
    public function setFeeder02ToFeeder03($cycleOutUsername,$account_sub_type){
        include "$this->dbLink";
        $previuesTable = "matrix_02_feeder_board";
        $nextTable = "matrix_03_feeder_board";
        try {
            $db = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Fetch necessary member data
            $memberData = $this->getMemberData($db,$cycleOutUsername);
            $sponsorDataG1 = $this->getSponsorData($db,$memberData['sponsor_username']);
            $sponsorDataG2 = $this->getSponsorData($db,$sponsorDataG1['sponsor_username'] ?? null);


            // Determine starter next in line
            $feeder02Next = $this->getNextInLine($nextTable);
            $feeder02Next = $feeder02Next ?: "A083-000000";
            $feeder02Filled = $this->getFilled($feeder02Next,$nextTable) + 1;

            // Calculate rewards and balances
            $constants = $this->getFeeder02RewardConstants();

            // Prepare database transactions
            $db->beginTransaction();

            // Log transactions
            $this->insertTransaction($db, $memberData['account_no'], 'INPUT', $constants['COB'], 'COB REWARD');
            $this->insertTransaction($db, $memberData['account_no'], 'OUTPUT', $constants['UPGRADE'], 'FEEDER 03 BOARD ENTRY FEE');

            if ($memberData['sponsor_username'] == "A083-000000"){
                $this->insertTransaction($db, "EAC83010690", 'INPUT', $constants['GEN01'], 'x5 1st GEN CASH MATCHING BONUS 50.00 USDT',$cycleOutUsername);
                if ($sponsorDataG2['account_no'] != ""){
                    $this->insertTransaction($db, $sponsorDataG2['account_no'], 'INPUT', $constants['GEN02'], 'x5 2nd GEN CASH MATCHING BONUS 5.00 USDT',$cycleOutUsername);
                }
            }else{
                $this->insertTransaction($db, $sponsorDataG1['account_no'], 'INPUT', $constants['GEN01'], 'x5 1st GEN CASH MATCHING BONUS 50.00 USDT',$cycleOutUsername);
                if (isset($sponsorDataG2['account_no'])){
                    if ($sponsorDataG2['account_no'] != "A083-000000"){
                        $this->insertTransaction($db, $sponsorDataG2['account_no'], 'INPUT', $constants['GEN02'], 'x5 2nd GEN CASH MATCHING BONUS 5.00 USDT',$cycleOutUsername);
                    }
                }

            }

            // Log MLM users
            $this->insertMLM_Program($db,$cycleOutUsername,"19",'100','FEEDER02_MLM_PROGRAM','0','UNPAID'); //Crypto Trust Pay
            $this->insertMLM_Program($db,$cycleOutUsername,"20",'100','FEEDER02_MLM_PROGRAM','0','UNPAID'); //Clean Shield


            // Log system transactions
            $this->insertSysTransaction($db, 'Z01-0001', 'INPUT', $constants['UPGRADE'], 'FEEDER 03 ENTRY FEE', $memberData['account_no']);

            // Update member details
            $this->updateMemberBoard($db, $cycleOutUsername, 'FEEDER_03', 0, 0);
            $this->completeUserBoard($db, $cycleOutUsername,$previuesTable);

            // Update starter board
            $this->addUserToNextBoard($db,$cycleOutUsername,$nextTable,$feeder02Next);
            $this->updateFilled($db, $feeder02Next,$nextTable, $feeder02Filled);

            $db->commit();

            // Level up payment
            $this->setLevelUp($cycleOutUsername,1,$constants['LEV01'],$constants['LEV02'],$constants['LEV03'],$previuesTable);

            // Handle post-completion actions
            $findCycleOut = $this->$this->getFeeder_nCO($nextTable,14,3);
            if ($findCycleOut != null){
                $account_number = $this->get_data("members","username='$findCycleOut'","account_no");
                $account_sub_type = $this->get_data("activation_tb","userAccNo='$account_number'","subscriptionTYP");
                if ($this->countMembers($findCycleOut,$nextTable,3) >= 14) {
                    $this->setFeeder03ToStater($findCycleOut,$account_sub_type);
                }
            }

//             Notify user
            $this->userMailAlert("{$memberData['first_name']} {$memberData['last_name']}", $memberData['email'], "Congratulations! You have successfully cycled out of EAC Feeder Board 2 to EAC Feeder Board 3.<br>Kindly login to view your reward.", "Welcome To EAC Feeder Board 3");

            return true;
        } catch (PDOException $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            error_log("Database error: " . $e->getMessage());
            echo $e;
            return false;
        }
    }
    public function setFeeder03ToStater($cycleOutUsername,$account_sub_type){
        include "$this->dbLink";
        $previuesTable = "matrix_03_feeder_board";
        $nextTable = "matrix_04_starter_board";
        try {
            $db = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Fetch necessary member data
            $memberData = $this->getMemberData($db,$cycleOutUsername);
            $sponsorDataG1 = $this->getSponsorData($db,$memberData['sponsor_username']);
            $sponsorDataG2 = $this->getSponsorData($db,$sponsorDataG1['sponsor_username'] ?? null);


            // Determine starter next in line
            $feeder02Next = $this->getNextInLine($nextTable);
            $feeder02Next = $feeder02Next ?: "A083-000000";
            $feeder02Filled = $this->getFilled($feeder02Next,$nextTable) + 1;

            // Calculate rewards and balances
            $constants = $this->getFeeder03RewardConstants();

            // Prepare database transactions
            $db->beginTransaction();

            // Log transactions
            $this->insertTransaction($db, $memberData['account_no'], 'INPUT', $constants['COB'], 'COB REWARD');
            $this->insertTransaction($db, $memberData['account_no'], 'OUTPUT', $constants['UPGRADE'], 'STATER BOARD ENTRY FEE');

            if ($memberData['sponsor_username'] == "A083-000000"){
                $this->insertTransaction($db, "EAC83010690", 'INPUT', $constants['GEN01'], 'x5 1st GEN CASH MATCHING BONUS 100.00 USDT',$cycleOutUsername);
                if ($sponsorDataG2['account_no'] != ""){
                    $this->insertTransaction($db, $sponsorDataG2['account_no'], 'INPUT', $constants['GEN02'], 'x5 2nd GEN CASH MATCHING BONUS 10.00 USDT',$cycleOutUsername);
                }
            }else{
                $this->insertTransaction($db, $sponsorDataG1['account_no'], 'INPUT', $constants['GEN01'], 'x5 1st GEN CASH MATCHING BONUS 100.00 USDT',$cycleOutUsername);
                if (isset($sponsorDataG2['account_no'])){
                    if ($sponsorDataG2['account_no'] != "A083-000000"){
                        $this->insertTransaction($db, $sponsorDataG2['account_no'], 'INPUT', $constants['GEN02'], 'x5 2nd GEN CASH MATCHING BONUS 10.00 USDT',$cycleOutUsername);
                    }
                }
            }

            // Log MLM users
            $this->insertMLM_Program($db,$cycleOutUsername,"21",'140','FEEDER03_MLM_PROGRAM','0','UNPAID'); //Live Good
            $this->insertMLM_Program($db,$cycleOutUsername,"22",'150','FEEDER03_MLM_PROGRAM','0','UNPAID'); //Life Wive
            $this->insertMLM_Program($db,$cycleOutUsername,"23",'100','FEEDER03_MLM_PROGRAM','0','UNPAID'); //Oriflame
            $this->insertMLM_Program($db,$cycleOutUsername,"24",'100','FEEDER03_MLM_PROGRAM','0','UNPAID'); //Long Rich
            $this->insertMLM_Program($db,$cycleOutUsername,"25",'100','FEEDER03_MLM_PROGRAM','0','UNPAID'); //Demavita
            $this->insertMLM_Program($db,$cycleOutUsername,"26",'100','FEEDER03_MLM_PROGRAM','0','UNPAID'); //Dynace
            $this->insertMLM_Program($db,$cycleOutUsername,"27",'200','FEEDER03_MLM_PROGRAM','0','UNPAID'); //Tasly
            $this->insertMLM_Program($db,$cycleOutUsername,"28",'70','FEEDER03_MLM_PROGRAM','0','UNPAID'); //Profitheque

            // Update member details
            $this->updateMemberBoard($db, $cycleOutUsername, 'STATER', 0, 0);
            $this->completeUserBoard($db, $cycleOutUsername,$previuesTable);

            // Update starter board
            $this->addUserToNextBoard($db,$cycleOutUsername,$nextTable,$feeder02Next);
            $this->updateFilled($db, $feeder02Next,$nextTable, $feeder02Filled);

            $db->commit();

            // Level up payment
            $this->setLevelUp($cycleOutUsername,1,$constants['LEV01'],$constants['LEV02'],$constants['LEV03'],$previuesTable);

            // Handle post-completion actions
            $findCycleOut = $this->getFeeder_nCO($nextTable,14,3);
            if ($findCycleOut != null){
                $account_number = $this->get_data("members","username='$findCycleOut'","account_no");
                $account_sub_type = $this->get_data("activation_tb","userAccNo='$account_number'","subscriptionTYP");
                if ($this->countMembers($findCycleOut,$nextTable,3) >= 14) {
                    $this->setStaterToDiscovery($findCycleOut,$account_sub_type);
                }
            }

//             Notify user
            $this->userMailAlert("{$memberData['first_name']} {$memberData['last_name']}", $memberData['email'], "Congratulations! You have successfully cycled out of EAC Feeder Board 3 to EAC Stater Board.<br>Kindly login to view your reward.", "Welcome To EAC Stater Board");

            return true;
        } catch (PDOException $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            error_log("Database error: " . $e->getMessage());
            echo $e;
            return false;
        }
    }
    public function setStaterToDiscovery($cycleOutUsername,$account_sub_type){
        include "$this->dbLink";
        $previuesTable = "matrix_04_feeder_board";
        $nextTable = "matrix_05_discovery_board";
        try {
            $db = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Fetch necessary member data
            $memberData = $this->getMemberData($db,$cycleOutUsername);
            $sponsorDataG1 = $this->getSponsorData($db,$memberData['sponsor_username']);
            $sponsorDataG2 = $this->getSponsorData($db,$sponsorDataG1['sponsor_username'] ?? null);


            // Determine starter next in line
            $feeder02Next = $this->getNextInLine($nextTable);
            $feeder02Next = $feeder02Next ?: "A083-000000";
            $feeder02Filled = $this->getFilled($feeder02Next,$nextTable) + 1;

            // Calculate rewards and balances
            $constants = $this->getStaterRewardConstants();

            // Prepare database transactions
            $db->beginTransaction();

            // Log transactions
            $this->insertTransaction($db, $memberData['account_no'], 'INPUT', $constants['COB'], 'COB REWARD');
            $this->insertTransaction($db, $memberData['account_no'], 'OUTPUT', $constants['UPGRADE'], 'DISCOVERY BOARD ENTRY FEE');

            if ($memberData['sponsor_username'] == "A083-000000"){
                $this->insertTransaction($db, "EAC83010690", 'INPUT', $constants['GEN01'], 'x5 1st GEN CASH MATCHING BONUS 300.00 USDT',$cycleOutUsername);
                if ($sponsorDataG2['account_no'] != ""){
                    $this->insertTransaction($db, $sponsorDataG2['account_no'], 'INPUT', $constants['GEN02'], 'x5 2nd GEN CASH MATCHING BONUS 30.00 USDT',$cycleOutUsername);
                }
            }else{
                $this->insertTransaction($db, $sponsorDataG1['account_no'], 'INPUT', $constants['GEN01'], 'x5 1st GEN CASH MATCHING BONUS 300.00 USDT',$cycleOutUsername);
                if (isset($sponsorDataG2['account_no'])){
                    if ($sponsorDataG2['account_no'] != "A083-000000"){
                        $this->insertTransaction($db, $sponsorDataG2['account_no'], 'INPUT', $constants['GEN02'], 'x5 2nd GEN CASH MATCHING BONUS 30.00 USDT',$cycleOutUsername);
                    }
                }
            }

            // Log MLM users
            $this->insertMLM_Program($db,$cycleOutUsername,"1",'300','STATER_MLM_PROGRAM','0','UNPAID'); //Phoenix Gratitude
            $this->insertMLM_Program($db,$cycleOutUsername,"2",'300','STATER_MLM_PROGRAM','0','UNPAID'); //HopeHorizon
            $this->insertMLM_Program($db,$cycleOutUsername,"3",'300','STATER_MLM_PROGRAM','0','UNPAID'); //Pay It Forward
            $this->insertMLM_Program($db,$cycleOutUsername,"4",'300','STATER_MLM_PROGRAM','0','UNPAID'); //Pragmatic
            $this->insertMLM_Program($db,$cycleOutUsername,"5",'1500','STATER_MLM_PROGRAM','0','UNPAID'); //BlueSky Fund
            $this->insertMLM_Program($db,$cycleOutUsername,"29",'200','STATER_MLM_PROGRAM','0','UNPAID'); //Empomate
            $this->insertMLM_Program($db,$cycleOutUsername,"30",'250','STATER_MLM_PROGRAM','0','UNPAID'); //Quiara
            $this->insertMLM_Program($db,$cycleOutUsername,"31",'250','STATER_MLM_PROGRAM','0','UNPAID'); //Block Ocea
            $this->insertMLM_Program($db,$cycleOutUsername,"32",'100','STATER_MLM_PROGRAM','0','UNPAID'); //Core Boat

            //Stakeholder fund
            $this->insertTransaction($db, "EAC83311140", 'INPUT', 100, 'STAKEHOLDER_FUND STATER COB',$cycleOutUsername);
            $this->insertTransaction($db, "EAC83051057", 'INPUT', 100, 'STAKEHOLDER_FUND STATER COB',$cycleOutUsername);
            $this->insertTransaction($db, "EAC83026632", 'INPUT', 100, 'STAKEHOLDER_FUND STATER COB',$cycleOutUsername);
            $this->insertTransaction($db, "EAC83769832", 'INPUT', 100, 'STAKEHOLDER_FUND STATER COB',$cycleOutUsername);
            $this->insertTransaction($db, "EAC83423397", 'INPUT', 100, 'STAKEHOLDER_FUND STATER COB',$cycleOutUsername);
            $this->insertTransaction($db, "EAC83548775", 'INPUT', 100, 'STAKEHOLDER_FUND STATER COB',$cycleOutUsername);

            // Log system transactions
            $this->insertSysTransaction($db, 'Z01-0001', 'INPUT', $constants['UPGRADE'], 'STATER ENTRY FEE', $memberData['account_no']);
            $this->insertSysTransaction($db, 'Z01-0031', 'INPUT', 50, 'FAST TRACK FUND', $memberData['account_no']);
            $this->insertSysTransaction($db, 'Z01-0032', 'INPUT', 500, 'PROJECT AMBASSADOR FUND', $memberData['account_no']);
            $this->insertSysTransaction($db, 'Z01-0033', 'OUTPUT', 600, 'STAKEHOLDER FUND', $memberData['account_no']);

            // Update member details
            $this->updateMemberBoard($db, $cycleOutUsername, 'DISCOVERY', 0, 0);
            $this->completeUserBoard($db, $cycleOutUsername,$previuesTable);

            // Update starter board
            $this->addUserToNextBoard($db,$cycleOutUsername,$nextTable,$feeder02Next);
            $this->updateFilled($db, $feeder02Next,$nextTable, $feeder02Filled);

            $db->commit();

            // Level up payment
            $this->setLevelUp($cycleOutUsername,1,$constants['LEV01'],$constants['LEV02'],$constants['LEV03'],$previuesTable);

            // Handle post-completion actions
            $findCycleOut = $this->getFeeder_nCO($nextTable,14,3);
            if ($findCycleOut != null){
                $account_number = $this->get_data("members","username='$findCycleOut'","account_no");
                $account_sub_type = $this->get_data("activation_tb","userAccNo='$account_number'","subscriptionTYP");
                if ($this->countMembers($findCycleOut,$nextTable,3) >= 14) {
                    $this->setDiscoveryToEnd($findCycleOut,$account_sub_type);
                }
            }

//             Notify user
            $this->userMailAlert("{$memberData['first_name']} {$memberData['last_name']}", $memberData['email'], "Congratulations! You have successfully cycled out of EAC Stater Board to EAC Discovery Board.<br>Kindly login to view your reward.", "Welcome To EAC Discovery Board");

            return true;
        } catch (PDOException $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            error_log("Database error: " . $e->getMessage());
            echo $e;
            return false;
        }
    }
    public function setDiscoveryToEnd($cycleOutUsername,$account_sub_type){
        include "$this->dbLink";
        $previuesTable = "matrix_05_feeder_board";
        $nextTable = "matrix_06_discovery_board";
        try {
            $db = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Fetch necessary member data
            $memberData = $this->getMemberData($db,$cycleOutUsername);
            $sponsorDataG1 = $this->getSponsorData($db,$memberData['sponsor_username']);
            $sponsorDataG2 = $this->getSponsorData($db,$sponsorDataG1['sponsor_username'] ?? null);


            // Determine starter next in line
//            $feeder02Next = $this->getNextSponsorInLine($nextTable,$memberData['sponsor_username']);
//            $feeder02Next = $feeder02Next ?: "A083-000000";
//            $feeder02Filled = $this->getFilled($feeder02Next,$nextTable) + 1;

            // Calculate rewards and balances
            $constants = $this->getDiscoveryRewardConstants();

            // Prepare database transactions
            $db->beginTransaction();

            // Log transactions
            $this->insertTransaction($db, $memberData['account_no'], 'INPUT', $constants['COB'], 'COB REWARD');


//            if ($memberData['sponsor_username'] == "A083-000000"){
//                $this->insertTransaction($db, "EAC83010690", 'INPUT', $constants['GEN01'], 'x5 1st GEN CASH MATCHING BONUS 1000.00 USDT',$cycleOutUsername);
//                if ($sponsorDataG2['account_no'] != ""){
//                    $this->insertTransaction($db, $sponsorDataG2['account_no'], 'INPUT', $constants['GEN02'], 'x5 2nd GEN CASH MATCHING BONUS 100.00 USDT',$cycleOutUsername);
//                }
//            }else{
//                $this->insertTransaction($db, $sponsorDataG1['account_no'], 'INPUT', $constants['GEN01'], 'x5 1st GEN CASH MATCHING BONUS 1000.00 USDT',$cycleOutUsername);
//                if ($sponsorDataG2['account_no'] != "A083-000000"){
//                    $this->insertTransaction($db, $sponsorDataG2['account_no'], 'INPUT', $constants['GEN02'], 'x5 2nd GEN CASH MATCHING BONUS 100.00 USDT',$cycleOutUsername);
//                }
//            }

            // Log MLM users
            $this->insertMLM_Program($db,$cycleOutUsername,"13",'500','DISCOVERY_MLM_PROGRAM','0','UNPAID'); //Phoenix Gratitude Elite
            $this->insertMLM_Program($db,$cycleOutUsername,"15",'500','DISCOVERY_MLM_PROGRAM','0','UNPAID'); //HopeHorizon Elite
            $this->insertMLM_Program($db,$cycleOutUsername,"17",'500','DISCOVERY_MLM_PROGRAM','0','UNPAID'); //Pay It Forward Elite
            $this->insertMLM_Program($db,$cycleOutUsername,"33",'500','DISCOVERY_MLM_PROGRAM','0','UNPAID'); //Pragmatic Elite
            $this->insertMLM_Program($db,$cycleOutUsername,"11",'10000','DISCOVERY_MLM_PROGRAM','0','UNPAID'); //BlueSky Fund Elite

            //Stakeholder fund
            $this->insertTransaction($db, "EAC83311140", 'INPUT', 500, 'STAKEHOLDER_FUND STATER COB',$cycleOutUsername);
            $this->insertTransaction($db, "EAC83051057", 'INPUT', 500, 'STAKEHOLDER_FUND STATER COB',$cycleOutUsername);
            $this->insertTransaction($db, "EAC83026632", 'INPUT', 500, 'STAKEHOLDER_FUND STATER COB',$cycleOutUsername);
            $this->insertTransaction($db, "EAC83769832", 'INPUT', 500, 'STAKEHOLDER_FUND STATER COB',$cycleOutUsername);
            $this->insertTransaction($db, "EAC83423397", 'INPUT', 500, 'STAKEHOLDER_FUND STATER COB',$cycleOutUsername);
            $this->insertTransaction($db, "EAC83548775", 'INPUT', 500, 'STAKEHOLDER_FUND STATER COB',$cycleOutUsername);

            // Log system transactions
            $this->insertSysTransaction($db, 'Z01-0032', 'INPUT', 2000, 'PROJECT AMBASSADOR', $memberData['account_no']);
            $this->insertSysTransaction($db, 'Z01-0035', 'INPUT', 2000, 'MEDIA MARKETERS', $memberData['account_no']);
            $this->insertSysTransaction($db, 'Z01-0032', 'INPUT', 10000, 'AUTO SHIP', $memberData['account_no']);
            $this->insertSysTransaction($db, 'Z01-0033', 'OUTPUT', 3000, 'STAKEHOLDER FUND', $memberData['account_no']);

            // Update member details
            $this->updateMemberBoard($db, $cycleOutUsername, 'COMPLETED', 0, 0);
            $this->completeUserBoard($db, $cycleOutUsername,$previuesTable);

            // Update starter board
//            $this->addUserToNextBoard($db,$cycleOutUsername,$nextTable,$feeder02Next);
//            $this->updateFilled($db, $feeder02Next,$nextTable, $feeder02Filled);

            $db->commit();

            // Level up payment
//            $this->setLevelUp($cycleOutUsername,1,$constants['LEV01'],$constants['LEV02'],$constants['LEV03'],$previuesTable);

            // Handle post-completion actions
//            $findCycleOut = $this->getFeeder_CO($nextTable);
//            if ($findCycleOut != null){
//                $account_number = $this->get_data("members","username='$findCycleOut'","account_no");
//                $account_sub_type = $this->get_data("activation_tb","userAccNo='$account_number'","subscriptionTYP");
//                if ($this->countMembers($findCycleOut,$nextTable) >= 14) {
//                    $this->setStartToDiscovery($findCycleOut,$account_sub_type);
//                }
//            }

//             Notify user
            $this->userMailAlert("{$memberData['first_name']} {$memberData['last_name']}", $memberData['email'], "Congratulations! You have successfully completed the final stage of the EAC Discovery Board, marking a significant milestone in your journey with Eagle Ace Club.<br><br>We sincerely appreciate your trust and involvement in the EAC community. Your journey doesn’t end here—this is just the beginning of even greater achievements! Stay engaged, share your experience, and continue to uplift others on their path to success.<br>Best regards<br>Eagle Ace Club Team.", "Congratulations on Completing Your EAC Discovery Journey");

            return true;
        } catch (PDOException $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            error_log("Database error: " . $e->getMessage());
            echo $e;
            return false;
        }
    }


    public function reNumberBoard($cycleOutUsername,$depth = 0, $maxDepth = 4) {
        include "$this->dbLink";

        if ($depth >= $maxDepth) {
            return;
        }
        $result = mysqli_query($conn, "SELECT * FROM matrix_01_feeder_board WHERE completed='0' AND sponsor='$cycleOutUsername'");
        while ($row = mysqli_fetch_assoc($result)) {
            $depth + 1;
            $eac_2user = $row['eac_username'];
            $this->setNewBoardName($eac_2user,$eac_2user);
            $result1 = mysqli_query($conn, "SELECT * FROM matrix_01_feeder_board WHERE completed='0' AND sponsor='$eac_2user'");
            while ($row1 = mysqli_fetch_assoc($result1)) {
                $depth + 1;
                $row1user = $row1['eac_username'];
                $this->setNewBoardName($eac_2user,$row1user);
                $result2 = mysqli_query($conn, "SELECT * FROM matrix_01_feeder_board WHERE completed='0' AND sponsor='$row1user'");
                while ($row2 = mysqli_fetch_assoc($result2)) {
                    $depth + 1;
                    $row2user = $row2['eac_username'];
                    $this->setNewBoardName($eac_2user,$row2user);
                    $result3 = mysqli_query($conn, "SELECT * FROM matrix_01_feeder_board WHERE completed='0' AND sponsor='$row2user'");
                    while ($row3 = mysqli_fetch_assoc($result3)) {
                        $depth + 1;
                        $row3user = $row3['eac_username'];
                        $this->setNewBoardName($eac_2user,$row3user);
                    }
                }
            }
        }
    }
    public function setDebitOnSponsor($eacUSER_ID, $pay4me_id) {
        include "$this->dbLink";

        try {
            $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $sql = "INSERT INTO transactions(eac_account_no, trans_type, amount, trans_label, trans_from,trans_to) 
                VALUES ('$eacUSER_ID', 'OUTPUT', '50', 'PAY4ME SIGNUP DEBIT', 'SIGNUP SYSTEM', '-')";

            $stmt = $conn->prepare($sql);

            if ($stmt->execute()) {
                $passV = $this->get_data("pay4me_pool","id='$pay4me_id'","eac_passb");
                $eac_country = $this->get_data("pay4me_pool","id='$pay4me_id'","country");
                $eac_fName = $this->get_data("pay4me_pool","id='$pay4me_id'","fName");
                $eac_lName = $this->get_data("pay4me_pool","id='$pay4me_id'","lName");
                $eac_email = $this->get_data("pay4me_pool","id='$pay4me_id'","eac_email");
                $eac_phoneNo = $this->get_data("pay4me_pool","id='$pay4me_id'","phone");

                $countryPrefix = $this->get_data("countries","id='$eac_country'","prefix");
                $accNo = $this->generateRandomNumeric(6);
                $countryName = $this->get_data("countries","id='$eac_country'","name");
                $eacUserID = $this->getPrefix().$countryPrefix.'-'.$accNo;
                $ecaAccNo = 'EAC'.$countryPrefix.$accNo;
                $defaultIMG = "assets/media/avatars/istockphoto-1337144146-612x612.jpg";
                $fullName = $eac_fName.' '.$eac_lName;

                try {
                    $conn = new PDO ("mysql:host=$servername;dbname=$dbname", $username, $password);
                    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                    $sql = "INSERT INTO members(activation,verified,pass_b,firstName,lastName,email,phone,blocked,log_count,gender,board,country,address,dob,username,sponsor_username,id_typ,id_no,account_no,t_pin,img_url,trans_recovery_code,trans_pin,acc_typ)
                          VALUES ('0','0','$passV','$eac_fName','$eac_lName','$eac_email','$eac_phoneNo','0','0','0','0','$countryName','0','01.01.1990','$eacUserID','$this->eac_email','0','0','$ecaAccNo','0','$defaultIMG','0','0','CASHSPONSOR')";
                    $stmt = $conn->prepare($sql);

                    if ($stmt->execute()) {

                        $accInfo = "Username: $eacUserID<br>EAC Account Number: $ecaAccNo<br>";
                        $alert01 = $this->welcomeNote($fullName,$accInfo);
                        $this->welcomeMember("$fullName","$eac_email",$alert01,"Welcome to Eagle Ace Club (EAC)");

                        $transactionID = $this->generateRandomNumeric();
                        $handlingFee = 0;
                        $payingAmount = 50;
                        $subscription = "PAY4ME";
                        $token_typ = "CASH_SPONSOR";

                        if ($this->p4mTokenActivation($transactionID,$handlingFee,$payingAmount,$subscription,$eacUserID)) {
                            return true;
                        }else{
                            return false;
                        }

                    }
                } catch (PDOException $e) {
                    error_log("Database error: " . $e->getMessage());
                    return false;
                }
            }
        } catch (PDOException $e) {
            echo $e;
            return false;
        } finally {
            $conn = null;
        }
    }
    public function setDebitBalance($account_no) {
        include "$this->dbLink";

        $fullName = $this->get_data("members","username='$this->eac_email'","firstName")." ".$this->get_data("members","username='$this->eac_email'","lastName");
        $eac_email = $this->get_data("members","username='$this->eac_email'","email");

        try {
            $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $sql = "INSERT INTO transactions(eac_account_no, trans_type, amount, trans_label, trans_from,trans_to) 
                VALUES ('$account_no', 'OUTPUT', '50', 'PAY4SELF SIGNUP DEBIT', 'SIGNUP SYSTEM', '-')";

            $stmt = $conn->prepare($sql);

            if ($stmt->execute()) {

                $transactionID = $this->generateRandomNumeric();
                $handlingFee = 0;
                $payingAmount = 50;
                $subscription = "PAY4SELF";

                if ($this->balanceActivation($transactionID,$handlingFee,$payingAmount,$subscription,$this->eac_email)) {
                    $alert02 = "Hi $fullName,<br>Congratulations! You've taken a great step forward! Your EAC account has been successfully activated, and we're excited to re-fund your 1st 50.00USD TOKEN on this journey.<br><br>Remember, every achievement starts with the decision to try, and you're already on the path to success. Keep moving forward!<br><br>Thank you for choosing to grow with us!<br><br>Best regards,<br>Eagle Ace Club";
                    $this->userMailAlert("$fullName","$eac_email",$alert02,"Eagle Ace Club Activation Successfully");
                    return true;
                }else{
                    return false;
                }
            }
        } catch (PDOException $e) {
            echo $e;
            return false;
        } finally {
            $conn = null;
        }
    }
    public function updateUserPassword($newPass)
    {
        include "$this->dbLink";
        $vPass = password_hash($newPass, PASSWORD_DEFAULT);
        try {

            $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $sql = "UPDATE members SET pass_b = :pass_b WHERE username = :eac_email";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':pass_b', $vPass);
            $stmt->bindParam(':eac_email', $this->eac_email);
            if ($stmt->execute()) {
                return true;
            }
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return false;
        } finally {
            $conn = null;
        }
    }
    public function setFirstReFund($eacUSER_ID) {
        include "$this->dbLink";
        $mUsername = $this->get_data("members","account_no='$eacUSER_ID'","username");
        $getSponsorUsername = $this->get_data("members","account_no='$eacUSER_ID'","sponsor_username");
        $getSponsorAccNo = $this->get_data("members","username='$getSponsorUsername'","account_no");
        $refBouns = 20;
        try {
            $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $sql = "INSERT INTO member_token_wallet(eac_account_no, amount, tansTYP, narration, transFrom) 
                    VALUES ('$eacUSER_ID', '50', 'INPUT', 'EAC-ASSITS TOKEN PAYMENT', 'TOKEN SYSTEM')";
            $sql02 = "INSERT INTO transactions(eac_account_no, trans_type, amount, trans_label, trans_from, trans_to) 
                    VALUES ('$getSponsorAccNo','INPUT','$refBouns','SPONSOR REFERRAL BONUS','$mUsername','$getSponsorUsername')";
            $stmt = $conn->prepare($sql);
            $stmt2 = $conn->prepare($sql02);
            if ($stmt->execute()) {
                $stmt2->execute();
                return true;
            }
        } catch (PDOException $e) {
            echo $e;
            return false;
        } finally {
            $conn = null;
        }
    }
    public function setLevelUpPayment($accNo,$amount) {
        include "$this->dbLink";
        try {
            $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $sql = "INSERT INTO transactions(eac_account_no, trans_type, amount, trans_label, trans_from, trans_to) 
                    VALUES ('$accNo','INPUT','$amount','LEVEL UP BONUS','BOARD SYSTEM','-')";
            $stmt = $conn->prepare($sql);
            if ($stmt->execute()) {
                return true;
            }
        } catch (PDOException $e) {
            echo $e;
            return false;
        } finally {
            $conn = null;
        }
    }
    function setLevelUp($userID, $level, $lev1Amount, $lev2Amount, $lev3Amount, $table) {
        include "$this->dbLink";
        $lev1 = mysqli_query($conn, "SELECT * FROM $table WHERE sponsor='$userID'");
        while ($w1 = mysqli_fetch_assoc($lev1)) {
            $L1_userID = $w1['eac_username'];
            $L1_accNo = $this->get_data("members","username='$L1_userID'","account_no");
            $this->setLevelUpPayment($L1_accNo,$lev1Amount);

            $lev2 = mysqli_query($conn, "SELECT * FROM $table WHERE sponsor='$L1_userID'");
            while ($w2 = mysqli_fetch_assoc($lev2)) {
                $L2_userID = $w2['eac_username'];
                $L2_accNo = $this->get_data("members","username='$L2_userID'","account_no");
                $this->setLevelUpPayment($L2_accNo,$lev2Amount);

                $lev3 = mysqli_query($conn, "SELECT * FROM $table WHERE sponsor='$L2_userID'");
                while ($w3 = mysqli_fetch_assoc($lev3)) {
                    $L3_userID = $w3['eac_username'];
                    $L3_accNo = $this->get_data("members","username='$L3_userID'","account_no");
                    $this->setLevelUpPayment($L3_accNo,$lev3Amount);
                }
            }
        }
    }
    public function setFirstReFundPROMO($eacUSER_ID) {
        include "$this->dbLink";
        try {
            $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $sql = "INSERT INTO member_token_wallet(eac_account_no, amount, tansTYP, narration, transFrom) 
                    VALUES ('$eacUSER_ID', '750', 'INPUT', '1ST RE-FUND EAC-TOKEN', 'TOKEN SYSTEM')";
            $stmt = $conn->prepare($sql);
            if ($stmt->execute()) {
                return true;
            }
        } catch (PDOException $e) {
            echo $e;
            return false;
        } finally {
            $conn = null;
        }
    }
    public function updateP4Me($pay4Me_id)
    {
        include "$this->dbLink";
        try {
            $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $sql = "UPDATE pay4me_pool SET activation_state = '1' WHERE id = :id";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':id', $pay4Me_id);
            if ($stmt->execute()) {
                return true;
            }
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return false;
        } finally {
            $conn = null;
        }
    }
    public function updatePayByUSDT($user_id)
    {
        include "$this->dbLink";
        $fullName = $this->get_data("members","username='$user_id'","firstName")." ".$this->get_data("members","username='$user_id'","lastName");
        $eac_email = $this->get_data("members","username='$user_id'","email");

        try {
            $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $sql = "UPDATE members SET activation='1',board='FEEDER_01',promo_bonus='1',paidFor='PAY4SELF', dob='01.01.1990', payment_state='PAID', acc_typ='USDT-PAYMENT' WHERE username = :user_name";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':user_name', $user_id);


            if ($stmt->execute()) {
                $alert0 = "Hello $fullName,<br>Congratulations! You've taken a great step forward! Your EAC account has been successfully activated, and we're excited to support you on this journey.<br><br>Remember, every achievement starts with the decision to try, and you're already on the path to success. Keep moving forward!<br><br>To view your invoice, click the link below: <br><a href='https://eagleaceclub.com/member_app?eac_invoice='>View Invoice</a><br><br><br>Thank you for choosing to grow with us!<br><br>Best regards,<br>Eagle Ace Club<br>";
                $this->userMailAlert("$fullName","$eac_email",$alert0,"Eagle Ace Club Activation Successfully");
                return true;
            }
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return false;
        } finally {
            $conn = null;
        }
    }
    public function updateTransPin($select_ques,$edt_answer,$edt_pin)
    {
        include "$this->dbLink";
        $local = $this->localDate(0);

        try {
            $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $sql = "UPDATE members SET trans_pin='1',trans_recovery_code='$edt_answer',t_pin='$edt_pin',last_update='$local' WHERE username = :user_name";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':user_name', $this->eac_email);


            if ($stmt->execute()) {
                return true;
            }
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return false;
        } finally {
            $conn = null;
        }
    }
    public function setP2Ptransaction($acc_num,$edt_amount,$accNumber) {
        include "$this->dbLink";
        $userName = $this->get_data("members","account_no='$acc_num'","username");
        $fullName = $this->get_data("members","account_no='$acc_num'","firstName")." ".$this->get_data("members","account_no='$acc_num'","lastName");
        $eac_email = $this->get_data("members","account_no='$acc_num'","email");
        try {
            $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $sql01 = "INSERT INTO transactions(eac_account_no, trans_type, amount, trans_label, trans_from,trans_to) 
                    VALUES ('$accNumber', 'OUTPUT', '$edt_amount', 'P2P FUND TRANSFER','P2P_MANAGER','$userName')";
            $sql02 = "INSERT INTO transactions(eac_account_no, trans_type, amount, trans_label, trans_from,trans_to) 
                    VALUES ('$acc_num', 'INPUT', '$edt_amount', 'P2P FUND TRANSFER','$this->eac_email','--')";

            $stmt = $conn->prepare($sql01);
            $stmt2 = $conn->prepare($sql02);
            if ($stmt->execute()) {
                $stmt2->execute();
                $amm = number_format($edt_amount,2);

                $alert0 = "Hello $fullName,<br>Congratulations! You've successfully send $amm USDT to $userName.<br><br><br>Thank you for choosing to grow with us!<br><br>Best regards,<br>Eagle Ace Club<br>";
                $this->userMailAlert("$fullName","$eac_email",$alert0,"EAC P2P Transfer Successfully");

                return true;
            }
        } catch (PDOException $e) {
            echo $e;
            return false;
        } finally {
            $conn = null;
        }
    }
    public function checkAccountNo($account_name){
        include "$this->dbLink";
        $x = mysqli_query($conn, "SELECT COUNT(id) AS mem_count FROM members WHERE account_no='$account_name'");
        $y = mysqli_fetch_assoc($x);
        if ($y['mem_count']){
            return true;
        }else{
            return false;
        }
    }
    public function setP4MeTimer() {
        include "$this->dbLink";

        $fullName = $this->get_data("members","username='$this->eac_email'","firstName")." ".$this->get_data("members","username='$this->eac_email'","lastName");
        $eac_email = $this->get_data("members","username='$this->eac_email'","email");

        $start_date = $this->localDate(0);
        $currentDate = new DateTime();
        $currentDate->modify('+31 days');
        $dateEnd = $currentDate->format('Y-m-d H:i:s');

        try {
            $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $sql = "UPDATE members SET eac_pool='1', start_date='$start_date', end_date='$dateEnd' WHERE username='$this->eac_email'";

            $stmt = $conn->prepare($sql);

            if ($stmt->execute()) {
                $alert02 = "Hi $fullName,<br>Congratulations!, You have successffuly join the EAC Pay4Me Pool, your account will be activated on $dateEnd.<br><br>Thank you for choosing to grow with us!<br><br>Best regards,<br>Eagle Ace Club";
                $this->userMailAlert("$fullName","$eac_email",$alert02,"Eagle Ace Club Pool Activation Successfully");
                return true;
            }
        } catch (PDOException $e) {
            echo $e;
            return false;
        } finally {
            $conn = null;
        }
    }
    public function setP4MeExit() {
        include "$this->dbLink";

        $fullName = $this->get_data("members","username='$this->eac_email'","firstName")." ".$this->get_data("members","username='$this->eac_email'","lastName");
        $eac_email = $this->get_data("members","username='$this->eac_email'","email");

        $start_date = $this->localDate(0);
        $currentDate = new DateTime();
        $currentDate->modify('+31 days');
        $dateEnd = $currentDate->format('Y-m-d H:i:s');

        try {
            $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $sql = "UPDATE members SET eac_pool='0', start_date=null, end_date=null WHERE username='$this->eac_email'";

            $stmt = $conn->prepare($sql);

            if ($stmt->execute()) {
                $alert02 = "Hi $fullName,<br>You have successffuly exit the EAC Pay4Me Pool, you can rejoy at any time to get regested for by EAC.<br><br>Best regards,<br>Eagle Ace Club";
                $this->userMailAlert("$fullName","$eac_email",$alert02,"Eagle Ace Club Pool Activation Canceled");
                return true;
            }
        } catch (PDOException $e) {
            echo $e;
            return false;
        } finally {
            $conn = null;
        }
    }
    public function setP4Me2EAC($arrayData) {
        include "$this->dbLink";

        // Fetch full name and email
        $fullName = $this->get_data("members", "username='$this->eac_email'", "firstName") . " " .
            $this->get_data("members", "username='$this->eac_email'", "lastName");
        $eac_email = $this->get_data("members", "username='$this->eac_email'", "email");

        // Calculate dates
        $start_date = $this->localDate(0);
        $currentDate = new DateTime();
        $currentDate->modify('+31 days');
        $dateEnd = $currentDate->format('Y-m-d H:i:s');

        try {
            // Connect to the database
            $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Build the SQL query with placeholders
            $placeholders = rtrim(str_repeat('?,', count($arrayData)), ',');
            $sql = "UPDATE pay4me_pool SET eac_sponsor_id = 'A083-010690' WHERE id IN ($placeholders)";
            $stmt = $conn->prepare($sql);

            // Execute the query with the provided data
            if ($stmt->execute($arrayData)) {
                return true;
            } else {
                return false;
            }
        } catch (PDOException $e) {
            // Log the error and return false
            error_log("Database Error: " . $e->getMessage());
            return false;
        } finally {
            // Close the connection
            $conn = null;
        }
    }
    public function setNewBoardName($newBoardNumber, $mem_id) {
        include "$this->dbLink";
        try {
            // Use existing PDO connection from dbLink
            $sql = "UPDATE matrix_01_feeder_board SET board_id = '$newBoardNumber',last_update=CURRENT_TIMESTAMP WHERE eac_username = '$mem_id'";
            $stmt = $conn->prepare($sql);

            $stmt->execute();
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return false;
        }
    }

}