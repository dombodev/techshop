<?php

declare(strict_types=1);

namespace Config\Payment\Interfaces;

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
