<?php
// Letop dat de namespace overeenkomt met de map waar klas staat en gebruik backslash \ voor submappen
// Project_calculator is gekoppeld aan src
namespace Calculator\classes; // dit moet altijd bovenaan je classbestand staan, anders werkt autoloading niet
use Exception;
class Calculator {

public function add($a, $b) {
  return $a + $b;
}
public function subtract($a, $b) {
  return $a - $b;
}
public function multiply($a, $b) {
  return $a * $b;
}
public function divide($a, $b) {
  if ($b == 0) {
    throw new Exception("Delen door nul is niet mogelijk!");
  }
  return $a / $b;
}
}
