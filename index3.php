<?php

// Represents a student who can enroll and manage courses.
// Each course has a fixed fee.
class Student {
    private string $name;
    private array $enrolledCourseNames = []; // Stores just course names (strings)
    private const COURSE_FEE = 1450.0;     // Fixed fee for one course (PHP)

    // Constructor for the Student class.
    // @param string $name The name of the student.
    public function __construct(string $name) {
        $this->name = $name;
    }

    // Gets the name of the student.
    // @return string The student's name.
    public function getName(): string {
        return $this->name;
    }

    // Adds a course to the student's enrollment.
    // Each course is identified by its name.
    // @param string $courseName The name of the CS course to add.
    public function addCourse(string $courseName): void {
        if (!in_array($courseName, $this->enrolledCourseNames)) {
            $this->enrolledCourseNames[] = $courseName;
            echo "{$this->name} enrolled in: {$courseName}." . PHP_EOL;
        } else {
            echo "{$this->name} is already enrolled in '{$courseName}'." . PHP_EOL;
        }
    }

    // Removes a course from the student's enrollment by its name.
    // @param string $courseName The name of the course to remove.
    // @return bool True if the course was removed, false otherwise.
    public function removeCourse(string $courseName): bool {
        $key = array_search($courseName, $this->enrolledCourseNames);
        if ($key !== false) {
            unset($this->enrolledCourseNames[$key]);
            // Re-index the array after removing an element to keep it clean
            $this->enrolledCourseNames = array_values($this->enrolledCourseNames);
            echo "{$this->name} removed: {$courseName}." . PHP_EOL;
            return true;
        }
        echo "{$this->name} is not enrolled in '{$courseName}'." . PHP_EOL;
        return false;
    }

    // Calculates the total enrollment fee for all courses the student is enrolled in.
    // Each course costs a fixed amount (PHP 1450.0).
    // @return float The total enrollment fee.
    public function getTotalEnrollmentFee(): float {
        return count($this->enrolledCourseNames) * self::COURSE_FEE;
    }

    // Displays all courses the student is currently enrolled in.
    // This is an auxiliary function for clear output during execution.
    public function displayEnrolledCourses(): void {
        echo "--- Courses for {$this->name} ---" . PHP_EOL;
        if (empty($this->enrolledCourseNames)) {
            echo "  No courses enrolled." . PHP_EOL;
            return;
        }
        foreach ($this->enrolledCourseNames as $courseName) {
            echo "  - {$courseName} (PHP " . number_format(self::COURSE_FEE, 2) . ")" . PHP_EOL;
        }
        echo "--------------------------" . PHP_EOL;
    }
}

// SAMPLE:

echo "--- Enrollment ---" . PHP_EOL;
echo PHP_EOL;

// 1. Create a student
$student = new Student("Xymon Tapnio");
echo "Created student: {$student->getName()}" . PHP_EOL;
echo PHP_EOL;

// 2. Add courses
$student->addCourse("Data Structures and Algorithms");
$student->addCourse("Object-Oriented Programming");
$student->addCourse("Database Management Systems");
echo PHP_EOL;

// 3. Display current enrollment and calculate total fee
$student->displayEnrolledCourses();
echo "Current Total Enrollment Fee for {$student->getName()}: PHP " . number_format($student->getTotalEnrollmentFee(), 2) . PHP_EOL;
echo PHP_EOL;

// 4. Add another course
$student->addCourse("Web Development Fundamentals");
echo PHP_EOL;

// 5. Display updated enrollment and calculate total fee
$student->displayEnrolledCourses();
echo "Updated Total Enrollment Fee for {$student->getName()}: PHP " . number_format($student->getTotalEnrollmentFee(), 2) . PHP_EOL;
echo PHP_EOL;

// 6. Remove a course
$student->removeCourse("Object-Oriented Programming");
echo PHP_EOL;

// 7. Try to remove a non-existent course
$student->removeCourse("ECF 1");
echo PHP_EOL;

// 8. Display final enrollment and total fee
$student->displayEnrolledCourses();
echo "Final Total Enrollment Fee for {$student->getName()}: PHP " . number_format($student->getTotalEnrollmentFee(), 2) . PHP_EOL;
echo PHP_EOL;
?>
