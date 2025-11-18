<?php
namespace MyNamespace;

class MyTest
{
}

class MyClassExample3
{
    // PHP doesn't support object instances as constants
    // Using static property instead
    private static MyTest $test;
    
    public static function initTest(): void
    {
        self::$test = new MyTest();
    }
}
