<?php
class StudentRecord
{
private array $scores = [];

public function __construct(
public readonly string $studentId,
private string $name
) {
if (!preg_match('/^\d{8}$/', $studentId)) {
throw new InvalidArgumentException(
"Student ID must contain exactly 8 digits."
);
}

$this->setName($name);
}
public function setName(string $name): void
{
$name = trim($name);

if ($name === '') {
throw new InvalidArgumentException(
"Name cannot be empty."
);
}

$this->name = $name;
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

if (isset($this->scores[$courseCode])) {
return false;
}

$this->scores[$courseCode] = $score;

return true;
}

public function getScore(string $courseCode): ?float
{
return $this->scores[$courseCode] ?? null;
}

