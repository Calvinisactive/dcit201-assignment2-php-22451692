//Calvin Tetteh Quarshie 
// 22451692
//Question 4: Abstraction

<?php

require_once "CsvExporter.php";
require_once "MarkdownExporter.php";

function saveReport(
Exportable $e,
array $rows,
string $basename
): string {

$outputFolder = __DIR__ . "/output";

if (!is_dir($outputFolder)) {
mkdir($outputFolder, 0777, true);
}

$filePath = $outputFolder . "/" .
$basename . "." . $e->getFileExtension();

file_put_contents($filePath, $e->export($rows));

return $filePath;
}

echo "STUDENT SCORE REPORTS\n";
echo "=====================\n\n";

$students = [
[
"Student ID" => "12345678",
"Name" => "Kwame Mensah",
"Course" => "DCIT 201",
"Score" => 85
],
[
"Student ID" => "12345679",
"Name" => "Ama Serwaa",
"Course" => "DCIT 202",
"Score" => 78
],
[
"Student ID" => "12345680",
"Name" => "Kofi Asante",
"Course" => "MATH 101",
"Score" => 92
]
];

$date = date("Y-m-d");

$csvExporter = new CsvExporter(
"Student Score Report",
$date
);

$markdownExporter = new MarkdownExporter(
"Student Score Report",
$date
);

echo "CSV REPORT\n";
echo "----------\n";

echo $csvExporter->export($students);

echo "\nMARKDOWN REPORT\n";
echo "---------------\n";

echo $markdownExporter->export($students);

echo "\nSAVING REPORTS\n";

$csvFile = saveReport(
$csvExporter,
$students,
"student_scores"
);

$markdownFile = saveReport(
$markdownExporter,
$students,
"student_scores"
);

echo "CSV saved to: " . $csvFile . "\n";
echo "Markdown saved to: " . $markdownFile . "\n";

// Test that the abstract class cannot be instantiated
echo "\nTESTING ABSTRACT CLASS\n";

$reportExporterClass = new ReflectionClass(ReportExporter::class);

if (!$reportExporterClass->isInstantiable()) {
echo "ReportExporter cannot be instantiated because it is abstract.\n";
}