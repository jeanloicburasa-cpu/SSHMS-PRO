<?php

class AuthMiddleware
{
    /**
     * Check if user is logged in.
     *
     * Authentication rules:
     *
     * 1. No user session = login required.
     * 2. If the calendar date has changed since login = login required.
     * 3. Otherwise the user remains authenticated.
     */
    public static function check()
    {
        /*
         * No authenticated user.
         */
        if (!isset($_SESSION['user'])) {
            header("Location: " . BASE_URL);
            exit;
        }

        /*
         * The login date is stored when authentication succeeds.
         *
         * If an older session does not have login_date, treat it as
         * expired and require a fresh login. This is safer than allowing
         * an unknown-age session to continue.
         */
        $loginDate = $_SESSION['login_date'] ?? null;
        $today = date('Y-m-d');

        if ($loginDate === null || $loginDate !== $today) {

            /*
             * Remove all session data.
             */
            $_SESSION = [];

            /*
             * Remove the browser's PHP session cookie.
             */
            if (ini_get('session.use_cookies')) {

                $params = session_get_cookie_params();

                setcookie(
                    session_name(),
                    '',
                    time() - 42000,
                    $params['path'],
                    $params['domain'],
                    $params['secure'],
                    $params['httponly']
                );
            }

            /*
             * Destroy the expired session.
             */
            session_destroy();

            /*
             * Require a new login.
             */
            header("Location: " . BASE_URL);
            exit;
        }
    }

    /**
     * Redirect logged-in users away from login page.
     */
    public static function guest()
    {
        /*
         * Run the normal authentication check first.
         *
         * This is important because a session from yesterday should
         * not prevent the user from reaching the login page today.
         */
        if (isset($_SESSION['user'])) {

            $loginDate = $_SESSION['login_date'] ?? null;
            $today = date('Y-m-d');

            /*
             * If the session belongs to another day, destroy it so
             * the login page can be shown.
             */
            if ($loginDate === null || $loginDate !== $today) {

                $_SESSION = [];

                if (ini_get('session.use_cookies')) {

                    $params = session_get_cookie_params();

                    setcookie(
                        session_name(),
                        '',
                        time() - 42000,
                        $params['path'],
                        $params['domain'],
                        $params['secure'],
                        $params['httponly']
                    );
                }

                session_destroy();

                return;
            }

            /*
             * Same-day authenticated user.
             */
            header("Location: " . BASE_URL);
            exit;
        }
    }

    /**
     * Check if current user is Admin.
     *
     * Admin has full system privileges.
     * Staff are denied from Admin-only actions.
     */
    public static function admin()
    {
        self::check();

        if (
            !isset($_SESSION['user']['role']) ||
            $_SESSION['user']['role'] !== 'Admin'
        ) {

            $_SESSION['error'] =
                'Access denied. Administrator privileges are required.';

            header(
                "Location: " .
                BASE_URL .
                "index.php?action=home"
            );

            exit;
        }
    }
}