<?php
if (isset($_POST['Submit'])) {
    $target = $_POST['ip'] ?? '';
    if (!is_string($target) || !filter_var($target, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
        $html .= '<pre>ERROR: Invalid IPv4 address.</pre>';
    } else {
        $command = stripos(PHP_OS, 'WIN') === 0 ? 'ping ' : 'ping -c 4 ';
        $html .= '<pre>' . htmlspecialchars((string)shell_exec($command . escapeshellarg($target)), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</pre>';
    }
}
?>
