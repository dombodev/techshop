<?php

namespace App\Payments;

use App\Payments\Interfaces\PaymentProviderInterface;

class Stripe implements PaymentProviderInterface
{
    private string $privateKey;

    private ?string $paymentIntentSecretKey;

    public function __construct()
    {
        // Keep your Stripe API key protected by including it as an environment variable
        // or in a private script that does not publicly expose the source code.
        $this->privateKey = getenv('STRIPE_PRIVATE_KEY') !== false ? getenv('STRIPE_PRIVATE_KEY') :
            $_ENV['STRIPE_PRIVATE_KEY'];
    }

    /**
     * {@inheritdoc}
     *
     * @return static
     */
    public function getProviderCredentials(): array
    {
        return [
            'privateKey' => $this->privateKey
        ];
    }

    /**
     * {@inheritdoc}
     *
     * @return static
     */
    public function getPaymentProvider(): self
    {
        return $this;
    }

    public function setPaymentIntentSecretKey(?string $secretKey): void
    {
        $this->paymentIntentSecretKey = $secretKey;
    }

    public function getPaymentIntentSecretKey(): ?string
    {
        return $this->paymentIntentSecretKey;
    }
}
