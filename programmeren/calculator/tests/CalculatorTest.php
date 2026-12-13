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
    public function testAddTwonNegativeNumbers()
    {
        // Arrange (Voorbereiden)
        $calculator = new Calculator();
        
        // Act (Uitvoeren)
        $result = $calculator->add(-5, -3);
        
        // Assert (Controleren)
        $this->assertEquals(-8, $result, "-5 + -3 moet 8 zijn");
    }
    public function testAddTwoPositiveNumbers2()
    {
        // Arrange (Voorbereiden)
        $calculator = new Calculator();
        
        // Act (Uitvoeren)
        $result = $calculator->add(10, 5);
        
        // Assert (Controleren)
        $this->assertEquals(15, $result, "10 + 5 moet 15 zijn");
    }



        public function testSubtractTwoPositiveNumbers()
    {
        // Arrange (Voorbereiden)
        $calculator = new Calculator();
        
        // Act (Uitvoeren)
        $result = $calculator->subtract(5, 3);
        
        // Assert (Controleren)
        $this->assertEquals(2, $result, "5 - 3 moet 2 zijn");
    }
        public function testSubtractTwoNegativeNumbers()
    {
        // Arrange (Voorbereiden)
        $calculator = new Calculator();
        
        // Act (Uitvoeren)
        $result = $calculator->subtract(-5, -3);
        
        // Assert (Controleren)
        $this->assertEquals(-2, $result, "-5 - -3 moet -2 zijn");
    }
        public function testSubtractTwoPositiveNumbers2()
    {
        // Arrange (Voorbereiden)
        $calculator = new Calculator();
        
        // Act (Uitvoeren)
        $result = $calculator->subtract(10, 5);
        
        // Assert (Controleren)
        $this->assertEquals(5, $result, "10 - 5 moet 5 zijn");
    }



        public function testMultiplyTwoPositiveNumbers()
    {
        // Arrange (Voorbereiden)
        $calculator = new Calculator();
        
        // Act (Uitvoeren)
        $result = $calculator->multiply(5, 3);
        
        // Assert (Controleren)
        $this->assertEquals(15, $result, "5 * 3 moet 15 zijn");
    }
        public function testMultiplyTwoNegativeNumbers()
    {
        // Arrange (Voorbereiden)
        $calculator = new Calculator();
        
        // Act (Uitvoeren)
        $result = $calculator->multiply(-5, -3);
        
        // Assert (Controleren)
        $this->assertEquals(15, $result, "-5 * -3 moet 15 zijn");
    }
        public function testMultiplyTwoPositiveNumbers2()
    {
        // Arrange (Voorbereiden)
        $calculator = new Calculator();
        
        // Act (Uitvoeren)
        $result = $calculator->multiply(10, 5);
        
        // Assert (Controleren)
        $this->assertEquals(50, $result, "10 * 5 moet 50 zijn");
    }


    
        public function testDivideTwoPositiveNumbers()
    {
        // Arrange (Voorbereiden)
        $calculator = new Calculator();
        
        // Act (Uitvoeren)
        $result = $calculator->divide(10, 5);
        
        // Assert (Controleren)
        $this->assertEquals(2, $result, "10 / 5 moet 2 zijn");
    }
        public function testDivideTwoNegativeNumbers()
    {
        // Arrange (Voorbereiden)
        $calculator = new Calculator();
        
        // Act (Uitvoeren)
        $result = $calculator->divide(-10, -5);
        
        // Assert (Controleren)
        $this->assertEquals(2, $result, "-10 / -5 moet 2 zijn");
    }
        public function testDivideTwoPositiveNumbers2()
    {
        // Arrange (Voorbereiden)
        $calculator = new Calculator();
        
        // Act (Uitvoeren)
        $result = $calculator->divide(15, 3);
        
        // Assert (Controleren)
        $this->assertEquals(5, $result, "15 / 3 moet 5 zijn");
    }

        public function testAddRejectsTextInput()
        {
            $calculator = new Calculator();

            $this->expectException(\InvalidArgumentException::class);
            $calculator->add("test", 3);
        }

        public function testSubtractRejectsTextInput()
        {
            $calculator = new Calculator();

            $this->expectException(\InvalidArgumentException::class);
            $calculator->subtract(3, "test");
        }

        public function testMultiplyRejectsInvalidInput()
        {
            $calculator = new Calculator();

            $this->expectException(\InvalidArgumentException::class);
            $calculator->multiply([], 3);
        }

        public function testDivideRejectsTextInput()
        {
            $calculator = new Calculator();

            $this->expectException(\InvalidArgumentException::class);
            $calculator->divide(10, "test");
        }

        public function testDivideByZeroThrowsException()
        {
            $calculator = new Calculator();

            $this->expectException(\InvalidArgumentException::class);
            $this->expectExceptionMessage("Delen door nul is niet mogelijk!");
            $calculator->divide(10, 0);
        }
}
