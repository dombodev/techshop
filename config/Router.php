<?php
namespace Config;

use App\Controllers\ProductsController;
use Config\Database;
use App\Classes\Cart;
class Router
{
    /** @var ProductsController $productsController */
    private ProductsController $productsController;

    /** @var Cart $cart */
    private Cart $cart;

    public function route()
    {
        $this->cart = new Cart();
        $this->productsController = new ProductsController($this->cart);

        #####
        ### Ajax requests
        #####
        if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest') {
            header('Content-Type: application/json; charset=utf-8');
            parse_str($_SERVER['QUERY_STRING'], $queryString);

            $requestAction = htmlspecialchars($queryString['action'], ENT_QUOTES, 'UTF-8');
            switch ($requestAction) {
                case 'add-product': 
                    echo $this->productsController->addProduct();
                    break;
                case 'update-cart':
                    echo $this->productsController->updateCart();
                    break;
                case 'delete-product':
                    echo $this->productsController->deleteProduct();                    
                    break;   
                default: 
                    http_response_code(404);
                    exit();                    
            }            
        } else {
            include('resources/views/includes/header.php'); // header inc
            
            $page = $_GET['page'] ?? null;
            if (!is_null($page)) {
                switch($page) {
                    case 'cart':
                        $this->productsController->cart();
                        break;
                    case 'paypal-checkout':
                        $this->productsController->paypalCheckout();
                        break;
                    case 'stripe-checkout':
                        $this->productsController->stripeCheckout();
                        break;
                    case 'payment-completed':
                        $this->productsController->paymentCompleted();
                        break;
                    default:
                        header('Location: index.php');
                        exit();
                }
            } else {
                $this->productsController->index();
            }
    
            include('resources/views/includes/footer.php'); // footer inc
        }

        
    }

}