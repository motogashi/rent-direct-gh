<?php
class UserSignupModel{

    var $user_email, $user_name, $user_key, $user_phone, $user_pass, $user_fName, $user_lName;
    var $fName, $lName, $otp;
    var $userSession, $profileIMG, $idCardNo, $user_id_typ;
    var $dbLink = '../../config/dbconnect.php';
    const RANDOM_CHARACTERS = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    const RANDOM_NUMBERS = '23456789';

    /**
     * Checks if a login token exists and retrieves it.
     *
     * @return mixed
     */
    public function get_login_token_key(): mixed
    {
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
     * Deletes the used token to ensure security.
     *
     * @return bool
     */
    public function undo_user_security(): bool
    {
        include "$this->dbLink";

        $query = "DELETE FROM form_security WHERE token_id=?";
        $stmt = $conn->prepare($query);

        if (!$stmt) {
            error_log("Prepared statement error: " . $conn->error);
            return false;  // Optionally return false or throw an exception
        }

        $stmt->bind_param("s", $this->user_key);
        $stmt->execute();

        if ($stmt->affected_rows === 0) {
            error_log("No record found with token_id: " . $this->user_key);
            return false;  // Optionally return false or handle this case differently
        }

        if ($stmt->errno) {
            error_log("SQL error: " . $stmt->error);
            return false;  // Optionally return false or throw an exception
        }
        $stmt->close();
        $conn->close();

        return true;
    }
    /**
     * Checks if the provided email exists in the users table.
     *
     * @return bool
     */
    public function isUserEmailExist(): bool
    {
        include "$this->dbLink";
        $query = "SELECT COUNT(id) as inData FROM client WHERE emailAddress = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $this->user_email);
        $stmt->execute();

        if ($stmt->errno) {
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
    /**
     * Checks if the user is blocked.
     *
     * @return bool
     */
    public function checkUserBlock(): bool
    {
        include "$this->dbLink";

        $query = "SELECT COUNT(id) AS inDATA FROM client WHERE blocked = 1 AND emailAddress = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $this->user_email);
        $stmt->execute();

        if ($stmt->errno) {
            $stmt->close();
            $conn->close();
            return false;
        }

        // Get the result
        $result = $stmt->get_result();
        $userData = mysqli_fetch_assoc($result);

        $stmt->close();
        $conn->close();

        // Check if a record was found
        return ($userData['inDATA'] > 0);
    }
    /**
     * Checks if the user is existing.
     *
     * @return bool
     */
    public function checkUsername(): bool
    {
        include "$this->dbLink";

        $query = "SELECT COUNT(id) AS inDATA FROM client WHERE user_name = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $this->user_name);
        $stmt->execute();

        if ($stmt->errno) {
            $stmt->close();
            $conn->close();
            return false;
        }

        // Get the result
        $result = $stmt->get_result();
        $userData = mysqli_fetch_assoc($result);

        $stmt->close();
        $conn->close();

        // Check if a record was found
        return ($userData['inDATA'] > 0);
    }
    /**
     * Checks if the user is existing.
     *
     * @return bool
     */
    public function checkOnSession(): bool
    {
        include "$this->dbLink";

        $query = "SELECT COUNT(id) AS inDATA FROM client WHERE user_name = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $this->userSession);
        $stmt->execute();

        if ($stmt->errno) {
            $stmt->close();
            $conn->close();
            return false;
        }

        // Get the result
        $result = $stmt->get_result();
        $userData = mysqli_fetch_assoc($result);

        $stmt->close();
        $conn->close();

        // Check if a record was found
        return ($userData['inDATA'] > 0);
    }
    /**
     * Generic data retrieval method.
     *
     * @param $table
     * @param $where
     * @param $return_value
     * @param bool $order
     * @return mixed
     */
    public function get_data($table, $where, $return_value, $order = false): mixed
    {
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
    /**
     * Logs the user in by starting a session and cleaning up token usage.
     *
     * @return string
     */
    public function logIn(): string
    {
        $_SESSION['active_user'] = $this->user_name;
        $_SESSION['LAST_ACTIVITY'] = time();
        $this->undo_user_security();
        return "-1";
    }
    /**
     * @param int $length
     * @return string
     */
    public function generateRandomString($length = 10) {
        $characters = self::RANDOM_CHARACTERS;
        $charactersLength = strlen($characters);
        $randomString = '';

        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[random_int(0, $charactersLength - 1)];
        }

        return $randomString;
    }
    public function generateRandomNumbers($length = 10) {
        $numbering = self::RANDOM_NUMBERS;
        $charactersLength = strlen($numbering);
        $randomNumbers = '';

        for ($i = 0; $i < $length; $i++) {
            $randomNumbers .= $numbering[random_int(0, $charactersLength - 1)];
        }

        return $randomNumbers;
    }
    public function add_new_member(){
        include "$this->dbLink";

        $genOTP = $this->generateRandomNumbers(6);
        $defaultIMG = "default_user.png";
        $fName = $this->user_fName;
        $lName = $this->user_lName;
        $passV = $this->user_pass;
        $username = $this->user_name;
        $email = $this->user_email;
        $phone = $this->user_phone;
        $fullName = $fName . " " . $lName;

        try {
            $conn = new PDO ("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $sql = "INSERT INTO client(user_name,fName,lName,phoneNo,emailAddress,ghanaCardNo,pass_word,profileIMG,idFrontIMG,idBackIMG,otp,activation,blocked)
                          VALUES ('$username','$fName','$lName','$phone','$email','0','$passV','$defaultIMG','$defaultIMG','$defaultIMG','$genOTP','0','0')";
            $stmt = $conn->prepare($sql);

            if ($stmt->execute()) {
                $accInfo = "Username: $username<br>Your Activation OTP: RDG-$genOTP<br>";
                $alert01 = $this->welcomeNote($fullName,$accInfo);
                $this->welcomeMember("$fullName","$email","$alert01","Welcome To Rent Direct GH");

                $api_key = "54d93ni!f5uqmrmlcsks_@xgv9w(5ve9rfqsaq!k2900tkb)aujl__3(a5!#2to#";
                $sender_id = "RENTDIRECT";
                $api_url = "https://sms.nalosolutions.com/smsbackend/Resl_Nalo/send-message/";

                $otpMSG = "Welcome To Rent Direct GH. Activate your account with your OTP RDG-$genOTP";
                $postData = [
                    "key" => $api_key,
                    "sender_id" => $sender_id,
                    "message" => $otpMSG,
                    "msisdn" => $phone
                ];

                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $api_url);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

                $response = curl_exec($ch);
                curl_close($ch);
                echo "-1";
            }
        } catch (PDOException $e) {
           echo $e;
        }
        $conn = null;
    }
    public function update_data_member(){
        include "$this->dbLink";

        $fullName = $this->fName." ".$this->lName;
        $email = $this->get_data("client","user_name='$this->userSession'","emailAddress");


        try {
            $conn = new PDO ("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $sql = "UPDATE client SET fName='$this->fName',lName='$this->lName',id_type='$this->user_id_typ',ghanaCardNo='$this->idCardNo', updated_at=CURRENT_TIMESTAMP WHERE user_name = '$this->userSession' ";

            $stmt = $conn->prepare($sql);
            if ($stmt->execute()) {
                $htmData = "Hi $fullName.<br>Please note that your profile information has been successfully updated. If you made this change, no further action is required. If not, please contact support immediately.<br>";
                $alert01 = $this->mail_box($htmData);
                $this->welcomeMember("$fullName","$email","$alert01","Rent Direct GH - Account Update");
                echo "-1";
            }

        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            echo $e;
        }
        $conn = null;
    }
    public function verify_otp(){
        include "$this->dbLink";
        $email = $this->get_data("client","user_name='$this->userSession'","emailAddress");
        $fullName = $this->get_data("client","user_name='$this->userSession'","fName")." ".$this->get_data("client","user_name='$this->userSession'","lName");
        try {
            $conn = new PDO ("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $sql = "UPDATE client SET otp='Active', updated_at=CURRENT_TIMESTAMP WHERE user_name = '$this->userSession' ";
            $stmt = $conn->prepare($sql);

            if ($stmt->execute()) {
                $htmData = "Hi $fullName.<br>Your Rent Direct Ghana account has been successfully verified. Please upload a government-issued ID and a recent passport-style photo to complete your account activation.<br>";
                $alert01 = $this->mail_box($htmData);
                $this->welcomeMember("$fullName","$email","$alert01","Rent Direct GH - Account Verified");
                echo "-1";
            }
        } catch (PDOException $e) {
            echo $e;
            error_log("Database error: " . $e->getMessage());
        }
        $conn = null;
    }
    function welcomeMember($fullName, $email, $msg, $subject){
        require '../../vendor/autoload.php';

        $mail = new PHPMailer\PHPMailer\PHPMailer(true);

        $mail->isSMTP();
        $mail->Host = 'rentdirectgh.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'notifications@rentdirectgh.com';
        $mail->Password = 'iLight123!@#Light123!@#';
        $mail->SMTPSecure = 'tls';
        $mail->Port = '587';
        $mail->setFrom('notifications@rentdirectgh.com', 'RentDirect GH');
        $mail->addAddress($email, $fullName);
        $mail->isHTML(true);
        $mail->Subject = "$subject";
        $mail->Body = "$msg";
        $mail->send();
    }
    private function welcomeNote($fullName,$accInfo): string{
        return '<div class=""><div id=":p5" tabindex="-1"></div><div id=":ov" class="ii gt" jslog="20277; u014N:xr6bB; 1:WyIjdGhyZWFkLWY6MTgxMDIxMDY0NDIxODMyNjI1NiJd; 4:WyIjbXNnLWY6MTgxMDIxMDY0NDIxODMyNjI1NiIsbnVsbCxudWxsLG51bGwsbnVsbCxudWxsLG51bGwsbnVsbCxudWxsLG51bGwsbnVsbCxudWxsLG51bGwsbnVsbCxudWxsLG51bGwsbnVsbCxudWxsLG51bGwsbnVsbCxudWxsLG51bGwsbnVsbCxudWxsLDBd"><div id=":ou" class="a3s aiL msg6127297298360850946"><u></u><div style="margin:0;padding:0" bgcolor="#FFFFFF"><table width="100%" height="100%" style="min-width:348px" border="0" cellspacing="0" cellpadding="0" lang="en"><tbody><tr height="32" style="height:32px"><td></td></tr><tr align="center"><td><div><div></div></div><table border="0" cellspacing="0" cellpadding="0" style="padding-bottom:20px;max-width:516px;min-width:220px"><tbody><tr><td width="8" style="width:8px"></td><td><div style="border-style:solid;border-width:thin;border-color:#dadce0;border-radius:8px;padding:40px 20px" align="center" class="m_6127297298360850946mdv2rw"><img src="https://rentdirectgh.com/public/logo/rd_logo.png" width="130" height="44" aria-hidden="true" style="margin-bottom:16px" alt="RDGH_logo" class="CToWUd" data-bit="iit"><div style="font-family:Google Sans,Roboto,RobotoDraft,Helvetica,Arial,sans-serif;border-bottom:thin solid #dadce0;color:rgba(0,0,0,0.87);line-height:32px;padding-bottom:24px;text-align:center;word-break:break-word"><div style="font-size:24px">Say Goodbye to Fake Agents!</div> </div><div style="font-family:Roboto-Regular,Helvetica,Arial,sans-serif;font-size:14px;color:rgba(0,0,0,0.87);line-height:20px;padding-top:20px;text-align: left;">Hi '.$fullName.',<br> Welcome to RentDirectGH - we\'re excited to have you join our community!<p><br>At RentDirectGH, we believe renting a home in Ghana should be simple, safe, and honest. That\'s why we created this platform - to connect you directly with verified property owners, cutting out fake agents and unnecessary stress.</p><p>Whether you\'re looking for a new apartment or listing one, you\'re in the right place.</p><p>&#x1F511; Complete your profile data to activite your account<br>&#127968; Start browsing verified listings<br>&#x1F4AC; Connect directly with landlords<br>&#9989; Enjoy a safe and agent-free experience</p><p>This journey started with Prophet Michael Wilson\'s personal struggles finding a rental - and it led to a powerful mission to protect and serve renters across Ghana.</p><h3>Your Next Steps:</h3><ol><li><strong>Login Details:</strong><br>'.$accInfo.'</li></ol><p>Let\'s change the way Ghana rents - for good.<br>If you have any questions, feel free to reach out:<br>&#128231; support@rentdirectgh.com</p><p>Best regards,<br>The Rent Direct Ghana Team<br></p><div style="padding-top:32px;text-align:center"></div></div></div><div style="text-align:left"><div style="font-family:Roboto-Regular,Helvetica,Arial,sans-serif;color:rgba(0,0,0,0.54);font-size:11px;line-height:18px;padding-top:12px;text-align:center"><div>You are receiving this email because you are a valued member of Rent Direct Ghana.</div><div style="direction:ltr">&#169; 2025 RentDirectGH, <a class="m_6127297298360850946afal" style="font-family:Roboto-Regular,Helvetica,Arial,sans-serif;color:rgba(0,0,0,0.54);font-size:11px;line-height:18px;padding-top:12px;text-align:center">Ghana</a></div></div></div></td><td width="8" style="width:8px"></td></tr></tbody></table></td></tr><tr height="32" style="height:32px"><td></td></tr></tbody></table></div></div><div class="yj6qo"></div><div class="yj6qo"></div><div class="yj6qo"></div></div><div class="WhmR8e" data-hash="0"></div></div>';
    }
    private function mail_box($html_data): string{
        return '<div class=""><div id=":p5" tabindex="-1"></div><div id=":ov" class="ii gt" jslog="20277; u014N:xr6bB; 1:WyIjdGhyZWFkLWY6MTgxMDIxMDY0NDIxODMyNjI1NiJd; 4:WyIjbXNnLWY6MTgxMDIxMDY0NDIxODMyNjI1NiIsbnVsbCxudWxsLG51bGwsbnVsbCxudWxsLG51bGwsbnVsbCxudWxsLG51bGwsbnVsbCxudWxsLG51bGwsbnVsbCxudWxsLG51bGwsbnVsbCxudWxsLG51bGwsbnVsbCxudWxsLG51bGwsbnVsbCxudWxsLDBd"><div id=":ou" class="a3s aiL msg6127297298360850946"><u></u><div style="margin:0;padding:0" bgcolor="#FFFFFF"><table width="100%" height="100%" style="min-width:348px" border="0" cellspacing="0" cellpadding="0" lang="en"><tbody><tr height="32" style="height:32px"><td></td></tr><tr align="center"><td><div><div></div></div><table border="0" cellspacing="0" cellpadding="0" style="padding-bottom:20px;max-width:516px;min-width:220px"><tbody><tr><td width="8" style="width:8px"></td><td><div style="border-style:solid;border-width:thin;border-color:#dadce0;border-radius:8px;padding:40px 20px" align="center" class="m_6127297298360850946mdv2rw"><img src="https://rentdirectgh.com/public/logo/rd_logo.png" width="130" height="44" aria-hidden="true" style="margin-bottom:16px" alt="Google" class="CToWUd" data-bit="iit"><div style="font-family:Google Sans,Roboto,RobotoDraft,Helvetica,Arial,sans-serif;border-bottom:thin solid #dadce0;color:rgba(0,0,0,0.87);line-height:32px;padding-bottom:24px;text-align:center;word-break:break-word"><div style="font-size:24px"></div> </div><div style="font-family:Roboto-Regular,Helvetica,Arial,sans-serif;font-size:14px;color:rgba(0,0,0,0.87);line-height:20px;padding-top:20px;text-align: left;"><p>'.$html_data.'</p><div style="padding-top:32px;text-align:center"></div></div></div><div style="text-align:left"><div style="font-family:Roboto-Regular,Helvetica,Arial,sans-serif;color:rgba(0,0,0,0.54);font-size:11px;line-height:18px;padding-top:12px;text-align:center"><div>You are receiving this email because you are a valued member of Rent Direct Ghana.</div><div style="direction:ltr">&#169; 2025 RentDirectGH, <a class="m_6127297298360850946afal" style="font-family:Roboto-Regular,Helvetica,Arial,sans-serif;color:rgba(0,0,0,0.54);font-size:11px;line-height:18px;padding-top:12px;text-align:center">Ghana</a></div></div></div></td><td width="8" style="width:8px"></td></tr></tbody></table></td></tr><tr height="32" style="height:32px"><td></td></tr></tbody></table></div></div><div class="yj6qo"></div><div class="yj6qo"></div><div class="yj6qo"></div></div><div class="WhmR8e" data-hash="0"></div></div>';
    }
    public function update_images($target,$file){
        include "$this->dbLink";

        $uploadDir = "../../public/content/client_image/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $filename = uniqid($target . "_") . ".jpg";
        $uploadPath = $uploadDir . $filename;

        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
//            echo "Image saved: $uploadPath";
        } else {
            http_response_code(500);
            echo "Failed to save file.";
        }

        try {
            $conn = new PDO ("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            if ($target == "profile-image") {
                $sql = "UPDATE client SET profileIMG='$filename', updated_at=CURRENT_TIMESTAMP WHERE user_name = '$this->userSession' ";
            }elseif ($target == "id_card_front") {
                $sql = "UPDATE client SET idFrontIMG='$filename', updated_at=CURRENT_TIMESTAMP WHERE user_name = '$this->userSession' ";
            }elseif ($target == "id_card_back") {
                $sql = "UPDATE client SET idBackIMG='$filename', updated_at=CURRENT_TIMESTAMP WHERE user_name = '$this->userSession' ";
            }

            $stmt = $conn->prepare($sql);
            if ($stmt->execute()) {
                echo "-1";
            }

        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            echo $e;
        }
        $conn = null;
    }
    public function update_password_member($new_pass){
        include "$this->dbLink";

        $fullName = $this->get_data("client","user_name='$this->userSession'","fName")." ".$this->get_data("client","user_name='$this->userSession'","lName");
        $email = $this->get_data("client","user_name='$this->userSession'","emailAddress");
        $vPass = password_hash($new_pass, PASSWORD_DEFAULT);

        try {
            $conn = new PDO ("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $sql = "UPDATE client SET pass_word='$vPass', updated_at=CURRENT_TIMESTAMP WHERE user_name = '$this->userSession' ";

            $stmt = $conn->prepare($sql);
            if ($stmt->execute()) {
                $htmData = "Hi $fullName.<br>Please note that your login password was updated. If you made this change, no further action is required. If not, please contact support immediately.<br>";
                $alert01 = $this->mail_box($htmData);
                $this->welcomeMember("$fullName","$email","$alert01","Rent Direct GH - Password Update");
                echo "-1";
            }

        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            echo $e;
        }
        $conn = null;
    }
    public function add_new_view_booking($listing_id){
        include "$this->dbLink";

        $username = $this->userSession;
        $email = $this->get_data("client","user_name='$username'","emailAddress");
        $fName = $this->get_data("client","user_name='$username'","fName");
        $lName = $this->get_data("client","user_name='$username'","lName");
        $phone = $this->get_data("client","user_name='$username'","phoneNo");
        $fullName = $fName . " " . $lName;

        $listName = $this->get_data("listing","id='$listing_id'","title");
        $location = $this->get_data("listing","id='$listing_id'","address");

        try {
            $conn = new PDO ("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $sql = "INSERT INTO view_booking(user_name,listing_id,viewing_date,view_state) VALUES ('$username','$listing_id',CURRENT_TIMESTAMP,'Pending')";
            $stmt = $conn->prepare($sql);

            if ($stmt->execute()) {
                $htmData = "Hi $fullName.<br>Thank you for choosing Rent Direct Ghana as your rental agency. We have successfully received your booking.<br><br>One of our Customer Service representatives will contact you shortly to schedule a viewing date.<br><br>Thank you,<br>The Rent Direct Ghana Team";
                $htmData1 = "Hi Admin.<br>$fullName has requested to view the property below.<br><br>Listing Name: $listName<br><br>Location: $location<br><br>Phone: $phone<br><br>Url: <a href='https://rentdirectgh.com/users/view_property?vm=$listing_id'>View Property</a>";
                $alert01 = $this->mail_box($htmData);
                $alert02 = $this->mail_box($htmData1);
                $this->welcomeMember("$fullName","$email","$alert01","Rent Direct GH - Booking Confirmation");
                $this->welcomeMember("Admin User","booking@rentdirectgh.com","$alert02","Rent Direct GH - Viewing Request");
                echo "-1";
            }
        } catch (PDOException $e) {
            echo $e;
        }
        $conn = null;
    }

    public function delete_booking($booking_id){
        include "$this->dbLink";
        $username = $this->userSession;
        $email = $this->get_data("client","user_name='$username'","emailAddress");
        $fName = $this->get_data("client","user_name='$username'","fName");
        $lName = $this->get_data("client","user_name='$username'","lName");
        $listing_id = $this->get_data("view_booking","id='$booking_id'","listing_id");
        $fullName = $fName . " " . $lName;
        $listName = $this->get_data("listing","id='$listing_id'","title");
        $location = $this->get_data("listing","id='$listing_id'","address");
        try {
            $conn = new PDO ("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $sql = "DELETE FROM view_booking WHERE id = '$booking_id' ";
            $stmt = $conn->prepare($sql);

            if ($stmt->execute()) {
                $htmData = "Hi $fullName.<br>You have successfully deleted your viewing booking for $listName at $location.<br><br>You're welcome to rebook at any time that suits you.<br><br>Thank you,<br>The Rent Direct Ghana Team";
                $alert01 = $this->mail_box($htmData);
                $this->welcomeMember("$fullName","$email","$alert01","Rent Direct GH - Booking Cancellation");
                echo "-1";
            }
        } catch (PDOException $e) {
          echo $e;
        }
        $conn = null;
    }

}