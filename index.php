<?php
require __DIR__ . '/vendor/autoload.php';

use Config\Configuration;
use Config\TestClass;

Configuration::setEnv('DEV');
?>

<!-- Header -->
<?php include('resources/views/includes/header.php'); ?>

<!-- Routing -->
<?php
$page = $_GET['page'] ?? null;
  if (!is_null($page)) {
    switch($page) {
      case 'cart':
        require_once('resources/views/layouts/cart.php');
        break;
      case 'checkout':
        require_once('resources/views/layouts/checkout.php');
        break;
      default:
        header('Location: index.php');
        exit();
    }
  } else {
    require_once('resources/views/layouts/home.php');
  }

?>
    
<!-- Footer -->
<?php include('resources/views/includes/footer.php'); ?>
   
