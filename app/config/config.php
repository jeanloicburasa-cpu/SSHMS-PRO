<?php

// =========================================
// SSHMS PRO Configuration
// =========================================

define('APP_NAME', 'SSHMS PRO');
define('COMPANY_NAME', 'Sunlight Supply Hardware LTD');

// Base URL. Set APP_BASE_URL on hosting if you want to force a specific URL.
if (!defined('BASE_URL')) {
    $configuredBaseUrl = getenv('APP_BASE_URL') ?: ($_ENV['APP_BASE_URL'] ?? '');

    if ($configuredBaseUrl !== '') {
        define('BASE_URL', rtrim($configuredBaseUrl, '/') . '/');
    } else {
        $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
                 (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower($_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https');
        $scheme = $https ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
        $scriptDir = rtrim($scriptDir, '/');
        define('BASE_URL', $scheme . '://' . $host . ($scriptDir ? $scriptDir . '/' : '/'));
    }
}

// Root directory
define('ROOT_PATH', dirname(__DIR__, 2) . DIRECTORY_SEPARATOR);

// App directory
define('APP_PATH', ROOT_PATH . 'app' . DIRECTORY_SEPARATOR);

// Public directory
define('PUBLIC_PATH', ROOT_PATH . 'public' . DIRECTORY_SEPARATOR);

// Default language
define('DEFAULT_LANGUAGE', 'rw');

// Timezone
date_default_timezone_set('Africa/Kigali');
