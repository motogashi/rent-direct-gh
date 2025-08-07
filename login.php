<?php

session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'app/helpers/Env.php';
Env::load(__DIR__ . '/.env');
include "config/dbconnect.php";
require_once 'app/helpers/Pro.php';
$pro = new Pro();


$computerId = $_SERVER['HTTP_USER_AGENT'];
$token_key = strtoupper(hash('sha256', $computerId)); // to go db
$token = bin2hex(random_bytes(32));
$id = md5(Env::get('APP_KEY'));
$se_token = $pro->log_key($token_key, $token);
$_SESSION['api'] = $id . ".js/" . $se_token;

?>

<!DOCTYPE html>
<html lang="<?php echo Env::get('APP_LOCALE');?>" >
<head>
    <title><?php echo Env::get('SYS_NAME');?> - Admin Login</title>
    <meta charset="utf-8"/>
    <meta name="description" content="<?php echo Env::get('APP_DESCRIPTION');?>"/>
    <meta name="keywords" content=""/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <meta property="og:locale" content="<?php echo Env::get('APP_FAKER_LOCALE');?>" />
    <meta property="og:type" content="login" />
    <meta property="og:title" content="" />
    <meta property="og:url" content="<?php echo Env::get('APP_URL');?>"/>
    <meta property="og:site_name" content="<?php echo Env::get('SYS_NAME');?>" />

    <link rel="shortcut icon" href="assets/media/logos/logo-fav.jpg"/>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700"/>

    <link href="assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css"/>
    <link href="assets/css/style.bundle_v2.css" rel="stylesheet" type="text/css"/>

</head>

<body  id="kt_body"  class="app-blank" >
<script>
    var defaultThemeMode = "light";
    var themeMode;

    if ( document.documentElement ) {
        if ( document.documentElement.hasAttribute("data-bs-theme-mode")) {
            themeMode = document.documentElement.getAttribute("data-bs-theme-mode");
        } else {
            if ( localStorage.getItem("data-bs-theme") !== null ) {
                themeMode = localStorage.getItem("data-bs-theme");
            } else {
                themeMode = defaultThemeMode;
            }
        }

        if (themeMode === "system") {
            themeMode = window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light";
        }

        document.documentElement.setAttribute("data-bs-theme", themeMode);
    }
</script>

<div class="d-flex flex-column flex-root" id="kt_app_root">
    <div class="d-flex flex-column flex-lg-row flex-column-fluid">
        <div class="d-flex flex-column flex-lg-row-fluid w-lg-50 p-10 order-2 order-lg-1">
            <!--begin::Form-->
            <div class="d-flex flex-center flex-column flex-lg-row-fluid">

                <div class="w-lg-500px p-10">
                   <?php include 'views/login/login_form.blade.php' ?>
                </div>

            </div>

            <div class="w-lg-500px d-flex flex-stack px-10 mx-auto">
                <div class="me-10">
                    <button class="btn btn-flex btn-link btn-color-gray-700 btn-active-color-primary rotate fs-base" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-start" data-kt-menu-offset="0px, 0px">
                        <img  data-kt-element="current-lang-flag" class="w-20px h-20px rounded me-3" src="assets/media/flags/united-states.svg" alt=""/>

                        <span data-kt-element="current-lang-name" class="me-1">English</span>

                        <!--begin::Svg Icon | path: icons/duotune/arrows/arr072.svg-->
                        <span class="svg-icon svg-icon-5 svg-icon-muted rotate-180 m-0"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z" fill="currentColor"/>
                        </svg></span>
                    </button>
                    <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg-light-primary fw-semibold w-200px py-4 fs-7" data-kt-menu="true" id="kt_auth_lang_menu">
                        <div class="menu-item px-3">
                            <a href="sign-in" class="menu-link d-flex px-5" data-kt-lang="English">
                                <span class="symbol symbol-20px me-4">
                                    <img data-kt-element="lang-flag" class="rounded-1" src="assets/media/flags/united-states.svg" alt=""/>
                                </span>
                                <span data-kt-element="lang-name">English</span>
                            </a>
                        </div>
                        <div class="menu-item px-3">
                            <a href="sign-in" class="menu-link d-flex px-5" data-kt-lang="French">
                                <span class="symbol symbol-20px me-4">
                                    <img data-kt-element="lang-flag" class="rounded-1" src="assets/media/flags/france.svg" alt=""/>
                                </span>
                                <span data-kt-element="lang-name">French</span>
                            </a>
                        </div>
                    </div>

                </div>

                <div class="d-flex fw-semibold text-primary fs-base gap-5">
                    <a href="https://starlynxsolutions.com" target="_blank">Star Lynx Solutions</a>
                </div>

            </div>
        </div>

    </div>
</div>

<script>var hostUrl = "assets/";</script>
<script src="assets/plugins/global/plugins.bundle.js"></script>
<script src="assets/js/scripts.bundle.js"></script>
<script src="assets/js/login.js"></script>
<?php if (isset($_GET['timeout']) && $_GET['timeout']=='1'){?>
    <script>
        const modal = document.createElement('div');
        modal.id = 'sessionModal';
        modal.style.cssText = `
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.5); display: flex; justify-content: center; align-items: center; z-index: 9999;
        `;
        modal.innerHTML = `
        <div style="background: white; padding: 20px; border-radius: 10px; text-align: center;">
            <div class="modal-dialog modal-dialog-centered mw-650px modal mb-0">
                <div class="modal-content rounded">
                    <div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
                            <div class="mb-13 text-center">
                                <h1 class="mb-3">Session timed out</h1>
                                <div class="text-muted fw-semibold fs-5">
                                    You’ve been inactive for 30 minutes.
                                </div>
                            </div>
                            <div class="text-center">
                                <button type="button" class="btn btn-primary" onclick="window.location.replace('login')">
                                    <span class="indicator-label">
                                        Ok
                                    </span>
                                </button>
                            </div>
                    </div>
                </div>
            </div>
        </div>
        `;
        document.body.appendChild(modal);
    </script>
<?php }?>
</body>
</html>