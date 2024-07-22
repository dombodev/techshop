<?php
namespace App\Views;

class ProductView
{
    private array $products;
    private string $view;
    public function __construct(string $view, array $products=[])
    {
        $this->view = $view;
        $this->products = $products;

        $this->renderView($this->view, $this->products);
    }

    private function renderView($view, $products)
    {
        switch ($view) {
            case 'home' : 
                require_once('resources/views/layouts/home.php');
                break;
            case 'cart': 
                require_once('resources/views/layouts/cart.php');
                break;
            case 'checkout': 
                require_once('resources/views/layouts/checkout.php');
                break;
        }
    }


}