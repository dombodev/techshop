<?php

declare(strict_types=1);

namespace App\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;

final class ConfigurationTest extends TestCase
{
    #[DataProvider('getEnvironments')]
    #[TestDox('Test available environments array is passed')]
    public function testSetEnv(array $environments)
    {
        // Test available environments array is passed
        $this->assertIsArray($environments);

        // Test available environments array keys
        $this->assertArrayHasKey('DEV', $environments);
        $this->assertArrayHasKey('LIVE', $environments);
        $this->assertArrayHasKey('QA', $environments);
    }

    /**
     * DataProvider environments
     * @return array
     */
    public static function getEnvironments()
    {
        return [
            'environments_1' => [
                ['DEV'   => 'development', 'LIVE'  => 'production', 'QA'  => 'test']
            ]
        ];
    }
}
