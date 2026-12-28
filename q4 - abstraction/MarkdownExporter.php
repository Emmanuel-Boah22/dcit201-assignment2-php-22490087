
<?php


//Name: Emmanuel Boah 
//Student ID: 22490087
//Question: 4 - Abstraction

require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $header = "# " . $this->title . "\n\n";

        $header .= "| " . implode(' | ', $columns) . " |\n";

        $header .= "| " . implode(
            ' | ',
            array_fill(0, count($columns), '---')
        ) . " |";

        return $header;
    }

    protected function formatRow(array $row): string
    {
        $values = array_map(
            fn($value) => str_replace(
                '|',
                '\\|',
                (string) $value
            ),
            array_values($row)
        );

        return "| " . implode(' | ', $values) . " |";
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}
