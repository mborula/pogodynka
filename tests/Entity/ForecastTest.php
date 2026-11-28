<?php

namespace App\Tests\Entity;

use App\Entity\Forecast;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ForecastTest extends TestCase
{
    #[DataProvider('dataGetFahrenheit')]
    public function testGetFahrenheit(string $celsius, string $expectedFahrenheit): void
    {
        $forecast = new Forecast();

        $forecast->setTemperature($celsius);

        $this->assertSame($expectedFahrenheit, $forecast->getFahrenheit());
    }

    public static function dataGetFahrenheit(): array
    {
        return [
            ['0', '32'],
            ['-100', '-148'],
            ['100', '212'],
            ['20.5', '68.9'],
            ['0.5', '32.9'],
            ['-0.5', '31.1'],
            ['20', '68'],
            ['-40', '-40'],
            ['200', '392'],
            ['25', '77'],
        ];
    }

}
