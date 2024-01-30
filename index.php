<!-- Header -->
<?php include('resources/views/includes/header.php'); ?>
   
<!-- Routing -->
<?php
$page = $_GET['page'];
  if (isset($page)) {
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
   
