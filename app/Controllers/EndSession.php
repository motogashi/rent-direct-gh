<?php

class EndSession
{
    /**
     * Logs out the admin user by unsetting the 'admin_user' session
     * and redirecting to the login page.
     *
     * @param string $redirectURL The URL to redirect to after logout (default: '../login')
     */
    public static function adminLogout($redirectURL = '../login')
    {
        session_start();
        // Unset only the admin session and related keys
        unset($_SESSION['admin_user']);
        unset($_SESSION['LAST_ACTIVITY']);
        unset($_SESSION['user_error']); // if you use this for errors

        // Optionally destroy the whole session
        // session_destroy();

        // Redirect to login
        header("Location: $redirectURL");
        exit;
    }

    public static function userLogout($redirectURL = 'login')
    {
        session_start();
        // Unset only the admin session and related keys
        unset($_SESSION['active_user']);
        unset($_SESSION['LAST_ACTIVITY']);
        unset($_SESSION['user_error']); // if you use this for errors

        // Optionally destroy the whole session
        // session_destroy();

        // Redirect to home
        header("Location: $redirectURL");
        exit;
    }
}