<?php

$html = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
	// 160 bits from the CSPRNG, so IDs can't be predicted from earlier ones
	$cookie_value = bin2hex(random_bytes(20));
	setcookie("dvwaSession", $cookie_value, array(
		'path'     => '/vulnerabilities/weak_id/',
		'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
		'httponly' => true,
		'samesite' => 'Strict',
	));
}

?>
