/*!
 * Created by PhpStorm.
 * User: Motogashi
 * Date: 12/24/23
 * Time: 10:37 PM
 */

$(document).ready(function () {

    let BTN_LOGIN = $("#kt_sign_up_submit");

    BTN_LOGIN.on("click",function (e) {

        var EAC_SPONSOR_ID = $("#eac_sponsor");
        var ESP = $("#sp_loader");
        var EAC_P4M = $("#sp_p4m");
        var EAC_FNAME = $("#eac_fName");
        var EAC_LNAME = $("#eac_lName");
        var EAC_PHONE = $("#eac_phoneNo");
        var EAC_EMAIL = $('#eac_email');
        var EAC_ID_TYP = $("#eac_id-typ");
        var EAC_ID_NO = $("#eac_id-no");
        var EAC_COUNTRY = $("#eac_country");
        var EAC_PASSWORD = $('#eac_password');
        var EAC_RE_PASSWORD = $("#confirm-password");
        var USER_KEY = $('#login-token-key');
        var RECAP = $("#code_1").val()+$("#code_2").val()+$("#code_3").val()+$("#code_4").val()+$("#code_5").val()+$("#code_6").val();


        if (EAC_SPONSOR_ID.val() === "" || EAC_FNAME.val() === "" || EAC_LNAME.val() === "" || EAC_PHONE.val() === "" || EAC_EMAIL.val() === "" || EAC_COUNTRY.val() === "" || EAC_PASSWORD.val() === "" || EAC_RE_PASSWORD.val() === "" || RECAP === "") {
            if (EAC_SPONSOR_ID.val() === ""){$("#err_sponsor").show();}
            if (EAC_FNAME.val() === "") {$("#err_fName").show();}
            if (EAC_LNAME.val() === "") {$("#err_lName").show();}
            if (EAC_PHONE.val() === "") {$("#err_phone").show();}
            if (EAC_EMAIL.val() === "") {$("#err_email").show();}

            // if (EAC_ID_NO.val() === "") {$("#err_id_no").show();}
            if (EAC_COUNTRY.val() === "") {$("#err_country").show();}
            if (EAC_PASSWORD.val() === "") {$("#err_password").show();}
            if (RECAP === ""){$("#err_recap").show()}
        } else {
            if (EAC_PASSWORD.val() === EAC_RE_PASSWORD.val())
            {
                BTN_LOGIN.onclick = null;
                $(".indicator-label").hide();
                $(".indicator-progress").show();
                $("#kt_sign_up_submit").attr("Disabled","Disabled");
                $.ajax({
                    type: "POST",
                    url: "assets/js/php/add_new_members.php",
                    data: {
                        eac_sponsor: EAC_SPONSOR_ID.val(),
                        eac_esp: ESP.val(),
                        eac_p4m: EAC_P4M.val(),
                        eac_fName: EAC_FNAME.val(),
                        eac_lName: EAC_LNAME.val(),
                        eac_phoneNo: EAC_PHONE.val(),
                        eac_email: EAC_EMAIL.val(),
                        eac_id_typ: '0',
                        eac_id_no: '0',
                        eac_country: EAC_COUNTRY.val(),
                        eac_re_password: EAC_RE_PASSWORD.val(),
                        eac_token: $(".img_rc").val(),
                        eac_recap: RECAP,
                        user_key: USER_KEY.val()
                    },
                    timeout: 190000,
                    error: function (jqXHR) {
                        console.log(jqXHR);
                        Swal.fire({
                            text: "Verify Server Time Out",
                            icon: "warning",
                            buttonsStyling: !1,
                            confirmButtonText: "Ok, got it!",
                            customClass: {confirmButton: "btn btn-primary"}
                        }).then((function (e) {
                            if (e.isConfirmed) {
                                //window.location.replace("signup");
                                $(".indicator-label").show();
                                $(".indicator-progress").hide();
                                $("#kt_sign_up_submit").removeAttr("Disabled");
                            }
                        }))
                    },
                    success: function (html) {
                        console.log(html);
                        if (html === "-1") {
                            var mma;
                            if (ESP.val()==="PAY4ME"){
                                mma = "You have successfully signed up as PAY4ME, Kindly check with your signup link sponsor for activation.";
                            }else{
                                mma = "You have successfully signed up, Kindly check your email for details to log in now!"
                            }
                            Swal.fire({
                                text: mma,
                                icon: "success",
                                buttonsStyling: !1,
                                confirmButtonText: "Ok, got it!",
                                customClass: {confirmButton: "btn btn-primary"}
                            }).then((function (e) {
                                if (e.isConfirmed) {
                                    window.location.replace("dashboard");
                                }
                            }));
                        } else if (html === "110") {
                            Swal.fire({
                                text: "Sign Up failed try again!",
                                icon: "warning",
                                buttonsStyling: !1,
                                confirmButtonText: "Ok, got it!",
                                customClass: {confirmButton: "btn btn-primary"}
                            }).then((function (e) {
                                if (e.isConfirmed) {
                                    window.location.replace("signup");
                                }
                            }))
                            $(".indicator-label").show();
                            $(".indicator-progress").hide();
                            $("#kt_sign_up_submit").removeAttr("Disabled");
                        } else if (html === "113") {
                            Swal.fire({
                                text: "The email address you provided already exist!",
                                icon: "warning",
                                buttonsStyling: !1,
                                confirmButtonText: "Ok, got it!",
                                customClass: {confirmButton: "btn btn-primary"}
                            }).then((function (e) {
                                $("#err_invalid_email").show();
                            }))
                            $(".indicator-label").show();
                            $(".indicator-progress").hide();
                            $("#kt_sign_up_submit").removeAttr("Disabled");
                        } else if (html === "120") {
                            Swal.fire({
                                text: "Invalid recaptcha code!",
                                icon: "warning",
                                buttonsStyling: !1,
                                confirmButtonText: "Ok, got it!",
                                customClass: {confirmButton: "btn btn-primary"}
                            }).then((function (e) {
                                if (e.isConfirmed) {
                                    $("#err_invalid_recap").show();
                                }
                            }))
                            $(".indicator-label").show();
                            $(".indicator-progress").hide();
                            $("#kt_sign_up_submit").removeAttr("Disabled");
                        } else if (html === "110") {
                            Swal.fire({
                                text: "The referral signup link is either invalid or has already been used.",
                                icon: "warning",
                                buttonsStyling: !1,
                                confirmButtonText: "Ok, got it!",
                                customClass: {confirmButton: "btn btn-primary"}
                            }).then((function (e) {

                            }))
                            $(".indicator-label").show();
                            $(".indicator-progress").hide();
                            $("#kt_sign_up_submit").removeAttr("Disabled");
                        } else if (html === "111") {
                            Swal.fire({
                                text: "Referral signup link has already been used.",
                                icon: "warning",
                                buttonsStyling: !1,
                                confirmButtonText: "Ok, got it!",
                                customClass: {confirmButton: "btn btn-primary"}
                            }).then((function (e) {

                            }))
                            $(".indicator-label").show();
                            $(".indicator-progress").hide();
                            $("#kt_sign_up_submit").removeAttr("Disabled");
                        }
                    }
                });
            }
            else{
                Swal.fire({
                    text: "Your password does not match!",
                    icon: "warning",
                    buttonsStyling: !1,
                    confirmButtonText: "Ok, got it!",
                    customClass: {confirmButton: "btn btn-primary"}
                }).then((function (e) {

                }))
                $(".indicator-label").show();
                $(".indicator-progress").hide();
                $("#kt_sign_up_submit").removeAttr("Disabled");
            }
        }
    });

});