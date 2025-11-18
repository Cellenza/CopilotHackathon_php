<?php
namespace MyNamespace;

abstract class MyClassExample1
{
    abstract public function f(): int;
}

abstract class MyClass2
{
    public function f(): int
    {
        return 0;
    }

    public static function main(): void
    {
    }
}
