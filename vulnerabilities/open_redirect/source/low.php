<?php
// Map legacy quote links and numeric IDs to fixed destinations.
$target = $_GET['redirect'] ?? null;
if ($target === '1' || $target === 'info.php?id=1') {
    header('Location: info.php?id=1', true, 302);
    exit;
}
if ($target === '2' || $target === 'info.php?id=2') {
    header('Location: info.php?id=2', true, 302);
    exit;
}
// Invalid destinations return to the local quote selection page.
header('Location: ../', true, 302);
exit;
