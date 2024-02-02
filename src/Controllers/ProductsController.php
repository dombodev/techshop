<?php
namespace App\Controllers;

class ProductsController
{
    public function cart()
    {
        require_once('resources/views/layouts/cart.php');        
    }
    public function checkout()
    {
        require_once('resources/views/layouts/checkout.php');        
    }

    public function updateCart()
    {
        // require_once('resources/views/layouts/checkout.php');    
        //TODO    
    }

    public function addProduct()
    {
        // require_once('resources/views/layouts/checkout.php');    
        //TODO  
    }

    public function deleteProduct()
    {
        // require_once('resources/views/layouts/checkout.php');        
        //TODO          
    }
}