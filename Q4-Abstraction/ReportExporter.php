//Calvin Tetteh Quarshie 
// 22451692
//Question 4: Abstraction

<?php

require_once "Exportable.php";
require_once "Timestampable.php";

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    protected string $title;
    protected string $date;

    public function __construct(string $title, string $date)
    {
        $this->title = $title;
        $this->date = $date;
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    abstract protected function formatFooter(int $count): string;

    final public function export(array $rows): string
    {
        $columns = [];

        if (!empty($rows)) {
            $columns = array_keys($rows[0]);
        }

        $output = $this->formatHeader($columns);

        foreach ($rows as $row) {
            $output .= $this->formatRow($row);
        }

        $output .= $this->formatFooter(count($rows));

        return $output;
    }
}
