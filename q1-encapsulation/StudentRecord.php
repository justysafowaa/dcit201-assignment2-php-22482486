<?php
// Name: JUSTINA SAFOWAA | ID: 22482486 | Question 1

declare(strict_types=1);

class StudentRecord
{
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $fullName
    ) {
        if (trim($studentId) === '') {
            throw new InvalidArgumentException('Student ID cannot be empty.');
        }

        if (trim($fullName) === '') {
            throw new InvalidArgumentException('Full name cannot be empty.');
        }
    }

    public function getFullName(): string
    {
        return $this->fullName;
    }

    public function addScore(float $score): void
    {
        if ($score < 0.0 || $score > 100.0) {
            throw new InvalidArgumentException("Invalid score {$score}: must be between 0 and 100.");
        }

        $this->scores[] = $score;
    }

    /** @return array<int, float> */
    public function getScores(): array
    {
        return $this->scores;
    }

    public function getAverage(): float
    {
        if ($this->scores === []) {
            return 0.0;
        }

        return array_sum($this->scores) / count($this->scores);
    }

    public function getLetterGrade(): string
    {
        $avg = $this->getAverage();

        if ($avg >= 80.0) {
            return 'A';
        }
        if ($avg >= 70.0) {
            return 'B';
        }
        if ($avg >= 60.0) {
            return 'C';
        }
        if ($avg >= 50.0) {
            return 'D';
        }

        return 'F';
    }
}