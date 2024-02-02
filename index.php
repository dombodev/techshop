<?php
require __DIR__ . '/vendor/autoload.php';

use Config\Configuration;
use Config\Router;

# Environment configuration
Configuration::setEnv('DEV');
?>

<!-- Header -->
<?php include('resources/views/includes/header.php'); ?>

<!-- Routing -->
<?php
$router = new Router(); 
$router->route();
?>
    
<!-- Footer -->
<?php include('resources/views/includes/footer.php'); ?>
   
