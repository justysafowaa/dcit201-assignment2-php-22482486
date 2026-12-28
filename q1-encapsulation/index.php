<?php
// Name: JUSTINA SAFOWAA | ID: 22482486 | Question 1

declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

$student = new StudentRecord('22482486', 'JUSTINA SAFOWAA');
$student->addScore(84.5);
$student->addScore(91.0);
$student->addScore(78.5);

echo "ID: " . $student->studentId . PHP_EOL;
echo "Name: " . $student->getFullName() . PHP_EOL;
echo "Scores: " . implode(', ', $student->getScores()) . PHP_EOL;
echo "Average: " . number_format($student->getAverage(), 2) . PHP_EOL;
echo "Grade: " . $student->getLetterGrade() . PHP_EOL;

try {
    $student->addScore(105.0);
} catch (InvalidArgumentException $e) {
    echo "Caught expected error: " . $e->getMessage() . PHP_EOL;
}

try {
    new StudentRecord('', 'Invalid Student');
} catch (InvalidArgumentException $e) {
    echo "Caught expected error: " . $e->getMessage() . PHP_EOL;
}