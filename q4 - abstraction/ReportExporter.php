
<?php


//Name: Emmanuel Boah 
//Student ID: 22490087
//Question: 4 - Abstraction

require_once 'Exportable.php';
require_once 'Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Total records: " . $count
            . "\n" . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        // Get column names from the first row
        $columns = isset($rows[0])
            ? array_keys($rows[0])
            : [];

        // Generate report header
        $output = $this->formatHeader($columns);

        // Generate one line for each row
        foreach ($rows as $row) {
            $output .= "\n" . $this->formatRow($row);
        }

        // Add footer
        $output .= "\n" . $this->formatFooter(count($rows));

        return $output;
    }
}
