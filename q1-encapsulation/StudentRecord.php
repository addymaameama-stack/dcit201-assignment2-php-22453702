<?php
// Name: Addy Maame Ama Boakyewaa
// ID: 22453702
// Question 1
declare(strict_types=1);

class StudentRecord
{
    public array $scores = [];

    public function __construct(public readonly string $studentId, private string $name)
    {
        if (strlen($studentId) != 8 || !ctype_digit($studentId)) {
            throw new InvalidArgumentException("Student ID must be exactly 8 digits");
        }
        $this->setName($name);
    }

    public function setName(string $name)
    {
        $name = trim($name);
        if ($name == "") {
            throw new InvalidArgumentException("Name cannot be empty");
        }
        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        // Course code must be like DCIT 201 - 4 letters, space, 3 numbers
        if (strlen($courseCode) != 8) {
            return false;
        }

        $letters = substr($courseCode, 0, 4);
        $space = $courseCode[4];
        $numbers = substr($courseCode, 5, 3);

        if (!ctype_alpha($letters) || $space != " " || !ctype_digit($numbers)) {
            return false;
        }

        // Score must be between 0 and 100
        if ($score < 0 || $score > 100) {
            return false;
        }

        // No duplicate course
        if (isset($this->scores[$courseCode])) {
            return false;
        }

        $this->scores[$courseCode] = $score;
        return true;
    }

    public function getScore(string $courseCode): ?float
    {
        if (isset($this->scores[$courseCode])) {
            return $this->scores[$courseCode];
        }
        return null;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        if (count($this->scores) == 0) {
            return 0;
        }
        return round(array_sum($this->scores) / count($this->scores), 2);
    }

    public function getGrade(string $courseCode): string
    {
        if (!isset($this->scores[$courseCode])) {
            return "N/A";
        }
        $score = $this->scores[$courseCode];

        if ($score >= 80) {
            return "A";
        } elseif ($score >= 75) {
            return "B+";
        } elseif ($score >= 70) {
            return "B";
        } elseif ($score >= 65) {
            return "C+";
        } elseif ($score >= 60) {
            return "C";
        } elseif ($score >= 55) {
            return "D+";
        } elseif ($score >= 50) {
            return "D";
        } elseif ($score >= 45) {
            return "E";
        } else {
            return "F";
        }
    }
}
