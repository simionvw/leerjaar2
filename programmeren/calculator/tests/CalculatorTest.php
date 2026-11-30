<?php

use PHPUnit\Framework\TestCase;
use Calculator\Classes\Calculator;

/**
 * Test class voor de Calculator
 * 
 * Deze class test of alle methodes van de Calculator class
 * correct werken met verschillende soorten invoer.
 */

// Class naam moet eindigen op Test!!!
// Best practice is om de naam van de class die je test te gebruiken + Test
// In dit geval test je de Calculator class dus noem je deze class CalculatorTest
// Noem het testbestand ook hetzelfde als de class dus CalculatorTest.php

// De class moet erven van de TestCase class van PHPUnit
// Dit zorgt ervoor dat je alle functionaliteit van PHPUnit kunt gebruiken in deze class
class CalculatorTest extends TestCase
{
    /**
     * Test of de add() methode twee positieve getallen goed optelt
     */
    // Methods moeten starten met de naam test....
    public function testAddTwoPositiveNumbers()
    {
        // Arrange (Voorbereiden)
        $calculator = new Calculator();
        
        // Act (Uitvoeren)
        $result = $calculator->add(5, 3);
        
        // Assert (Controleren)
        $this->assertEquals(8, $result, "5 + 3 moet 8 zijn");
    }
    
}
