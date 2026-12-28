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
