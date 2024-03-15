<?php

namespace App\Classes;

use Config\Payment\Interfaces\PaymentProviderInterface;

class Cart
{
    private PaymentProviderInterface $paymentProvider;

    public function __construct()
    {
        $this->cartInit();
    }

    /**
     * Add product to the SESSION cart
     * @param string $data
     */
    public function add(string $data)
    {
        $product = json_decode($data, true);

        if (!isset($_SESSION['cart']['items'][$product['id']])) {
            $_SESSION['cart']['items'][$product['id']] = $product;
            $_SESSION['cart']['items'][$product['id']]['quantity'] = 1;
            $_SESSION['cart']['items'][$product['id']]['product_total'] = number_format($product['price'], 2, '.', '');

            $_SESSION['cart']['cart_quantity_total']++;
            $_SESSION['cart']['cart_price_total'] += number_format($product['price'], 2, '.', '');

            return;
        }

        $_SESSION['cart']['items'][$product['id']]['quantity']++;
        $_SESSION['cart']['items'][$product['id']]['product_total'] = number_format(
            $product['price'] * $_SESSION['cart']['items'][$product['id']]['quantity'],
            2,
            '.',
            ''
        );

        $_SESSION['cart']['cart_quantity_total']++;
        $_SESSION['cart']['cart_price_total'] += number_format($product['price'], 2, '.', '');
    }

    public function update($post)
    {
        $operand = $post['operand'];
        $productId = $post['product_id'];

        if (isset($_SESSION['cart']) && !empty($_SESSION['cart']['items'])) {
            if ($operand == 'minus') {
                $_SESSION['cart']['cart_quantity_total']--;
                $_SESSION['cart']['cart_price_total'] -= number_format(
                    $_SESSION['cart']['items'][$productId]['price'],
                    2,
                    '.',
                    ''
                );
                $_SESSION['cart']['items'][$productId]['quantity']--;
                $_SESSION['cart']['items'][$productId]['product_total'] -= number_format(
                    $_SESSION['cart']['items'][$productId]['price'],
                    2,
                    '.',
                    ''
                );
            } elseif ($operand == 'plus') {
                $_SESSION['cart']['cart_quantity_total']++;
                $_SESSION['cart']['cart_price_total'] += number_format(
                    $_SESSION['cart']['items'][$productId]['price'],
                    2,
                    '.',
                    ''
                );
                $_SESSION['cart']['items'][$productId]['quantity']++;
                $_SESSION['cart']['items'][$productId]['product_total'] += number_format(
                    $_SESSION['cart']['items'][$productId]['price'],
                    2,
                    '.',
                    ''
                );
            }
            return $_SESSION;
        }
    }

    public function delete($post)
    {
        $productId = $post['product_id'];

        if (
            isset($_SESSION['cart']) &&
            !empty($_SESSION['cart']['items']) &&
            array_key_exists($productId, $_SESSION['cart']['items'])
        ) {
            $_SESSION['cart']['cart_quantity_total'] =
                $_SESSION['cart']['cart_quantity_total'] - $_SESSION['cart']['items'][$productId]['quantity'];

            $_SESSION['cart']['cart_price_total'] =
                $_SESSION['cart']['cart_price_total'] - (
                    $_SESSION['cart']['items'][$productId]['price'] * $_SESSION['cart']['items'][$productId]['quantity']
                );

            unset($_SESSION['cart']['items'][$productId]);

            return $_SESSION;
        }
        return json_encode(['error' => 'unknown product identifier']);
    }

    /**
     * Init the cart quantity/price totals
     */
    protected function cartInit()
    {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart']['cart_price_total'] = 0;
            $_SESSION['cart']['cart_quantity_total'] = 0;
        }
    }

    /**
     * Cart checkout
     */
    public function setPaymentProvider(PaymentProviderInterface $provider)
    {
        $this->paymentProvider = $provider;
    }
    
    public function getPaymentProvider()
    {
        return $this->paymentProvider->getPaymentProvider();
    }

    public function getPaymentProvider()
    {
        return $this->paymentProvider->getPaymentProvider();
    }

    /**
     * Get payment provider credentials
     */
    public function getPaymentProviderCredentials()
    {
        return $this->paymentProvider->getProviderCredentials();
    }

    /**
     * Payment complete, session destroy and redirect
     */
    public function paymentCompleted()
    {
        session_unset();
        session_destroy();
        header('Location: index.php');
        exit();
    }

    /**
     * Get cart items
     */
    public function getCart()
    {
        // TODO set/return $_SESSION by &reference ?
        return $_SESSION;
    }
}
