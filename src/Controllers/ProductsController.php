<?php
namespace App\Controllers;

use App\Models\Product;
use App\Views\ProductView;
use Config\Database;
use Config\TestDatabase;

class ProductsController
{
    private Product $product;
    private Database $database;

    public function __construct()
    {
        $this->database = new TestDatabase();
        $this->product = new Product($this->database);
    }

    public function index(): ProductView
    {
        $sql = "SELECT * FROM products";
        $products = $this->product->select($sql);

        return new ProductView('home', $products);
    }
    public function cart(): ProductView
    {
        return new ProductView('cart');

    }
    public function checkout(): ProductView
    {
        return new ProductView('checkout');
    }

    public function updateCart(): ProductView
    {
        // $data = ['name' => 'test', 'price' => 99, 'description' => 'test description', 'create_time' => date('Y-m-d H:i:s', time()) ];
        // $this->product->insert('products', $data);
        //TODO    
    }

    public function addProduct(int $id): ProductView
    {
        // require_once('resources/views/layouts/checkout.php');    
        //TODO  
    }

    public function deleteProduct(int $id): ProductView
    {
        // require_once('resources/views/layouts/checkout.php');        
        //TODO          
    }
}