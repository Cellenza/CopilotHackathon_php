<?php
namespace MultiplesOf3or5;

use PHPUnit\Framework\TestCase;

class MultiplesOf3or5TestTemplate1 extends TestCase
{
    public function testGivenNegativeInput_Return0(): void
    {
        $multiplesOf3or5 = new MultiplesOf3or5(-1);
        $this->assertEquals(0, $multiplesOf3or5->sum());
    }

    public function testGiven0_Return0(): void
    {
        $multiplesOf3or5 = new MultiplesOf3or5(0);
        $this->assertEquals(0, $multiplesOf3or5->sum());
    }

    public function testGiven4_Return3(): void
    {
        $multiplesOf3or5 = new MultiplesOf3or5(4);
        $this->assertEquals(3, $multiplesOf3or5->sum());
    }

    public function testGiven10_Return23(): void
    {
        $multiplesOf3or5 = new MultiplesOf3or5(10);
        $this->assertEquals(23, $multiplesOf3or5->sum());
    }

    public function testGiven20_Return78(): void
    {
        $multiplesOf3or5 = new MultiplesOf3or5(20);
        $this->assertEquals(78, $multiplesOf3or5->sum());
    }

    public function testGiven200_Return9168(): void
    {
        $multiplesOf3or5 = new MultiplesOf3or5(200);
        $this->assertEquals(9168, $multiplesOf3or5->sum());
    }
}
