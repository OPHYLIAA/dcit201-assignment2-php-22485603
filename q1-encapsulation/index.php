<?php
declare(strict_types=1);
// Name: Boabeng Ophelia
// Student ID: 22485603
// Question 1: Encapsulation (index.php)
require_once 'StudentRecord.php';
function show(string $label, bool $result): void
{
    echo $label . "-> " . ($result ? "true" : "false") . PHP_EOL;
}
$student = new StudentRecord("22485603", "Boabeng Ophelia");
echo "Name (trimmed): [" . $student->getName() . "]" . PHP_EOL;
echo "Student ID: ". $student->studentId . PHP_EOL;
echo PHP_EOL;
show("Add DCIT 201 = 85", $student->addScore("DCIT 201", 85));
show("Add MATH 122 = 72.5", $student->addScore("MATH 122", 72.5));
show("Add STAT 111 = 61", $student->addScore("STAT 111", 61));
show("Add DCIT 102 = 47", $student->addScore("DCIT 102", 47));
show("Add DCIT 103 = 105 (above 100)", $student->addScore("DCIT 103", 105));
show("Add DCIT 103 = -5 (below 0)", $student->addScore("DCIT 103", -5));
show("Add DCIT 201 again (duplicate)", $student->addScore("DCIT 201", 90));
show("Add dcit201 (bad format)", $student->addScore("dcit201", 70));
echo PHP_EOL;
echo "Courses: " . $student->getCourseCount() . PHP_EOL;
echo "Average: " . $student->getAverage() . PHP_EOL;
echo PHP_EOL;
echo "DCIT 201 grade: " . $student->getGrade("DCIT 201") . PHP_EOL;
echo "MATH 122 grade: " . $student->getGrade("MATH 122") . PHP_EOL;
echo "STAT 111 grade: " . $student->getGrade("STAT 111") . PHP_EOL;
echo "DCIT 102 grade: " . $student->getGrade("DCIT 102") . PHP_EOL;
echo "PHYS 101 grade: " . $student->getGrade("PHYS 101") . PHP_EOL;
echo PHP_EOL;
try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Empty name rejected: " . $e->getMessage() . PHP_EOL;
}
try {
    new StudentRecord("1234", "Test");
} catch (InvalidArgumentException $e) {
    echo "Bad ID rejected: " . $e->getMessage() . PHP_EOL;
}
try {
    echo $student->scores;
} catch (Error $e) {
    echo "Cannot access scores: " . $e->getMessage() . PHP_EOL;
}
try {
    $student->studentId = "99999999";
} catch (Error $e) {
    echo "Cannot change studentId: " . $e->getMessage() . PHP_EOL;
}