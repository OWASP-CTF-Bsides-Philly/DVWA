<?php
$target = $_GET['redirect'] ?? '';
if (!in_array($target, ['info.php?id=1', 'info.php?id=2'], true)) {
    http_response_code(400);
    exit('Invalid redirect target');
}
header('Location: ' . $target);
exit;
