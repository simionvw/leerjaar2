<?php
// Letop dat de namespace overeenkomt met de map waar klas staat en gebruik backslash \ voor submappen
// Project_calculator is gekoppeld aan src
namespace Calculator\classes; // dit moet altijd bovenaan je classbestand staan, anders werkt autoloading niet
class Calculator {

  private function validateNumber($value): void
  {
    if (!is_int($value) && !is_float($value)) {
      throw new \InvalidArgumentException("Alleen getallen zijn toegestaan!");
    }

    if (is_float($value) && (!is_finite($value))) {
      throw new \InvalidArgumentException("Alleen geldige getallen zijn toegestaan!");
    }
  }

  private function validateNumbers($a, $b): void
  {
    $this->validateNumber($a);
    $this->validateNumber($b);
  }

  public function add($a, $b) {
    $this->validateNumbers($a, $b);
    return $a + $b;
  }
  public function subtract($a, $b) {
    $this->validateNumbers($a, $b);
    return $a - $b;
  }
  public function multiply($a, $b) {
    $this->validateNumbers($a, $b);
    return $a * $b;
  }
  public function divide($a, $b) {
    $this->validateNumbers($a, $b);
    if ($b == 0) {
      throw new \InvalidArgumentException("Delen door nul is niet mogelijk!");
    }
    return $a / $b;
  }
}
