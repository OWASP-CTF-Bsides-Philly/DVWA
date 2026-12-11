<?php
$file = $_GET['page'] ?? 'include.php';
if (!in_array($file, ['include.php', 'file1.php', 'file2.php', 'file3.php'], true)) {
    http_response_code(400);
    exit('Invalid page');
}
$file = dirname(__DIR__) . DIRECTORY_SEPARATOR . $file;
?>
