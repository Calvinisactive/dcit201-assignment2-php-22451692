//Calvin Tetteh Quarshie 
// 22451692
//Question 4: Abstraction

<?php

require_once "ReportExporter.php";

class MarkdownExporter extends ReportExporter
{
protected function formatHeader(array $columns): string
{
$output = "# " . $this->title . "\n\n";

$output .= "| " . implode(" | ", $columns) . " |\n";

$output .= "| " .
implode(" | ", array_fill(0, count($columns), "---")) .
" |\n";

return $output;
}

protected function formatRow(array $row): string
{
$values = array_map(
fn($value) => str_replace("|", "\\|", (string)$value),
array_values($row)
);

return "| " . implode(" | ", $values) . " |\n";
}

protected function formatFooter(int $count): string
{
return "\n**Records: " . $count . "**\n\n" .
"*" . $this->stamp($this->date) . "*\n";
}

public function getFileExtension(): string
{
return "md";
}
}