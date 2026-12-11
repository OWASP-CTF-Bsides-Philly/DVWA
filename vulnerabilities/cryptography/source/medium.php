<?php
require_once __DIR__ . '/secure_crypto.php';
$sample = demo_seal(json_encode(['user'=>'soo','level'=>'user','ex'=>time()+900]));
$message = '';
if (isset($_POST['token'])) {
    $plain = demo_open($_POST['token']);
    $data = $plain === false ? null : json_decode($plain,true);
    $message = is_array($data) && ($data['ex'] ?? 0) > time() && ($data['user'] ?? '') === 'soo' && ($data['level'] ?? '') === 'user' ? 'Login successful as Soo (user).' : 'Invalid or expired token.';
}
$html = '<p>Authenticated session token:</p><form method="post"><textarea name="token" id="token">' . htmlspecialchars($sample, ENT_QUOTES, 'UTF-8') . '</textarea><input type="submit" value="Submit"></form><p>' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</p>';
?>
