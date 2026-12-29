<?php
// Name: Ntremah Prince Obeng
// Student ID: 22480146
// Question: 4-Abstraction

declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $header = "# " . $this->title . PHP_EOL . PHP_EOL;
        $header .= "| " . implode(" | ", $columns) . " |" . PHP_EOL;
        $header .= "| " . implode(" | ", array_fill(0, count($columns), "---")) . " |";

        return $header;
    }

    protected function formatRow(array $row): string
    {
        $values = array_map(
            static fn ($value): string => str_replace("|", "\\|", (string) $value),
            array_values($row)
        );

        return "| " . implode(" | ", $values) . " |";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}
