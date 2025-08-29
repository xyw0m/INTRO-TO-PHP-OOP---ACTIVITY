<?php

// A class named Rectangle to represent a rectangle
class Rectangle {

    // The class contains: Two double data fields named width and height that specify the width and height of the rectangle. 
    private float $width;
    private float $height;

    /**
     * Constructor for the Rectangle class.
     * Creates a rectangle with the specified width and height.
     * Default values are 1.0 for both width and height if not provided.
     *
     * @param float $width  The width of the rectangle. Defaults to 1.0.
     * @param float $height The height of the rectangle. Defaults to 1.0.
     */

    // The default values are 1 for both width and height. A constructor that creates a rectangle with the specified width and height. 
    public function __construct(float $width = 1.0, float $height = 1.0) {
        $this->width = $width;
        $this->height = $height;
    }

    /**
     * Calculates and returns the area of the rectangle.
     * The area is computed as width * height.
     *
     * @return float The area of the rectangle.
     */
    
    // A method named getArea() that returns the area of this rectangle
    public function getArea(): float {
        return $this->width * $this->height;
    }

    /**
     * Calculates and returns the perimeter of the rectangle.
     * The perimeter is computed as 2 * (width + height).
     *
     * @return float The perimeter of the rectangle.
     */

    // A method named getPerimeter() that returns the perimeter. 
    public function getPerimeter(): float {
        return 2 * ($this->width + $this->height);
    }
}

// Sample:

// Create a rectangle with default dimensions (width = 1, height = 1)
$rectangle = new Rectangle(5.0, 10.0);
echo "Rectangle:" . PHP_EOL;
echo "Area: " . $rectangle->getArea() . PHP_EOL;
echo "Perimeter: " . $rectangle->getPerimeter() . PHP_EOL;
echo PHP_EOL;
?>
