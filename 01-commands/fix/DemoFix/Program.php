<?php
require_once 'MyClassExemple5.php';

use DemoFix\MyClassExemple5;

echo "Hello, World!\n";

// Run 10 tasks with a maximum of 2 concurrent tasks
MyClassExemple5::run(2, 10);
