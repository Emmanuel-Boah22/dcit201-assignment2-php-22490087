
<?php

//Name: Emmanuel Boah 
//Student ID: 22490087
//Question: 4 - Abstraction

require_once 'ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(',', $columns);
    }

    protected function formatRow(array $row): string
    {
        $values = array_map(
            fn($value) => (string) $value,
            array_values($row)
        );

        return implode(',', $values);
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}
