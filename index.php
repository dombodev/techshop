<?php
require __DIR__ . '/vendor/autoload.php';

use Config\Configuration;
use Config\Router;

# Environment configuration
Configuration::setEnv('DEV');

$router = new Router(); 
$router->route();
