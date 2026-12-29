<?php
// Name: Cyr Xornam Awayiga
// Student ID: 22453450
// Question: Q4 - Abstraction
declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}

trait Timestampable
{
    public function stamp(string $date): string
    {
        return 'Generated on ' . $date;
    }
}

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
        return $count . ' records | ' . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        if ($rows === []) {
            return $this->formatFooter(0);
        }

        $columns = array_keys($rows[0]);
        $output = $this->formatHeader($columns);

        foreach ($rows as $row) {
            $output .= $this->formatRow($row);
        }

        $output .= $this->formatFooter(count($rows));
        return $output;
    }
}

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(',', $columns) . PHP_EOL;
    }

    protected function formatRow(array $row): string
    {
        $values = array_map(
            static function (mixed $value): string {
                $text = (string) $value;
                if (str_contains($text, ',') || str_contains($text, '"')) {
                    return '"' . str_replace('"', '""', $text) . '"';
                }
                return $text;
            },
            array_values($row)
        );

        return implode(',', $values) . PHP_EOL;
    }

    protected function formatFooter(int $count): string
    {
        return parent::formatFooter($count) . PHP_EOL;
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $header = '# ' . $this->title . PHP_EOL . PHP_EOL;
        $header .= '| ' . implode(' | ', $columns) . ' |' . PHP_EOL;
        $header .= '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |' . PHP_EOL;
        return $header;
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', array_map(
            static fn (mixed $value): string => (string) $value,
            array_values($row)
        )) . ' |' . PHP_EOL;
    }

    protected function formatFooter(int $count): string
    {
        return PHP_EOL . parent::formatFooter($count) . PHP_EOL;
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}

function saveReport(Exportable $exporter, array $rows, string $basename): string
{
    if (!is_dir('output')) {
        mkdir('output', 0777, true);
    }

    $path = 'output/' . $basename . '.' . $exporter->getFileExtension();
    file_put_contents($path, $exporter->export($rows));
    return $path;
}

$rows = [
    ['Name' => 'Simpson', 'Student ID' => '22453451', 'Score' => 88],
    ['Name' => 'Theo', 'Student ID' => '22453452', 'Score' => 76],
    ['Name' => 'Erica', 'Student ID' => '22453453', 'Score' => 69],
];

$csv = new CsvExporter('Lab Scores', '2026-12-29');
$markdown = new MarkdownExporter('Lab Scores', '2026-12-29');

echo "--- CSV ---" . PHP_EOL . $csv->export($rows);
echo "--- Markdown ---" . PHP_EOL . $markdown->export($rows);

echo 'Saved: ' . saveReport($csv, $rows, 'lab-scores') . PHP_EOL;
echo 'Saved: ' . saveReport($markdown, $rows, 'lab-scores') . PHP_EOL;

try {
    new ReportExporter('Test', '2026-12-29');
} catch (Error $exception) {
    echo 'Abstract ReportExporter rejected: ' . $exception->getMessage() . PHP_EOL;
}
