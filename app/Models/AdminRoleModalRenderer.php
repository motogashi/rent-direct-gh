<?php

class AdminRoleModalRenderer{

    /**
     * Renders the <head> section based on user role.
     * Loads corresponding layout metadata and scripts.
     *
     * @param string $role User role code (e.g. ROL_SU, ROL_MG)
     * @return void
     */
    public static function renderHead($role)
    {
        switch ($role) {
            case 'ROL_SU':
                return self::suAdminModal();
            case 'ROL_SV':
                return self::suAdminViewModal();
            case 'ROL_MA':
                return self::suAdminManagerModal();
            case 'ROL_AC':
                return self::suAdminAccountantModal();
            case 'ROL_HR':
                return self::suAdminHrModal();
            default:
                return self::defaultModal();
        }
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

    /**
     * Renders the sidebar menu based on user role.
     * Each role has access to different sections/features.
     *
     * @param string $role
     * @return void
     */
    public static function renderSideMenu($role)
    {
        switch ($role) {
            case 'ROL_SU':
                return self::suAdminSideMenuModal();
            case 'ROL_SV':
                return self::suAdminViewSideMenuModal();
            case 'ROL_MA':
                return self::suAdminManagerSideMenuModal();
            case 'ROL_AC':
                return self::suAdminAccountantSideMenuModal();
            case 'ROL_HR':
                return self::suAdminHrSideMenuModal();
            default:
                return self::defaultSideMenuModal();
        }
    }

    /** --- Private Loaders for Head Section --- */

    private static function suAdminModal() {
        include '../app/headController/adminDashboardHead.php';
    }
    private static function suAdminViewModal() {
        include '../app/headController/adminDashboardHead.php';
    }
    private static function suAdminManagerModal() {
        include '../app/headController/managerDashboardHead.php';
    }
    private static function suAdminAccountantModal() {
        include '../app/headController/accountDashboardHead.php';
    }
    private static function suAdminHrModal() {
        include '../app/headController/hrDashboardHead.php';
    }
    private static function defaultModal() {
        include '../app/headController/adminDashboardHead.php';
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