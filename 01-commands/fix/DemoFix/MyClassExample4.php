<?php
namespace MyNamespace;

interface IList
{
    public function getCount(): int;
    public function setCount(int $value): void;
    public function counter(): void;
}

interface ICounter
{
    public function getCount(): float;
    public function setCount(float $value): void;
}

interface IListCounter extends IList, ICounter
{
}

class MyClass
{
    public function test(IListCounter $x): void
    {
        $x->setCount(1);
    }

    public static function main(): void
    {
    }
}
