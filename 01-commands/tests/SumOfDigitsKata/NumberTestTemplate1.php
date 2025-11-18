<?php
namespace SumOfDigitsKata;

use PHPUnit\Framework\TestCase;

class NumberTestTemplate1 extends TestCase
{
    public function testGiven0_ResultShouldBe0(): void
    {
        $num = 0;
        $expectedRes = 0;
        $number = new Number($num);

        $res = $number->digitalRoot();

        $this->assertEquals($expectedRes, $res);
    }

    public function testGiven10_ResultShouldBe1(): void
    {
        $num = 10;
        $expectedRes = 1;
        $number = new Number($num);

        $res = $number->digitalRoot();

        $this->assertEquals($expectedRes, $res);
    }
}
