<?php
namespace Config;

use App\Controllers\ProductsController;
class Router
{
    /** @var ProductsController $productsController */
    private ProductsController $productsController;
    public function route()
    {
        $page = $_GET['page'] ?? null;

        if (!is_null($page)) {
            $this->productsController = new ProductsController();
            switch($page) {
                case 'cart':
                    $this->productsController->cart();
                    break;
                case 'checkout':
                    $this->productsController->checkout();
                    break;
                case 'update-cart':
                    $this->productsController->updateCart();
                    break;
                case 'add-product':
                    $this->productsController->addProduct();                    
                    break;
                case 'delete-product':
                    $this->productsController->deleteProduct();                    
                    break;            
                default:
                    header('Location: index.php');
                    exit();
            }
        } else {
            require_once('resources/views/layouts/home.php');
        }
    }



}