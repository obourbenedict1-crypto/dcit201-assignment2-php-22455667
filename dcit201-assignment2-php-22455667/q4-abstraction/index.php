<?php
// Name: [Your Full Name] | Student ID: 22455667 | Question 4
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
        return "Generated on {$date}";
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(protected string $title, protected string $date) {}

    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Records: {$count}\n" . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        if ($rows === []) {
            return $this->formatFooter(0);
        }

        $columns = array_keys($rows[0]);
        $output = $this->formatHeader($columns) . "\n";

        foreach ($rows as $row) {
            $output .= $this->formatRow($row) . "\n";
        }

        return $output . $this->formatFooter(count($rows));
    }
}

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(",", $columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(",", array_map(
            fn($value) => '"' . str_replace('"', '""', (string)$value) . '"',
            array_values($row)
        ));
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $header = "# {$this->title}\n\n";
        $header .= "| " . implode(" | ", $columns) . " |\n";
        $header .= "| " . implode(" | ", array_fill(0, count($columns), "---")) . " |";
        return $header;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", array_map(
            fn($value) => str_replace("|", "\\|", (string)$value),
            array_values($row)
        )) . " |";
    }

    public function getFileExtension(): string
    {
        return "md";
    }

    protected function formatFooter(int $count): string
    {
        return "\n\n" . parent::formatFooter($count);
    }
}

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $outputDir = __DIR__ . "/output";
    if (!is_dir($outputDir) && !mkdir($outputDir, 0777, true) && !is_dir($outputDir)) {
        throw new RuntimeException("Could not create output directory.");
    }

    $path = $outputDir . "/" . $basename . "." . $e->getFileExtension();
    if (file_put_contents($path, $e->export($rows)) === false) {
        throw new RuntimeException("Could not save report.");
    }
    return $path;
}

$rows = [
    ["Student" => "Ama", "DCIT 201" => 85, "DCIT 202" => 78],
    ["Student" => "Kojo", "DCIT 201" => 72, "DCIT 202" => 90],
    ["Student" => "Esi", "DCIT 201" => 66, "DCIT 202" => 81],
];

$csv = new CsvExporter("Student Lab Scores", "2026-12-28");
$markdown = new MarkdownExporter("Student Lab Scores", "2026-12-28");

echo "CSV REPORT\n" . $csv->export($rows) . "\n\n";
echo "MARKDOWN REPORT\n" . $markdown->export($rows) . "\n\n";
echo "Saved CSV: " . saveReport($csv, $rows, "student-scores") . "\n";
echo "Saved Markdown: " . saveReport($markdown, $rows, "student-scores") . "\n";

try {
    new ReportExporter("Test", "2026-12-28");
} catch (Error $e) {
    echo "Abstract class cannot be instantiated: {$e->getMessage()}\n";
}
