<?php
namespace SumOfDigitsKata;

class Number
{
    private int $_number;
    
    public function __construct(int $number)
    {
        $this->_number = $number;
    }
    
    public function digitalRoot(): int
    {
        $result = 0;

        while ($this->_number > 0) {
            $result += $this->_number % 10;
            $this->_number = intdiv($this->_number, 10);
        }

        if ($result > 9) {
            $number = new Number($result);
            $result = $number->digitalRoot();
        }

        return $result;
    }
}
