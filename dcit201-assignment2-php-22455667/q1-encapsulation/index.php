<?php
// Name: [Your Full Name] | Student ID: 22455667 | Question 1
declare(strict_types=1);

class StudentRecord
{
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        if (!preg_match('/^\d{8}$/', $studentId)) {
            throw new InvalidArgumentException("Student ID must contain exactly 8 digits.");
        }
        $this->setName($name);
    }

    public function setName(string $name): void
    {
        $name = trim($name);
        if ($name === '') {
            throw new InvalidArgumentException("Name cannot be empty.");
        }
        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        if (!preg_match('/^[A-Z]{4} \d{3}$/', $courseCode)
            || $score < 0 || $score > 100
            || array_key_exists($courseCode, $this->scores)) {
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
            return "N/A";
        }

        return match (true) {
            $score >= 80 => "A",
            $score >= 75 => "B+",
            $score >= 70 => "B",
            $score >= 65 => "C+",
            $score >= 60 => "C",
            $score >= 55 => "D+",
            $score >= 50 => "D",
            $score >= 45 => "E",
            default => "F",
        };
    }
}

$record = new StudentRecord("12345678", "Ama Mensah");

echo "Student: {$record->getName()} ({$record->studentId})\n";
echo "Add DCIT 201 (85): " . ($record->addScore("DCIT 201", 85.0) ? "Accepted" : "Rejected") . "\n";
echo "Add DCIT 202 (76): " . ($record->addScore("DCIT 202", 76.0) ? "Accepted" : "Rejected") . "\n";
echo "Score above 100: " . ($record->addScore("DCIT 203", 105.0) ? "Accepted" : "Rejected") . "\n";
echo "Duplicate course: " . ($record->addScore("DCIT 201", 90.0) ? "Accepted" : "Rejected") . "\n";
echo "Bad course code: " . ($record->addScore("dcit201", 70.0) ? "Accepted" : "Rejected") . "\n";
echo "Average: " . number_format($record->getAverage(), 2) . "\n";
echo "DCIT 201 grade: {$record->getGrade("DCIT 201")}\n";
echo "DCIT 202 grade: {$record->getGrade("DCIT 202")}\n";
echo "Missing course grade: {$record->getGrade("DCIT 299")}\n";

try {
    $record->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Empty name rejected: {$e->getMessage()}\n";
}

try {
    echo $record->scores;
} catch (Error $e) {
    echo "Private scores blocked: " . $e->getMessage() . "\n";
}

try {
    $record->studentId = "87654321";
} catch (Error $e) {
    echo "Readonly student ID blocked: " . $e->getMessage() . "\n";
}
