<?php

class MiniFooter
{
    public static function renderMiniFooter()
    {
        return self::renderMiniFooterModal();
    }
    public static function renderUserFooter()
    {
        return self::renderUserFooterModal();
    }
    public static function renderHostUrlFooter()
    {
        return self::renderHostUrlFooterModal();
    }

    public static function renderJsFooter($pageType)
    {
        switch ($pageType) {
            case 'Dashboard':
                return self::renderJsFooterModal();
            case 'System users':
                return self::renderUserJsFooterModal();
            default:
                return self::defaultJsFooterModal();
        }
    }
    public static function renderUserJsFooter($pageType)
    {
        switch ($pageType) {
            case "Home":
                return self::renderHomeJsFooterModal();
            case "About":
                return self::renderAboutJsFooterModal();
            case "Faq":
                return self::renderFaqJsFooterModal();
            case "Contact":
                return self::renderContactJsFooterModal();
            case "Tmc_p":
                return self::renderTnCpJsFooterModal();
            case "View_Property":
                return self::renderPropertyViewJsFooterModal();
            case "Member":
                return self::renderAccountJsFooterModal();
            default:
                return self::defaultMemberJsFooterModal();
        }
    }

    private static function renderMiniFooterModal()
    {
        return <<<HTML
<div id="kt_app_footer" class="app-footer " >
    <div class="app-container  container-fluid d-flex flex-column flex-md-row flex-center flex-md-stack py-3 ">
        <div class="text-dark order-2 order-md-1">
            <span class="text-muted fw-semibold me-1">2024&copy;</span>
            <a href="https://starlynxsolutions.com" target="_blank" class="text-gray-800 text-hover-primary">Star Lynx Solutions</a>
        </div>

        <ul class="menu menu-gray-600 menu-hover-primary fw-semibold order-1">
            <li class="menu-item">
                <a href="https://starlynxsolutions.com/policy"  class="menu-link px-2">Privacy Policy</a>
            </li>
        </ul>
    </div>
</div>
HTML;
    }
    private static function renderUserFooterModal()
    {
        return <<<HTML
<footer id="colophon"  class="  footer_back_repeat_no  ">
            
            <div class="sub_footer">
                <div class="sub_footer_content  wide_footer ">
                    <span class="copyright">Rent Direct GH. All Rights Reserved</span>
                    <div class="subfooter_menu">
                        <div class="menu-footer-menu-container">
                        <ul id="menu-footer-menu" class="menu">
                        <li id="menu-item-35307" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-35307">
                        <a href="terms_cons">Terms and Conditions</a>
                        </li>
                        <li id="menu-item-36079" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-36079">
                        <a href="privacy">Privacy Policy</a>
                        </li>
                        </ul>
                        </div>                
                        </div>
                </div>
            </div>
            
        </footer>
HTML;

    }
    private static function renderHostUrlFooterModal()
    {
        return <<<HTML
<script> var hostUrl = "../assets/"; </script>
HTML;

    }
    private static function renderJsFooterModal()
    {
        include '../app/footerJsController/adminDashboard.php';
    }
    private static function defaultJsFooterModal()
    {
        include '../app/footerJsController/adminDashboard.php';

    }
    private static function renderUserJsFooterModal()
    {
        include '../app/footerJsController/adminSystemUser.php';
    }

    private static function renderHomeJsFooterModal()
    {
        include '../app/footerJsController/home.php';
    }
    private static function renderAboutJsFooterModal()
    {
        include '../app/footerJsController/about.php';
    }
    private static function renderFaqJsFooterModal()
    {
        include '../app/footerJsController/faq.php';
    }
    private static function renderContactJsFooterModal()
    {
        include '../app/footerJsController/contact.php';
    }
    private static function renderTnCpJsFooterModal()
    {
        include '../app/footerJsController/tnc.php';
    }
    private static function renderPropertyViewJsFooterModal()
    {
        include '../app/footerJsController/view_property.php';
    }
    private static function renderAccountJsFooterModal()
    {
        include '../app/footerJsController/account.php';
    }
    private static function defaultMemberJsFooterModal()
    {
        include '../app/footerJsController/member.php';

    }
}