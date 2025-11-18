<?php
require_once 'SearchInDictionary.php';
require_once 'Blacklist.php';

use ComplexMethod\SearchInDictionary;

$reverseDictionary = new SearchInDictionary();

$dimensions = [
    "1.0.5.6" => 5,
    "12.4.5.6" => 12,
];

$result = $reverseDictionary->execute($dimensions, 12);
echo $result ? "true" : "false";
echo "\n";
