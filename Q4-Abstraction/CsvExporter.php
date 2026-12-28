//Calvin Tetteh Quarshie 
// 22451692
//Question 4: Abstraction

<?php

require_once "ReportExporter.php";

class CsvExporter extends ReportExporter
{
protected function formatHeader(array $columns): string
{
$header = array_map(
fn($value) => '"' . str_replace('"', '""', (string)$value) . '"',
$columns
);

return implode(",", $header) . "\n";
}

protected function formatRow(array $row): string
{
$values = array_map(
fn($value) => '"' . str_replace('"', '""', (string)$value) . '"',
array_values($row)
);

return implode(",", $values) . "\n";
}

protected function formatFooter(int $count): string
{
return "\nRecords: " . $count . "\n" .
$this->stamp($this->date) . "\n";
}

public function getFileExtension(): string
{
return "csv";
}
}