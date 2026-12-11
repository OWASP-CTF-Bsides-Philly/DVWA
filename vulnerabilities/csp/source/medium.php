<?php
header("Content-Security-Policy: script-src 'self'; object-src 'none'; base-uri 'none'");
if (is_string($_POST['include'] ?? null)) $page['body'] .= '<pre>' . htmlspecialchars($_POST['include'], ENT_QUOTES, 'UTF-8') . '</pre>';
$page['body'] .= '<form method="POST"><p>Enter text to preview safely:</p><input name="include" id="include"><input type="submit" value="Include"></form>';
?>
