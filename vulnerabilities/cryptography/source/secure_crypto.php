<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
if (!isset($_SESSION['crypto_demo_key'])) $_SESSION['crypto_demo_key'] = random_bytes(32);
function demo_seal($text) {
    $iv = random_bytes(12);
    $cipher = openssl_encrypt($text, 'aes-256-gcm', $_SESSION['crypto_demo_key'], OPENSSL_RAW_DATA, $iv, $tag);
    if ($cipher === false) throw new RuntimeException('Encryption failed');
    return base64_encode($iv . $tag . $cipher);
}
function demo_open($token) {
    if (!is_string($token)) return false;
    $raw = base64_decode($token, true);
    if ($raw === false || strlen($raw) < 28) return false;
    return openssl_decrypt(substr($raw,28), 'aes-256-gcm', $_SESSION['crypto_demo_key'], OPENSSL_RAW_DATA, substr($raw,0,12), substr($raw,12,16));
}
