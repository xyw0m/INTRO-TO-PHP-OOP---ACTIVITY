<?php

// A class for Quadratic Equation of the form ax^2 + bx + c = 0.

class QuadraticEquation {

    // Private data fields to store the coefficients.
    private float $a;
    private float $b;
    private float $c;

    /**
     * Constructor for the QuadraticEquation class.
     * Initializes a new QuadraticEquation object with the given coefficients.
     *
     * @param float $a The coefficient 'a'.
     * @param float $b The coefficient 'b'.
     * @param float $c The coefficient 'c'.
     */

    public function __construct(float $a, float $b, float $c) {
        $this->a = $a;
        $this->b = $b;
        $this->c = $c;
    }
//getter method a
    /**
     * Gets the coefficient 'a'.
     *
     * @return float The value of coefficient 'a'.
     */
    public function getA(): float {
        return $this->a;
    }

//getter method b
    /**
     * Gets the coefficient 'b'.
     *
     * @return float The value of coefficient 'b'.
     */
    public function getB(): float {
        return $this->b;
    }

//getter method c
    /**
     * Gets the coefficient 'c'.
     *
     * @return float The value of coefficient 'c'.
     */
    public function getC(): float {
        return $this->c;
    }

    // method for getDiscriminant
    /**
     * The discriminant is b^2 - 4ac.
     *
     * @return float The discriminant value.
     */
    public function getDiscriminant(): float {
        return ($this->b * $this->b) - (4 * $this->a * $this->c);
    }

    /**
     * Calculates and returns the first root (r1) of the equation.
     * Returns null if the discriminant is negative or 'a' is zero.
     * Formula: (-b + sqrt(b^2 - 4ac)) / (2a)
     *
     * @return float|null The first root, or null if no real roots or 'a' is zero.
     */

// method for getRoot1
    public function getRoot1(): ?float {
        $discriminant = $this->getDiscriminant();

        // Check for special cases:
        if ($this->a == 0) {
            // Not a quadratic equation if 'a' is 0.
            return null;
        } elseif ($discriminant < 0) {
            // No real roots if discriminant is negative.
            return null;
        }

        return (-$this->b + sqrt($discriminant)) / (2 * $this->a);
    }

    /**
     * Calculates and returns the second root (r2) of the equation.
     * Returns null if the discriminant is negative or 'a' is zero.
     * Formula: (-b - sqrt(b^2 - 4ac)) / (2a)
     *
     * @return float|null The second root, or null if no real roots or 'a' is zero.
     */

// method for getRoot2
    public function getRoot2(): ?float {
        $discriminant = $this->getDiscriminant();

        // Check for special cases:
        if ($this->a == 0) {
            // Not a quadratic equation if 'a' is 0.
            return null;
        } elseif ($discriminant < 0) {
            // No real roots if discriminant is negative.
            return null;
        }

        return (-$this->b - sqrt($discriminant)) / (2 * $this->a);
    }
}

// Sample:

echo "--- Equation 2: x^2 - 4x + 4 = 0 ---" . PHP_EOL;
$equation2 = new QuadraticEquation(1, -4, 4);
echo "a: " . $equation2->getA() . ", b: " . $equation2->getB() . ", c: " . $equation2->getC() . PHP_EOL;
$discriminant2 = $equation2->getDiscriminant();
echo "Discriminant: " . $discriminant2 . PHP_EOL;

if ($discriminant2 >= 0 && $equation2->getA() != 0) {
    echo "Root 1: " . $equation2->getRoot1() . PHP_EOL;
    echo "Root 2: " . $equation2->getRoot2() . PHP_EOL;
} else {
    echo "No real roots or 'a' is zero." . PHP_EOL;
}
echo PHP_EOL;

?>
