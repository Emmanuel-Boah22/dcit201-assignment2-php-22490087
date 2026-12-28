
<?php



//Name: Emmanuel Boah 
//Student ID: 22490087
//Question: 4 - Abstraction


require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';
require_once 'saveReport.php';
require_once 'ReportExporter.php';

echo "STUDENT LAB REPORT EXPORTER \n\n";

// Create student records
$rows = [
    [
        'Student ID' => '12345678',
        'Name' => 'Emmanuel',
        'Course' => 'DCIT 201',
        'Score' => 85
    ],
    [
        'Student ID' => '12345679',
        'Name' => 'Kwame',
        'Course' => 'DCIT 201',
        'Score' => 76
    ],
    [
        'Student ID' => '12345680',
        'Name' => 'Ama',
        'Course' => 'DCIT 201',
        'Score' => 92
    ]
];

// Create CSV exporter
$csvExporter = new CsvExporter(
    "Student Lab Scores",
    date('Y-m-d')
);

// Create Markdown exporter
$markdownExporter = new MarkdownExporter(
    "Student Lab Scores",
    date('Y-m-d')
);

// Export CSV report
echo "CSV REPORT \n\n";

$csvOutput = $csvExporter->export($rows);

echo $csvOutput . "\n";

// Export Markdown report
echo "\n MARKDOWN REPORT \n\n";

$markdownOutput = $markdownExporter->export($rows);

echo $markdownOutput . "\n";

// Display file extensions
echo "\n FILE EXTENSIONS \n";

echo "CSV Extension: "
    . $csvExporter->getFileExtension() . "\n";

echo "Markdown Extension: "
    . $markdownExporter->getFileExtension() . "\n";

// Save reports
echo "\n SAVING REPORTS \n";

try {

    $csvPath = saveReport(
        $csvExporter,
        $rows,
        "student-scores"
    );

    echo "CSV saved to: " . $csvPath . "\n";

    $markdownPath = saveReport(
        $markdownExporter,
        $rows,
        "student-scores"
    );

    echo "Markdown saved to: " . $markdownPath . "\n";

} catch (RuntimeException $e) {

    echo "Error: " . $e->getMessage() . "\n";
}

// Test abstract class
echo "\n ABSTRACT CLASS TEST \n";

try {

    $report = new ReportExporter(
        "Test Report",
        date('Y-m-d')
    );

} catch (Error $e) {

    echo "Error: Cannot instantiate abstract class ReportExporter.\n";
}


