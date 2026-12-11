<?php
// Select only fixed local templates; never pass request data to include.
$requested = $_GET['page'] ?? 'include.php';
switch ($requested) {
    case 'include.php': $file = __DIR__ . '/../include.php'; break;
    case 'file1.php': $file = __DIR__ . '/../file1.php'; break;
    case 'file2.php': $file = __DIR__ . '/../file2.php'; break;
    case 'file3.php': $file = __DIR__ . '/../file3.php'; break;
    default:
        $file = __DIR__ . '/../include.php';
        $page['body'] .= '<p>ERROR: File not found!</p>';
        break;
}
