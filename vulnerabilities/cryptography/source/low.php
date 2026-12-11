<?php
require_once __DIR__ . '/secure_crypto.php';
$message = is_string($_POST['message'] ?? null) ? $_POST['message'] : '';
$output = '';
if (isset($_POST['message'])) {
    $result = ($_POST['direction'] ?? '') === 'decode' ? demo_open($message) : demo_seal($message);
    $output = $result === false ? 'Invalid ciphertext' : $result;
}
$html = '<p>Encrypt or decrypt messages in your current session.</p><form method="post"><textarea name="message">' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</textarea><label><input type="radio" name="direction" value="encode" checked>Encode</label><label><input type="radio" name="direction" value="decode">Decode</label><input type="submit" value="Submit"></form><pre>' . htmlspecialchars($output, ENT_QUOTES, 'UTF-8') . '</pre>';
?>
