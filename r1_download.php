<?php
// download.php?file=filename.jpg

// Directory where your downloadable files are stored
$resourceDir = 'Images/r1.jpg'; // e.g., resources/chicken-curry.jpg

// Validate 'file' parameter
if (!isset($_GET['file']) || empty($_GET['file'])) {
    die("Error: No file specified.");
}

// Sanitize the filename to prevent path traversal
$filename = basename($_GET['file']);
$filepath = $resourceDir . $filename;

// Check if file exists
if (!file_exists($filepath)) {
    die("Error: File not found.");
}

// Set headers for file download
header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($filepath));

// Read and output the file
readfile($filepath);
exit;
?>
