<?php
namespace Config;

use App\Controllers\ProductsController;
use Config\Database;
class Router
{
    /** @var ProductsController $productsController */
    private ProductsController $productsController;
    public function route()
    {
        $page = $_GET['page'] ?? null;
        $this->productsController = new ProductsController();

        if (!is_null($page)) {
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
                    $this->productsController->addProduct('id');                    
                    break;
                case 'delete-product':
                    $this->productsController->deleteProduct('id');                    
                    break;            
                default:
                    header('Location: index.php');
                    exit();
            }
        } else {
            $this->productsController->index();
        }
    }



}