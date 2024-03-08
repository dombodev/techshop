<?php 
namespace Config\Payment;
use Config\Payment\Interfaces\PaymentProviderInterface;
// use Config\Interfaces\PaymentProviderInterface;
class Stripe implements PaymentProviderInterface
{
    public function getProviderCredentials()
    {
        return 'stripe client credentials...';
    }

}