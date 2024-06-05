<?php
require __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->safeLoad();

use Config\Configuration;
use Config\Router;

# Environment configuration
Configuration::setEnv('DEV');

$router = new Router();
$router->route();
