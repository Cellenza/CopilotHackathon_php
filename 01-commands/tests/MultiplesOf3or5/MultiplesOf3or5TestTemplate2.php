<?php
namespace MultiplesOf3or5;

use PHPUnit\Framework\TestCase;

class MultiplesOf3or5TestTemplate2 extends TestCase
{
    /**
     * @dataProvider inputProvider
     */
    public function testGivenInput_ReturnExpectedSum(int $input, int $expectedSum): void
    {
        $multiplesOf3or5 = new MultiplesOf3or5($input);
        $this->assertEquals($expectedSum, $multiplesOf3or5->sum());
    }

    public function inputProvider(): array
    {
        return [
            [-1, 0],
            [0, 0],
            [4, 3],
            [10, 23],
            [20, 78],
            [200, 9168],
        ];
    }
}
