<?php
global $theme, $userData;

function lockView($r)
{
    if ($r != "0"&&$r != ""){
        return 'disabled';
    }
}
?>
<link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet" />
<div class=" dashboard-margin">
        <div class="dashboard-header">
            <h1 class="entry-title entry-title-profile">My Profile</h1>
        </div>
        <div class="single-content"></div>

        <div class="row">
            <div class="user_dashboard_panel ">
                <h4 class="user_dashboard_panel_title">Your details</h4>
                <div class="col-md-6">
                    <p>
                        <label for="firstname">First Name <span style="padding: 3px 12px;background-color: #ef4040;color: #fff;border-radius: 5px;display: none;" id="err_fName">This field is required</span></label>
                        <input type="text" id="firstname" class="form-control" value="<?php if ($userData->first_name != "0"){echo $userData->first_name;} ?>">
                    </p>
                </div>
                <div class="col-md-6">
                    <p>
                        <label for="secondname">Last Name <span style="padding: 3px 12px;background-color: #ef4040;color: #fff;border-radius: 5px;display: none" id="err_lName">This field is required</span></label>
                        <input type="text" id="secondname" class="form-control" value="<?php if ($userData->last_name != "0"){echo $userData->last_name;} ?>">
                    </p>
                </div>
                <div class="col-md-6">
                    <p>
                        <label for="userphone">Phone</label>
                        <input type="text" id="userphone" class="form-control" value="<?php echo $userData->phoneNo ?? null ?>" disabled>
                    </p>
                </div>
                <div class="col-md-6">
                    <p>
                        <label for="useremail">Email</label>
                        <input type="text" id="useremail" class="form-control" value="<?php echo $userData->emailAddress ?? null ?>" disabled>
                    </p>
                </div>
                <div class="col-md-6">
                    <p>
                        <label for="id_type">ID Type <span style="padding: 3px 12px;background-color: #ef4040;color: #fff;border-radius: 5px;display: none" id="err_idTYP">This field is required</span></label>
                        <select id="id_type" class="form-control">
                            <?php if ($userData->id_type != ""){?>
                            <option value="<?php echo $userData->id_type?>" selected><?php echo $userData->id_type?></option>
                            <?php }?>
                            <option value="">None</option>
                            <option value="Ghana Card">Ghana Card</option>
                            <option value="Passport No">Passport No</option>
                            <option value="Driving License">Driving License</option>
                            <option value="Voters ID">Voters ID</option>
                        </select>
                    </p>
                </div>
                <div class="col-md-6">
                    <p>
                        <label for="live_in">ID Card No. <span style="padding: 3px 12px;background-color: #ef4040;color: #fff;border-radius: 5px;display: none" id="err_cardNo">This field is required</span></label>
                        <input type="text" id="live_in" class="form-control" value="<?php if ($userData->ghanaCardNo != "0"){echo $userData->ghanaCardNo;} ?>">
                    </p>
                </div>
                <div class="col-md-12 " style="margin-top: 15px">
                    <button id="update_profile" class="wpb_btn-info wpb_btn-small wpestate_vc_button  vc_button" style="position: relative; z-index: 1;width: 100%" onclick="update_profile()">Upload Profile Image</button>
                    <button id="update_loading" class="wpb_btn-inverse wpb_btn-small wpestate_vc_button  vc_button" style="position: relative; z-index: 1;width: 100%;display: none">Processing...</button>
                </div>
            </div>

            <div class="user_dashboard_panel ">
                <h4 class="user_dashboard_panel_title">Photo Identification</h4>

                <div class="col-md-12">
                    <div class="col-md-4" >
                        <p>
                            <img id="profile-image" src="../public/content/client_image/<?php echo $userData->profileIMG ?? null?>" alt="profile photo" data-profileurl="../public/content/themes/img/default_user.png" data-smallprofileurl="">
                            <button id="aaiu-uploader" class="wpb_btn-info wpb_btn-small wpestate_vc_button  vc_button upload-btn" style="position: relative; z-index: 1;">Upload Profile Image</button>
                        </p>
                    </div>
                    <div class="col-md-4 ">
                        <p>
                            <img id="id_card_front" src="../public/content/client_image/<?php echo $userData->idFrontIMG ?? null?>" alt="id card front" data-profileurl="../public/content/themes/img/default_user.png" data-smallprofileurl="">
                            <button id="front-card-uploader" class="wpb_btn-info wpb_btn-small wpestate_vc_button  vc_button upload-btn" style="position: relative; z-index: 1;width: 100%">Upload Front ID Card</button>
                        </p>
                    </div>
                    <div class="col-md-4 ">
                        <p>
                            <img id="id_card_back" src="../public/content/client_image/<?php echo $userData->idBackIMG ?? null?>" alt="id card back" data-profileurl="../public/content/themes/img/default_user.png" data-smallprofileurl="">
                            <button id="back-card-uploader" class="wpb_btn-info wpb_btn-small wpestate_vc_button  vc_button upload-btn" style="position: relative; z-index: 1;width: 100%">Upload Back ID Card</button>
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </div>



