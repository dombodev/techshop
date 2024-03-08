<?php
namespace App\Controllers;

use App\Models\Product;
use App\Views\ProductView;
use Config\Database;
use Config\TestDatabase;
use App\Classes\Cart;
use Config\Payment\Paypal;
use Config\Payment\Stripe;

class ProductsController
{
    private Product $product;
    private Database $database;

    /** @var Cart $cart */
    private Cart $cart;

    public function __construct(Cart $cart)
    {
        $this->database = new TestDatabase();
        $this->product = new Product($this->database);
        $this->cart = $cart;
    }

    public function index(): ProductView
    {
        $sql = "SELECT * FROM products";
        $products = $this->product->select($sql);

        return new ProductView('home', $products);
    }

    public function addProduct()
    {
        $this->cart->add($_POST['product']);
        
        return json_encode($_SESSION);
    }
    

    public function updateCart()
    {
        return json_encode($this->cart->update($_POST));
    }   

    
    public function deleteProduct()
    {
        return json_encode($this->cart->delete($_POST));
    }


    public function cart(): ProductView
    {
        return new ProductView('cart');

    }

    public function paypalCheckout()
    {
        $paymentProvider = new Paypal();
        $this->cart->setPaymentProvider($paymentProvider);

        return new ProductView('checkout', [
            'cartObj' => $this->cart
        ]);
    }

    public function stripeCheckout()
    {
        $paymentProvider = new Stripe();
        $this->cart->setPaymentProvider($paymentProvider);

        return new ProductView('checkout', [
            'cartObj' => $this->cart
        ]);
    }

    public function paymentCompleted()
    {
        $this->cart->paymentCompleted();
    }


}