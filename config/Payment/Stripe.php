<?php 
namespace Config\Payment;
use Config\Payment\Interfaces\PaymentProviderInterface;
// use Config\Interfaces\PaymentProviderInterface;
class Stripe implements PaymentProviderInterface
{
    private string $privateKey;

    private string $paymentIntentSecretKey;

    public function __construct()
    {
        // Keep your Stripe API key protected by including it as an environment variable
        // or in a private script that does not publicly expose the source code.

        // This is your test secret API key.
        $this->privateKey = 'YOUR_PRIVATE_KEY_HERE';        
    }

    public function getProviderCredentials()
    {
        return 'stripe';
    }

    public function getPaymentProvider()
    {
        return $this;
    }

    public function getPrivateKey()
    {
        return $this->privateKey;
    }

    public function setPaymentIntentSecretKey($secretKey)
    {
        $this->paymentIntentSecretKey = $secretKey;
    }

    public function getPaymentIntentSecretKey()
    {
        return $this->paymentIntentSecretKey;
    }

}