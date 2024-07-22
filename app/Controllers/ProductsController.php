<?php

namespace App\Controllers;

use App\Models\Product;
use App\Views\ProductView;
use App\Classes\Database;
use App\Classes\TestDatabase;
use App\Classes\Cart;
use App\Payments\Interfaces\PaymentProviderInterface;
use App\Payments\Paypal;
use App\Payments\Stripe;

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

    public function addProduct(): bool|string
    {
        $this->cart->add($_POST['product']);

        return json_encode($_SESSION);
    }

    public function updateCart(): bool|string
    {
        return json_encode($this->cart->update($_POST));
    }

    public function deleteProduct(): bool|string
    {
        return json_encode($this->cart->delete($_POST));
    }

    public function cart(): ProductView
    {
        return new ProductView('cart');
    }

    public function paypalCheckout(): ProductView
    {
        $this->paymentProvider = new Paypal();
        $this->cart->setPaymentProvider($this->paymentProvider);

        return new ProductView('checkout', [
            'cartObj' => $this->cart
        ]);
    }

    public function stripeCheckout(): bool|string|ProductView
    {
        $this->paymentProvider = new Stripe();
        $this->cart->setPaymentProvider($this->paymentProvider);

        // $stripePrivateKey = $this->cart->getPaymentProvider()->getProviderCredentials()['privateKey'];
        $stripePrivateKey = $this->cart->cartGetPaymentProvider()->getProviderCredentials()['privateKey'];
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
            $this->cart->cartGetPaymentProvider()->setPaymentIntentSecretKey($paymentIntent->client_secret);
        } catch (\Error $e) {
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
        }

        return new ProductView('checkout', [
            'cartObj' => $this->cart
        ]);
    }

    public function paymentCompleted(): void
    {
        $this->cart->paymentCompleted();
    }
}
