<?php
// Open redirect remediation: only same-origin, local page references are honoured.
// Anything with a scheme, host, "//" prefix, backslash, encoding or control
// character is refused, so a request can never send the browser off-site.
function dvwa_local_redirect_target($value) {
    if (!is_string($value) || $value === '' || strlen($value) > 256) {
        return null;
    }
    // Numeric shortcuts for the two quotes.
    if ($value === '1' || $value === '2') {
        return 'info.php?id=' . $value;
    }
    // Relative or absolute-path reference to a local .php page or directory,
    // with an optional plain query string (letters, digits, "_", "-", "=", "&").
    $local = '~^(?:/|(?:\.{1,2}/)*)(?:[A-Za-z0-9_-]+/)*(?:[A-Za-z0-9_-]+\.php)?(?:\?[A-Za-z0-9_=&-]*)?$~D';
    if (preg_match($local, $value) !== 1) {
        return null;
    }
    return $value;
}

$redirect_to = dvwa_local_redirect_target($_GET['redirect'] ?? null);
if ($redirect_to !== null) {
    header('Location: ' . $redirect_to, true, 302);
    exit;
}

http_response_code(400);
header('Content-Type: text/html; charset=utf-8');
echo '<p>Invalid or missing redirect target.</p>';
exit;
