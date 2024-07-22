<?php

require __DIR__ . '/../config/bootstrap.php';

use App\Classes\Configuration;
use App\Classes\Router;

# Environment configuration
Configuration::setEnv('DEV');

$router = new Router();
$router->route();
