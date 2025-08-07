<?php

class AuthClass {
    /**
     *
     * @return void
     */
    public function in_AdminSession(): void
    {
        $timeout = 1800; // 30 minutes

        if (!isset($_SESSION['admin_user'])) {
            $_SESSION['user_error'] = "1";
            header("Location: ../login");
            exit();
        }

        if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > $timeout)) {
            unset($_SESSION['admin_user']);
            session_unset();
            session_destroy();
            header("Location: ../login?timeout=1");
            exit();
        }

        $_SESSION['LAST_ACTIVITY'] = time();
    }

    public function in_userSession(): void
    {
        $timeout = 1800; // 30 minutes

        if (!isset($_SESSION['active_user'])) {
            $_SESSION['user_error'] = "1";
            header("Location: ../users/home");
            exit();
        }

        if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > $timeout)) {
            unset($_SESSION['active_user']);
            session_unset();
            session_destroy();
            header("Location: ../users/home?timeout=1");
            exit();
        }

        $_SESSION['LAST_ACTIVITY'] = time();
    }
}