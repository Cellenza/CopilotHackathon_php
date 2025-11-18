<?php
namespace DemoFix;

class MyClassExample2
{
    public int $i;
    
    public function method(): void
    {
    }
    
    public function getProp(): int
    {
        return 1;
    }

    public static function main(): void
    {
        $instance = new self();
        $instance->i = 10;
        $instance->method();
        $p = $instance->getProp();
    }
}
