<?php
namespace Config;

use Config\Database;

// define('ROOT_DIR', dirname(__DIR__));
class Configuration
{
    protected static string $environment;

    /**
     * @param bool $enable
     * Enable or disable debugging
     */
    protected static function errorReporting(bool $enable)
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
     */
    protected static function environments()
    {
        $available = [
            'DEV'   => 'development',
            'LIVE'  => 'production',
            'QA'  => 'test'
        ];
        return $available;
    }

    public static function devDatabaseInstance(): Database
    {
        $database = new Database('localhost', 'ecommerce_user', 'P6=Jb8kKQw!wAhX', 'ecommerce');

        return $database;
    }

    /**
     * @param string $environment
     * Set the environment to use
     */
    public static function setEnv(string $environment)
    {
        if (!array_key_exists($environment, self::environments())) {
            throw new \Exception('Invalid environment');
        }
        
        self::$environment = $environment;
        if (self::$environment == 'DEV' || self::$environment == 'QA') {
            self::errorReporting(true);
        } else {
            self::errorReporting(false);
        }
    }

}