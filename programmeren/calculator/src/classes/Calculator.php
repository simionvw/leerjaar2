<?php
// Letop dat de namespace overeenkomt met de map waar klas staat en gebruik backslash \ voor submappen
// Project_calculator is gekoppeld aan src
namespace Calculator\classes; // dit moet altijd bovenaan je classbestand staan, anders werkt autoloading niet
class Calculator {
public function add($a, $b) {
return $a + $b;
}
}
