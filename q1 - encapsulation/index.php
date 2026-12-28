
<?php 

//Name:Emmanuel Boah
//Student ID: 22490087
//Question: 1 - Encapsulation



require_once 'StudentRecord.php';

echo "STUDENT ACADEMIC RECORD \n \n";

// Create student record
$record = new StudentRecord("12345678", "  Emmanuel Boah  ");

echo "Student ID: " . $record->studentId . "\n";
echo "Student Name: " . $record->getName() . "\n\n";

// Add valid scores
echo "ADDING VALID SCORES \n";

var_dump($record->addScore("DCIT 201", 85.0));
var_dump($record->addScore("STAT 111", 78.0));
var_dump($record->addScore("ECON 101", 68.0));

// Attempt invalid score
echo "\n TESTING INVALID SCORE \n";
var_dump($record->addScore("MATH 101", 105.0));

// Attempt duplicate course
echo "\n TESTING DUPLICATE COURSE \n";
var_dump($record->addScore("DCIT 201", 90.0));

// Attempt badly formatted course code
echo "\n TESTING INVALID COURSE CODE \n";
var_dump($record->addScore("DCIT201", 80.0));

// Display average
echo "\n ACADEMIC PERFORMANCE \n";

echo "Number of Courses: " . $record->getCourseCount() . "\n";
echo "Average Score: " . $record->getAverage() . "\n";

// Display grades
echo "\n COURSE GRADES \n";

echo "DCIT 201: " . $record->getGrade("DCIT 201") . "\n";
echo "STAT 111: " . $record->getGrade("STAT 111") . "\n";
echo "ECON 101: " . $record->getGrade("ECON 101") . "\n";
echo "UGRC 150: " . $record->getGrade("UGRC 150") . "\n";

// Test empty name
echo "\n TESTING EMPTY NAME \n";

try {
    $record->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

// Test accessing private scores
echo "\n TESTING PRIVATE PROPERTY \n";

try {
    var_dump($record->scores);
} catch (Error $e) {
    echo "Error: Cannot access private scores property.\n";
}

// Test changing readonly student ID
echo "\n TESTING READONLY STUDENT ID \n";

try {
    $record->studentId = "87654321";
} catch (Error $e) {
    echo "Error: Cannot change readonly student ID.\n";
}

