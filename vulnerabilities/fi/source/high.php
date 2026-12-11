<?php
$file = $_GET['page'] ?? 'include.php';
if (!is_string($file) || !in_array($file, ['include.php','file1.php','file2.php','file3.php'], true)) {
    http_response_code(400);
    exit('ERROR: File not found!');
}
$file = __DIR__ . '/../' . $file;
?>
