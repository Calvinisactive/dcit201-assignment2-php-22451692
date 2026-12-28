//Calvin Tetteh Quarshie 
// 22451692
//Question 1: Encapsulation

<?php
require_once "StudentRecord.php";

try {
echo "STUDENT ACADEMIC RECORD\n";
echo "========================\n";

$student = new StudentRecord("12345678", " Kwame Mensah ");

echo "Student ID: " . $student->studentId . "\n";
echo "Student Name: " . $student->getName() . "\n\n";

echo "ADDING SCORES\n";

var_dump($student->addScore("DCIT 201", 85));
var_dump($student->addScore("MATH 101", 76));
var_dump($student->addScore("DCIT 202", 68));

echo "\nTESTING INVALID SCORES\n";

var_dump($student->addScore("WRONG 123", 70));
var_dump($student->addScore("DCIT 201", 90));
var_dump($student->addScore("DCIT 203", 105));

echo "\nCOURSE RESULTS\n";

echo "DCIT 201 Score: " . $student->getScore("DCIT 201") . "\n";
echo "DCIT 201 Grade: " . $student->getGrade("DCIT 201") . "\n";

echo "MATH 101 Grade: " . $student->getGrade("MATH 101") . "\n";

echo "\nTOTAL COURSES: " . $student->getCourseCount() . "\n";
echo "AVERAGE: " . $student->getAverage() . "\n";

echo "\nTESTING PRIVATE SCORES\n";

try {
eval('var_dump($student->scores);');
} catch (Error $e) {
echo "Private scores cannot be accessed from outside.\n";
}

echo "\nTESTING READONLY STUDENT ID\n";

try {
eval('$student->studentId = "87654321";');
} catch (Error $e) {
echo "Student ID cannot be changed.\n";
}

echo "\nTESTING EMPTY NAME\n";

try {
$student->setName(" ");
} catch (InvalidArgumentException $e) {
echo "Empty name rejected successfully.\n";
}

} catch (InvalidArgumentException $e) {
echo "Error: " . $e->getMessage();
}