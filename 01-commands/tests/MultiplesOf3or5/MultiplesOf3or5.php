<?php
namespace MultiplesOf3or5;

class MultiplesOf3or5
{
    private int $_number;

    public function __construct(int $number)
    {
        $this->_number = $number;
    }

    public function sum(): int
    {
        if ($this->_number < 0) {
            return 0;
        }

        $sum = 0;

        while ($this->_number > 0) {
            $this->_number--;
            if ($this->_number % 3 === 0 || $this->_number % 5 === 0) {
                $sum += $this->_number;
            }
        }

        return $sum;
    }
}
