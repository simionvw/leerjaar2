<?php
//Is niet meer nodig require_once 'classes/Calculator.php';
// Roep de autoloader aan.
require __DIR__ . '/../vendor/autoload.php';
// gebruik use om een afkorting van je class te maken
use Calculator\classes\Calculator;
$calc = new Calculator();
echo $calc->add(10, 15); // 25
?>