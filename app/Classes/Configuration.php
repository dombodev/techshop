<?php

namespace App\Classes;

use Config\Database;

class Configuration
{
    protected static string $environment;

    /**
     * @param bool $enable
     * Enable or disable debugging
     */
    protected static function errorReporting(bool $enable): void
    {
        if ($enable === true) {
            ini_set("log_errors", 1);
            ini_set('display_errors', 1);
            error_reporting(E_ALL);
            // echo '<pre>'.print_r(debug_backtrace(), true).'</pre>';
        } else {
            error_reporting(0);
            ini_set("log_errors", 1);
            ini_set('display_errors', 0);
        }
    }

    /**
     * List all available environments
     * @return array<mixed>
     */
    protected static function environments(): array
    {
        $available = [
            'DEV'   => 'development',
            'LIVE'  => 'production',
            'QA'  => 'test'
        ];
        return $available;
    }

    /**
     * @param string $environment
     * Set the environment to use
     */
    public static function setEnv(string $environment): void
    {
        // Environment setup
        if (!array_key_exists($environment, self::environments())) {
            throw new \Exception('Invalid environment');
        }

        self::$environment = $environment;
        if (self::$environment == 'DEV' || self::$environment == 'QA') {
            self::errorReporting(true);
        } else {
            self::errorReporting(false);
        }

        // Session enabling
        self::setSession(true);
    }

    private static function setSession(bool $enabled): void
    {
        if ($enabled && session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (!$enabled) {
            session_unset();
            session_destroy();
        }
    }
}
