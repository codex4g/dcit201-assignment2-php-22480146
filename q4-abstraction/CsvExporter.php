<?php
// Name: Ntremah Prince Obeng
// Student ID: 22480146
// Question: 4-Abstraction

declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    private function csvLine(array $values): string
    {
        $stream = fopen('php://temp', 'r+');
        if ($stream === false) {
            throw new RuntimeException("Could not create temporary CSV stream.");
        }

        fputcsv($stream, $values);
        rewind($stream);
        $line = stream_get_contents($stream);
        fclose($stream);

        return rtrim($line === false ? '' : $line, "\r\n");
    }

    protected function formatHeader(array $columns): string
    {
        return $this->csvLine($columns);
    }

    protected function formatRow(array $row): string
    {
        return $this->csvLine(array_values($row));
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}
