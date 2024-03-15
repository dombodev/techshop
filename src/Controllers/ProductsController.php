<?php

namespace App\Controllers;

use App\Models\Product;
use App\Views\ProductView;
use Config\Database;
use Config\TestDatabase;
use App\Classes\Cart;
use Config\Payment\Interfaces\PaymentProviderInterface;
use Config\Payment\Paypal;
use Config\Payment\Stripe;

class ProductsController
{
    private Product $product;
    private Database $database;
    private PaymentProviderInterface $paymentProvider;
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
        $this->paymentProvider = new Paypal();
        $this->cart->setPaymentProvider($this->paymentProvider);

        return new ProductView('checkout', [
            'cartObj' => $this->cart
        ]);
    }

    public function stripeCheckout()
    {
        $this->paymentProvider = new Stripe();
        $this->cart->setPaymentProvider($this->paymentProvider);

        $stripePrivateKey = $this->cart->getPaymentProvider()->getPrivateKey();
        $stripeSDK = new \Stripe\StripeClient($stripePrivateKey);
            $stripeSDK = new \Stripe\StripeClient($stripePrivateKey);


        try {
            // default min value for {amount} is 500 cents
            $amount = $this->cart->getCart()['cart']['cart_price_total'] * 100  <= 0 ? 500 :
                $this->cart->getCart()['cart']['cart_price_total'] * 100;

            // Create a PaymentIntent with amount and currency
            $paymentIntent = $stripeSDK->paymentIntents->create([
                'amount' => (int) $amount,
                'currency' => 'eur',
                // In the latest version of the API, specifying the `automatic_payment_methods` parameter is optional
                // because Stripe enables its functionality by default.
                'automatic_payment_methods' => [
                    'enabled' => true,
                ],
            ]);

            // clientSecret for stripe.js
            $this->cart->getPaymentProvider()->setPaymentIntentSecretKey($paymentIntent->client_secret);
        } catch (\Error $e) {
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
        }

        $stripePrivateKey = $this->cart->getPaymentProvider()->getPrivateKey();
        $stripeSDK = new \Stripe\StripeClient($stripePrivateKey);

        try {            
            // default min value for {amount} is 500 cents
            $amount = $this->cart->getCart()['cart']['cart_price_total'] * 100  <= 0 ? 500 : $this->cart->getCart()['cart']['cart_price_total'] * 100;

            // Create a PaymentIntent with amount and currency
            $paymentIntent = $stripeSDK->paymentIntents->create([
                'amount' => (int) $amount,
                'currency' => 'eur',
                // In the latest version of the API, specifying the `automatic_payment_methods` parameter is optional because Stripe enables its functionality by default.
                'automatic_payment_methods' => [
                    'enabled' => true,
                ],
            ]);
            
            $this->cart->getPaymentProvider()->setPaymentIntentSecretKey($paymentIntent->client_secret); // clientSecret for stripe.js
        } catch (\Error $e) {
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
        }
        
        return new ProductView('checkout', [
            'cartObj' => $this->cart
        ]);
    }

    public function paymentCompleted()
    {
        $this->cart->paymentCompleted();
    }
}
