<?php
namespace LeapYearsKata;

class Year
{
    private int $_year;
    
    public function __construct(int $year)
    {
        $this->_year = $year;
    }
    
    public function isLeapYear(): bool
    {
        if ($this->isYearDivisibleBy(400)) {
            return true;
        } elseif ($this->isYearDivisibleBy(4) && !$this->isYearDivisibleBy(100)) {
            return true;
        }
        
        return false;
    }

    private function isYearDivisibleBy(int $toDiviseBy): bool
    {
        return $this->_year % $toDiviseBy === 0;
    }
}
