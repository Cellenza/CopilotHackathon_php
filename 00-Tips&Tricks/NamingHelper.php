<?php

namespace SumOfDigitsKata;

class Number
{
    private int $number;
    
    public function __construct(int $number)
    {
        $this->number = $number;
    }
    
    public function method1(): int
    {
        $result = 0;

        while ($this->number > 0)
        {
            $result += $this->number % 10;
            $this->number = intdiv($this->number, 10);
        }

        if ($result > 9)
        {
            $numberObj = new Number($result);
            $result = $numberObj->method1();
        }

        return $result;
    }
}
