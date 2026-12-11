<?php
// Only fixed, local quote destinations are permitted.
$target = $_GET['redirect'] ?? null;
if ($target === '1' || $target === 'info.php?id=1') {
    header('Location: info.php?id=1', true, 302);
    exit;
}
if ($target === '2' || $target === 'info.php?id=2') {
    header('Location: info.php?id=2', true, 302);
    exit;
}
// Reject invalid destinations without emitting any redirect header.
http_response_code(400);
echo 'Unknown redirect target.';
exit;
