<?php
// Name: Reginald Kissiedu | Student ID: 22477281 | Question 1
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

$student = new StudentRecord("22477281", "  Reginald Kissiedu  ");
echo "ID: {$student->studentId}" . PHP_EOL;
echo "Name: {$student->getName()}" . PHP_EOL;

$attempts = [
    ["DCIT 201", 85],
    ["MATH 223", 72.5],
    ["DCIT 203", 64],
    ["STAT 111", 101],  // above 100
    ["DCIT 201", 90],   // duplicate
    ["dcit201", 50],    // badly formatted
];
foreach ($attempts as [$code, $score]) {
    $result = $student->addScore($code, $score) ? "added" : "rejected";
    echo "$code ($score): $result" . PHP_EOL;
}

echo "Courses: {$student->getCourseCount()}" . PHP_EOL;
echo "Average: {$student->getAverage()}" . PHP_EOL;
echo "DCIT 201 score: {$student->getScore('DCIT 201')}" . PHP_EOL;

foreach (["DCIT 201", "MATH 223", "DCIT 203", "UGRC 110"] as $code) {
    echo "$code grade: {$student->getGrade($code)}" . PHP_EOL;
}

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Rejected: {$e->getMessage()}" . PHP_EOL;
}

try {
    new StudentRecord("123", "Test");
} catch (InvalidArgumentException $e) {
    echo "Rejected: {$e->getMessage()}" . PHP_EOL;
}

try {
    echo count($student->scores);
} catch (Error $e) {
    echo "Error: {$e->getMessage()}" . PHP_EOL;
}

try {
    $student->studentId = "11111111";
} catch (Error $e) {
    echo "Error: {$e->getMessage()}" . PHP_EOL;
}
