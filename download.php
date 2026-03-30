<?php
if (!isset($_GET['file'])) {
    die('No file specified.');
}

$file = basename($_GET['file']); // sanitize
$path = __DIR__ . "/uploads/$file";

if (!file_exists($path)) {
    die('File does not exist.');
}

header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $file . '"');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($path));

readfile($path);
exit;
?>
<?php
if (!isset($_GET['file'])) {
    die('No file specified.');
}

$file = basename($_GET['file']); // prevent path traversal
$path = __DIR__ . "/uploads/$file";

if (!file_exists($path)) {
    die('File does not exist.');
}

header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $file . '"');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($path));

readfile($path);
exit;
?>