 <?php

// Name: Boabeng Ophelia
// Student ID: 22485603
// Question 4: Abstraction (ReportExporter)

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
        return "Total records: " . $count . " - " . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        $columns = count($rows) > 0 ? array_keys($rows[0]) : [];
        $lines = [];
        $lines[] = $this->formatHeader($columns);
        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }
        $lines[] = $this->formatFooter(count($rows));

        return implode(PHP_EOL, $lines) . PHP_EOL;
    }
}