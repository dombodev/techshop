<?php

declare(strict_types=1);

namespace App\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use Config\Payment\Interfaces\PaymentProviderInterface;
use Config\Payment\Paypal;

final class CartTest extends TestCase
{
    private PaymentProviderInterface $paymentProvider;

    protected function setUp(): void
    {
        // Get the payment provider | list of payment providers
        $this->paymentProvider = new Paypal();
    }

    #[DataProvider('postProvider')]
    #[TestDox('Test post array is passed')]
    public function testUpdate(array $post)
    {
        // Check if the post array is passed
        $this->assertIsArray($post);

        // Contains the proper keys
        $this->assertArrayHasKey('operand', $post);
        $this->assertArrayHasKey('id', $post);

        // Check the post array data values
        $this->assertTrue(strlen($post['operand']) > 0 ? true : false, 'Operand should not be empty');
        $this->assertTrue(isset($post['id']) && $post['id'] > 0 ? true :
            false, 'Product ID should not be empty or negative');
    }

    #[DataProvider('postProvider')]
    #[TestDox('Test delete id is passed')]
    public function testDelete(array $post)
    {
        // Check if the post array is passed
        $this->assertIsArray($post);

        // Contains the proper keys
        $this->assertArrayHasKey('id', $post);

        // Check the post id is passed
        $this->assertTrue(isset($post['id']) && $post['id'] > 0 ? true :
            false, 'Product ID should not be empty or negative');
    }

    public function testSetPaymentProvider()
    {
        $this->assertInstanceOf(
            PaymentProviderInterface::class,
            $this->paymentProvider,
            'Payment provider should be an instance of PaymentProviderInterface'
        );
    }

    /**
     * Data provider
     * @return array
     */
    public static function postProvider()
    {
        return [
            'Data Set 1: ' => [
                ['operand' => 'plus',  'id' => 1]
            ],
            'Data Set 2: ' => [
                ['operand' => 'minus',  'id' => 3]
            ],
        ];
    }
}
