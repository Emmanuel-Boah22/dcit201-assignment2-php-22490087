
<?php


//Name: Emmanuel Boah 
//Student ID: 22490087
//Question: 4 - Abstraction

require_once 'Exportable.php';

function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {

    // Create output directory
    $outputDirectory = __DIR__ . '/output';

    if (
        !is_dir($outputDirectory)
        && !mkdir($outputDirectory, 0777, true)
        && !is_dir($outputDirectory)
    ) {
        throw new RuntimeException(
            "Unable to create output directory."
        );
    }

    // Get the file extension
    $extension = $e->getFileExtension();

    // Build file path
    $fileName = basename($basename) . '.' . $extension;

    $fullPath = $outputDirectory . '/' . $fileName;

    // Generate report and save it
    $content = $e->export($rows);

    if (file_put_contents($fullPath, $content) === false) {
        throw new RuntimeException(
            "Unable to save report."
        );
    }

    // Return relative file path
    return 'output/' . $fileName;
}
