<?php

namespace App\Payments\Interfaces;

interface PaymentProviderInterface
{
    /**
     * @return array<mixed>
     */
    public function getProviderCredentials(): array;

    /**
     * Get the Payment Provider
     *
     * @return static
     */
    public function getPaymentProvider(): self;
}
