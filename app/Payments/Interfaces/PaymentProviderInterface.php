<?php

namespace App\Payments\Interfaces;

use App\Payments\Paypal;
use App\Payments\Stripe;

interface PaymentProviderInterface
{
    /**
     * @return array<mixed>
     */
    public function getProviderCredentials(): array;

    /**
     * Get the Payment Provider
     *
     * @return Paypal|Stripe
     */
    public function getPaymentProvider(): Paypal|Stripe;
}
