<?php

namespace App\Classes;

use Config\Payment\Interfaces\PaymentProviderInterface;
use Config\Payment\Paypal;
use Config\Payment\Stripe;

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
    public function add(string $data): void
    {
        $product = json_decode($data, true);

        if (!isset($_SESSION['cart']['items'][$product['id']])) {
            $_SESSION['cart']['items'][$product['id']] = $product;
            $_SESSION['cart']['items'][$product['id']]['quantity'] = 1;
            $_SESSION['cart']['items'][$product['id']]['product_total'] =
                (float) number_format($product['price'], 2, '.', '');

            $_SESSION['cart']['cart_quantity_total']++;
            $_SESSION['cart']['cart_price_total'] +=
                (float) number_format($product['price'], 2, '.', '');

            return;
        }

        $_SESSION['cart']['items'][$product['id']]['quantity']++;
        $_SESSION['cart']['items'][$product['id']]['product_total'] =
            (float) number_format(
                $product['price'] * $_SESSION['cart']['items'][$product['id']]['quantity'],
                2,
                '.',
                ''
            );

        $_SESSION['cart']['cart_quantity_total']++;
        $_SESSION['cart']['cart_price_total'] += (float) number_format($product['price'], 2, '.', '');
    }

    /**
     * Update cart
     * @param array<mixed> $post
     * @return array<mixed>
     */
    public function update(array $post): array
    {
        $operand = $post['operand'];
        $productId = $post['product_id'];

        if (isset($_SESSION['cart']) && !empty($_SESSION['cart']['items'])) {
            if ($operand == 'minus') {
                $_SESSION['cart']['cart_quantity_total']--;
                $_SESSION['cart']['cart_price_total'] -=
                    (float) number_format(
                        $_SESSION['cart']['items'][$productId]['price'],
                        2,
                        '.',
                        ''
                    );
                $_SESSION['cart']['items'][$productId]['quantity']--;
                $_SESSION['cart']['items'][$productId]['product_total'] -=
                    (float) number_format(
                        $_SESSION['cart']['items'][$productId]['price'],
                        2,
                        '.',
                        ''
                    );
            } elseif ($operand == 'plus') {
                $_SESSION['cart']['cart_quantity_total']++;
                $_SESSION['cart']['cart_price_total'] +=
                    (float) number_format(
                        $_SESSION['cart']['items'][$productId]['price'],
                        2,
                        '.',
                        ''
                    );
                $_SESSION['cart']['items'][$productId]['quantity']++;
                $_SESSION['cart']['items'][$productId]['product_total'] +=
                    (float) number_format(
                        $_SESSION['cart']['items'][$productId]['price'],
                        2,
                        '.',
                        ''
                    );
            }
        }
        return $_SESSION;
    }

    /**
     * Delete product from cart
     * @param array<mixed> $post
     * @return bool|string|array<mixed>
     */
    public function delete(array $post): bool|string|array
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
                (float) $_SESSION['cart']['cart_price_total'] - (
                    $_SESSION['cart']['items'][$productId]['price'] * $_SESSION['cart']['items'][$productId]['quantity']
                );

            unset($_SESSION['cart']['items'][$productId]);

            return $_SESSION;
        }
        return json_encode(['error' => 'unknown product identifier, or session cart is empty']);
    }

    /**
     * Init the cart quantity/price totals
     */
    protected function cartInit(): void
    {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart']['cart_price_total'] = 0;
            $_SESSION['cart']['cart_quantity_total'] = 0;
        }
    }

    /**
     * Cart checkout
     */
    public function setPaymentProvider(PaymentProviderInterface $provider): PaymentProviderInterface
    {
        return $this->paymentProvider = $provider;
    }

    /**
     *
     * @return Stripe|Paypal
     */
    public function cartGetPaymentProvider(): Stripe|Paypal
    {
        // var_dump($this->paymentProvider->getPaymentProvider());
        return $this->paymentProvider->getPaymentProvider();
    }

    /**
     * Get payment provider credentials
     * @return array<mixed>
     */
    public function getPaymentProviderCredentials(): array
    {
        return $this->paymentProvider->getProviderCredentials();
    }

    /**
     * Payment complete, session destroy and redirect
     */
    public function paymentCompleted(): void
    {
        session_unset();
        session_destroy();
        header('Location: index.php');
        exit();
    }

    /**
     * Get cart items
     * @return array<mixed>
     */
    public function getCart(): array
    {
        // TODO set/return $_SESSION by &reference ?
        return $_SESSION;
    }
}
