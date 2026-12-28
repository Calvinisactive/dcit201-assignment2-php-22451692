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

