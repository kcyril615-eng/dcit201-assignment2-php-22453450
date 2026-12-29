<?php
// Name: Cyr Xornam Awayiga
// Student ID: 22453450
// Question: Q1 - Encapsulation
declare(strict_types=1);

final class StudentRecord
{
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        if (!preg_match('/^\d{8}$/', $studentId)) {
            throw new InvalidArgumentException('Student ID must be exactly 8 digits.');
        }

        $this->setName($this->name);
    }

    public function setName(string $name): void
    {
        $trimmedName = trim($name);
        if ($trimmedName === '') {
            throw new InvalidArgumentException('Name cannot be empty.');
        }
        $this->name = $trimmedName;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        if (!preg_match('/^[A-Z]{4} \d{3}$/', $courseCode)) {
            return false;
        }
        if ($score < 0 || $score > 100) {
            return false;
        }
        if (array_key_exists($courseCode, $this->scores)) {
            return false;
        }

        $this->scores[$courseCode] = $score;
        return true;
    }

    public function getScore(string $courseCode): ?float
    {
        return $this->scores[$courseCode] ?? null;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        if ($this->scores === []) {
            return 0.0;
        }

        return round(array_sum($this->scores) / count($this->scores), 2);
    }

    public function getGrade(string $courseCode): string
    {
        $score = $this->getScore($courseCode);
        if ($score === null) {
            return 'N/A';
        }

        return match (true) {
            $score >= 80 && $score <= 100 => 'A',
            $score >= 75 && $score < 80 => 'B+',
            $score >= 70 && $score < 75 => 'B',
            $score >= 65 && $score < 70 => 'C+',
            $score >= 60 && $score < 65 => 'C',
            $score >= 55 && $score < 60 => 'D+',
            $score >= 50 && $score < 55 => 'D',
            $score >= 45 && $score < 50 => 'E',
            default => 'F',
        };
    }
}

$record = new StudentRecord('22453450', '  Cyr Xornam Awayiga  ');
echo 'Student: ' . $record->getName() . ' (' . $record->studentId . ')' . PHP_EOL;

echo 'DCIT 201: ' . ($record->addScore('DCIT 201', 82.5) ? 'added' : 'rejected') . PHP_EOL;
echo 'MATH 101: ' . ($record->addScore('MATH 101', 76.0) ? 'added' : 'rejected') . PHP_EOL;
echo 'Above 100: ' . ($record->addScore('STAT 101', 101.0) ? 'added' : 'rejected') . PHP_EOL;
echo 'Duplicate: ' . ($record->addScore('DCIT 201', 90.0) ? 'added' : 'rejected') . PHP_EOL;
echo 'Bad format: ' . ($record->addScore('Dcit 201', 88.0) ? 'added' : 'rejected') . PHP_EOL;
echo 'Average: ' . number_format($record->getAverage(), 2) . PHP_EOL;
echo 'DCIT 201 grade: ' . $record->getGrade('DCIT 201') . PHP_EOL;
echo 'MATH 101 grade: ' . $record->getGrade('MATH 101') . PHP_EOL;
echo 'STAT 101 grade: ' . $record->getGrade('STAT 101') . PHP_EOL;

try {
    $record->setName('   ');
} catch (InvalidArgumentException $exception) {
    echo 'Empty name rejected: ' . $exception->getMessage() . PHP_EOL;
}

try {
    echo $record->scores;
} catch (Error $exception) {
    echo 'Private scores rejected: ' . $exception->getMessage() . PHP_EOL;
}

try {
    $record->studentId = '99999999';
} catch (Error $exception) {
    echo 'Student ID change rejected: ' . $exception->getMessage() . PHP_EOL;
}
