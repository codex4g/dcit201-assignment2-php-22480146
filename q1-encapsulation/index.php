<?php
// Name: Ntremah Prince Obeng
// Student ID: 22480146
// Question: 1-Encapsulation

declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

echo "QUESTION 1: ENCAPSULATION\n";

try {
    $record = new StudentRecord("12345678", "  Ama Mensah  ");

    echo "Student: " . $record->getName() . PHP_EOL;

    echo "Add DCIT 201 (82): " . ($record->addScore("DCIT 201", 82.0) ? "Accepted" : "Rejected") . PHP_EOL;
    echo "Add MATH 121 (76): " . ($record->addScore("MATH 121", 76.0) ? "Accepted" : "Rejected") . PHP_EOL;
    echo "Add score 105: " . ($record->addScore("DCIT 202", 105.0) ? "Accepted" : "Rejected") . PHP_EOL;
    echo "Add duplicate DCIT 201: " . ($record->addScore("DCIT 201", 90.0) ? "Accepted" : "Rejected") . PHP_EOL;
    echo "Add badly formatted course: " . ($record->addScore("dcit201", 60.0) ? "Accepted" : "Rejected") . PHP_EOL;

    echo "Course count: " . $record->getCourseCount() . PHP_EOL;
    echo "Average: " . number_format($record->getAverage(), 2) . PHP_EOL;
    echo "DCIT 201 grade: " . $record->getGrade("DCIT 201") . PHP_EOL;
    echo "MATH 121 grade: " . $record->getGrade("MATH 121") . PHP_EOL;
    echo "Unknown course grade: " . $record->getGrade("DCIT 299") . PHP_EOL;

    try {
        $record->setName("   ");
    } catch (InvalidArgumentException $exception) {
        echo "Empty name rejected: " . $exception->getMessage() . PHP_EOL;
    }

    try {
        echo $record->scores;
    } catch (Error $error) {
        echo "Outside access to private scores rejected: " . $error->getMessage() . PHP_EOL;
    }

    try {
        $record->studentId = "87654321";
    } catch (Error $error) {
        echo "Changing readonly student ID rejected: " . $error->getMessage() . PHP_EOL;
    }
} catch (Throwable $exception) {
    echo "Unexpected error: " . $exception->getMessage() . PHP_EOL;
}
