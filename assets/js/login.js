/*!
 * Created by PhpStorm.
 * User: Motogashi
 * Date: 12/24/23
 * Time: 10:37 PM
 */
$(document).ready(function () {
    let BTN_LOGIN = $("#kt_sign_in_submit");
    BTN_LOGIN.on("click",function (e) {
        e.preventDefault();

        var USER_EMAIL = $('#eac_id');
        var USER_PASSWORD = $('#eac_password');
        var USER_KEY = $('#login-token-key');


        if (USER_EMAIL.val() === "" || USER_PASSWORD.val() === "") {
            if (USER_EMAIL.val() === "") {
                $(".err_email").removeClass("display-none");
            }
            if (USER_PASSWORD.val() === "") {
               $(".err_pass").removeClass("display-none");
            }
        } else {
            BTN_LOGIN.onclick = null;
            $(".indicator-label").hide();
            $(".indicator-progress").show();
            $("#kt_sign_in_submit").attr("Disabled","Disabled");
            $.ajax({
                type: "POST",
                url: "app/Controllers/admin_login.php",
                data: {
                    user_email: USER_EMAIL.val(),
                    user_pass: USER_PASSWORD.val(),
                    user_key: USER_KEY.val()
                },
                timeout: 10000,
                error: function (jqXHR) {
                    console.log(jqXHR);
                },
                success: function (html) {
                    //console.log(html);
                    if (html === "-1") {
                        Swal.fire({
                            text: "You have successfully logged in!",
                            icon: "success",
                            buttonsStyling: !1,
                            confirmButtonText: "Ok, got it!",
                            customClass: {confirmButton: "btn btn-primary"}
                        }).then((function (e) {
                            if (e.isConfirmed) {
                                window.location.replace("admin/dashboard");
                            }
                        }));
                    } else if (html === "911") {
                        $(".indicator-label").show();
                        $(".indicator-progress").hide();
                        $("#kt_sign_in_submit").removeAttr("Disabled");
                        Swal.fire({
                            text: "Your account is blocked due to multiple invalid attempt!",
                            icon: "error",
                            buttonsStyling: !1,
                            confirmButtonText: "Ok, got it!",
                            customClass: {confirmButton: "btn btn-primary"}
                        }).then((function (e) {
                            if (e.isConfirmed) {
                                window.location.reload();
                            }
                        }))
                    } else if (html === "300") {
                        $(".indicator-label").show();
                        $(".indicator-progress").hide();
                        $("#kt_sign_in_submit").removeAttr("Disabled");
                        Swal.fire({
                            text: "Login error, account will lock after 4 attempt.",
                            icon: "error",
                            buttonsStyling: !1,
                            confirmButtonText: "Ok, got it!",
                            customClass: {confirmButton: "btn btn-primary"}
                        }).then((function (e) {
                            if (e.isConfirmed) {
                                window.location.reload();
                            }
                        }))
                    } else if (html === "110") {
                        $(".indicator-label").show();
                        $(".indicator-progress").hide();
                        $("#kt_sign_in_submit").removeAttr("Disabled");
                        Swal.fire({
                            text: "Sorry email or password error!",
                            icon: "warning",
                            buttonsStyling: !1,
                            confirmButtonText: "Ok, got it!",
                            customClass: {confirmButton: "btn btn-primary"}
                        }).then((function (e) {
                            if (e.isConfirmed) {
                                USER_PASSWORD.val("");
                            }
                        }))
                    } else if (html === "600") {
                        Swal.fire({
                            text: "Token has expired reload page!",
                            icon: "warning",
                            buttonsStyling: !1,
                            confirmButtonText: "Ok, got it!",
                            customClass: {confirmButton: "btn btn-primary"}
                        }).then((function (e) {
                            if (e.isConfirmed) {
                                window.location.reload();
                            }
                        }))
                        $(".indicator-label").show();
                        $(".indicator-progress").hide();
                        $("#kt_sign_in_submit").removeAttr("Disabled");
                    }
                }
            });
        }
    });
});