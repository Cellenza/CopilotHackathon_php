<?php
namespace SumOfDigitsKata;

use PHPUnit\Framework\TestCase;

class NumberTestTemplate2 extends TestCase
{
    /**
     * @dataProvider numberProvider
     */
    public function testDigitalRoot_ShouldReturnExpectedResult(int $num, int $expectedRes): void
    {
        $number = new Number($num);

        $res = $number->digitalRoot();

        $this->assertEquals($expectedRes, $res);
    }

    public function numberProvider(): array
    {
        return [
            [0, 0],
            [10, 1],
        ];
    }
}
