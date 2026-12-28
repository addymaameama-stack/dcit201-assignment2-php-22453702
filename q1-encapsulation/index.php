<?php
// Name: Addy Maame Ama Boakyewaa
// ID: 22453702
// Question 1
declare(strict_types=1);


require_once 'StudentRecord.php';

$record = new StudentRecord("22453702", "  Addy Maame Ama Boakyewaa  ");

echo "Name: " . $record->getName() . "\n";
echo "Student ID: " . $record->studentId . "\n";
echo "Average: " . $record->getAverage() . "\n\n";

echo "Adding valid scores\n";
var_dump($record->addScore("DCIT 201", 85));
var_dump($record->addScore("MATH 126", 72.5));
var_dump($record->addScore("UGRC 110", 64));

echo "\nAdding invalid scores\n";
echo "105: ";
var_dump($record->addScore("DCIT 203", 105));
echo "Duplicate: ";
var_dump($record->addScore("DCIT 201", 90));
echo "Bad code: ";
var_dump($record->addScore("dcit201", 60));

echo "\nResults\n";
echo "DCIT 201 score: " . $record->getScore("DCIT 201") . "\n";
echo "Courses: " . $record->getCourseCount() . "\n";
echo "Average: " . $record->getAverage() . "\n";
echo "DCIT 201 grade: " . $record->getGrade("DCIT 201") . "\n";
echo "MATH 126 grade: " . $record->getGrade("MATH 126") . "\n";
echo "UGRC 110 grade: " . $record->getGrade("UGRC 110") . "\n";
echo "DCIT 205 grade: " . $record->getGrade("DCIT 205") . "\n";

echo "\nTesting errors\n";

try {
    $record->setName("   ");
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . "\n";
}

try {
    print_r($record->scores);
} catch (Error $e) {
    echo $e->getMessage() . "\n";
}

try {
    $record->studentId = "11111111";
} catch (Error $e) {
    echo $e->getMessage() . "\n";
}
