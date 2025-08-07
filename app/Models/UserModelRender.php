<?php

class UserModelRender
{
    /**
     * Renders the <head> section based on user role.
     * Loads corresponding layout metadata and scripts.
     *
     * @return void
     */
    public static function renderUserHead()
    {
        return self::userHeadModal();
    }
    public static function renderMobile()
    {
        return self::mobileWrapperModal();
    }
    public static function renderRightMobile()
    {
        return self::rightMobileWrapperModal();
    }
    public static function renderAccountRightMobile()
    {
        return self::rightAccountMobileWrapperModal();
    }
    public static function renderMasterHeader()
    {
        return self::masterHeaderModal();
    }

    /**
     * Renders the top menu based on user role.
     * Loads a different top nav bar for each role.
     *
     * @param string $role
     * @return void
     */
    public static function renderTopMenu($role)
    {
        switch ($role) {
            case 'ROL_SU':
                return self::suAdminMenuModal();
            case 'ROL_SV':
                return self::suAdminViewMenuModal();
            case 'ROL_MA':
                return self::suAdminManagerMenuModal();
            case 'ROL_AC':
                return self::suAdminAccountantMenuModal();
            case 'ROL_HR':
                return self::suAdminHrMenuModal();
            default:
                return self::defaultMenuModal();
        }
    }


    /** --- Private Loaders for Head Section --- */

    private static function userHeadModal() {
        include '../app/headController/userHead.php';
    }
    private static function mobileWrapperModal() {
        include '../app/Models/navigation/mobileWrapper.php';
    }
    private static function rightMobileWrapperModal() {
        include '../app/Models/navigation/rightMobileWrapper.php';
    }
    private static function rightAccountMobileWrapperModal() {
        include '../app/Models/navigation/account_mobileWrapper.php';
    }
    private static function masterHeaderModal() {
        include '../app/Models/navigation/masterHeader.php';
    }


    /** --- Private Loaders for Top Menu --- */

    private static function suAdminMenuModal() {
        include '../app/Models/topMenu.php';
    }
    private static function suAdminViewMenuModal() {
        include '../app/Models/topMenu.php';
    }
    private static function suAdminManagerMenuModal() {
        include '../app/Models/topMenu.php';
    }
    private static function suAdminAccountantMenuModal() {
        include '../app/Models/topMenu.php';
    }
    private static function suAdminHrMenuModal() {
        include '../app/Models/topMenu.php';
    }
    private static function defaultMenuModal() {
        include '../app/Models/topMenu.php';
    }

    /** --- Private Loaders for Side Menu --- */

    private static function suAdminSideMenuModal() {
        include '../app/Models/navigation/adminSideMenu.php';
    }
    private static function suAdminViewSideMenuModal() {
        include '../app/Models/navigation/adminSideMenu.php';
    }
    private static function suAdminManagerSideMenuModal() {
        include '../app/Models/navigation/managerSideMenu.php';
    }
    private static function suAdminAccountantSideMenuModal() {
        include '../app/Models/navigation/accountSideMenu.php';
    }
    private static function suAdminHrSideMenuModal() {
        include '../app/Models/navigation/hrSideMenu.php';
    }
    private static function defaultSideMenuModal() {
        include '../app/Models/navigation/adminSideMenu.php';
    }
}