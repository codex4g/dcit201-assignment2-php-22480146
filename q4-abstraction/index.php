<?php
// Name: Ntremah Prince Obeng
// Student ID: 22480146
// Question: 4-Abstraction

declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';
require_once __DIR__ . '/ReportExporter.php';
require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $outputDirectory = __DIR__ . '/output';

    if (!is_dir($outputDirectory) && !mkdir($outputDirectory, 0777, true) && !is_dir($outputDirectory)) {
        throw new RuntimeException("Could not create output directory.");
    }

    $safeBasename = basename($basename);
    $filePath = $outputDirectory . '/' . $safeBasename . '.' . $e->getFileExtension();
    $content = $e->export($rows);

    if (file_put_contents($filePath, $content) === false) {
        throw new RuntimeException("Could not save report.");
    }

    return $filePath;
}

echo "QUESTION 4: ABSTRACTION\n";

$rows = [
    ["Student" => "Ama Mensah", "Student ID" => "12345678", "Score" => 82],
    ["Student" => "Kojo Asare", "Student ID" => "23456789", "Score" => 76],
    ["Student" => "Esi Boateng", "Student ID" => "34567890", "Score" => 91],
];

$date = date('Y-m-d');
$csvExporter = new CsvExporter("DCIT 201 Lab Scores", $date);
$markdownExporter = new MarkdownExporter("DCIT 201 Lab Scores", $date);

echo "\nCSV REPORT\n";
echo $csvExporter->export($rows);

echo "\nMARKDOWN REPORT\n";
echo $markdownExporter->export($rows);

echo "\nSaved CSV: " . saveReport($csvExporter, $rows, "lab-scores") . PHP_EOL;
echo "Saved Markdown: " . saveReport($markdownExporter, $rows, "lab-scores") . PHP_EOL;

try {
    $report = new ReportExporter("Test", $date);
} catch (Error $error) {
    echo "Cannot instantiate abstract ReportExporter: " . $error->getMessage() . PHP_EOL;
}
