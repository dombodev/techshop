<?php

namespace Config\Payment\Interfaces;

interface PaymentProviderInterface
{
    public function getProviderCredentials();

    public function getPaymentProvider();
}
