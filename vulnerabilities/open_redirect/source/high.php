<?php
// Map only known quote destinations; never reflect a request into Location.
$target = $_GET['redirect'] ?? null;
$destinations = [
    '1' => 'info.php?id=1',
    '2' => 'info.php?id=2',
    'info.php?id=1' => 'info.php?id=1',
    'info.php?id=2' => 'info.php?id=2',
];
if (is_string($target) && isset($destinations[$target])) {
    // Use the actual local endpoint path, including any deployment prefix.
    $directory = dirname($_SERVER['SCRIPT_NAME']);
    if (!preg_match("~^/(?:[A-Za-z0-9_.-]+/)*[A-Za-z0-9_.-]+$~D", $directory)) {
        http_response_code(500);
        exit;
    }
    header('Location: ' . $directory . '/' . $destinations[$target], true, 302);
    exit;
}
// Preserve the original challenge's error status for rejected destinations.
http_response_code(500);
echo '<p>Invalid redirect target.</p>';
exit;
