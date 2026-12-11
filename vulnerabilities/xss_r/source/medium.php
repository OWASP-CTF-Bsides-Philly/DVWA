<?php
$name = $_GET['name'] ?? '';
if (is_string($name) && $name !== '') {
    $html .= '<pre>Hello ' . htmlspecialchars($name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</pre>';
}
?>
