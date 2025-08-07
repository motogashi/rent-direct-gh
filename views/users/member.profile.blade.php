<?php
global $theme;

function lockView($r)
{
    if ($r != "0"&&$r != ""){
        return 'disabled';
    }
}
?>

<link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>

    <div class=" dashboard-margin">
        <div class="dashboard-header">
            <h1 class="entry-title entry-title-profile">My Profile</h1>
        </div>
        <div class="single-content"></div>

        <div class="">
            <div class=" ">

                <div class="col-md-9">
                    <div class="user_dashboard_panel ">
                        <h4 class="user_dashboard_panel_title">Your details</h4>

                        <div class="col-md-6">
                            <p>
                                <label for="firstname">First Name <span style="padding: 3px 12px;background-color: #ef4040;color: #fff;border-radius: 5px;display: none;" id="err_fName">This field is required</span></label>
                                <input type="text" id="firstname" class="form-control" value="<?php if ($userData->first_name != "0"){echo $userData->first_name;} ?>" <?php echo lockView($userData->first_name);?>>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p>
                                <label for="secondname">Last Name <span style="padding: 3px 12px;background-color: #ef4040;color: #fff;border-radius: 5px;display: none" id="err_lName">This field is required</span></label>
                                <input type="text" id="secondname" class="form-control" value="<?php if ($userData->last_name != "0"){echo $userData->last_name;} ?>" <?php echo lockView($userData->last_name);?>>
                            </p>
                        </div>

                        <div class="col-md-6">
                            <p>
                                <label for="userphone">Phone</label>
                                <input type="text" id="userphone" class="form-control" value="<?php echo $userData->phoneNo ?? null ?>" >
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p>
                                <label for="useremail">Email</label>
                                <input type="text" id="useremail" class="form-control" value="<?php echo $userData->emailAddress ?? null ?>" disabled>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p class="fullp-button">
                                <a href="?my_rentals=edit_profile" class="wpb_btn-info wpb_btn-small wpestate_vc_button  vc_button" id="" style="width: 100%">Update Profile</a>
                            </p>
                        </div>
                    </div>

                </div>


            </div>
        </div>
    </div>
