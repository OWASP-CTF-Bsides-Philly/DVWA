<?php

/*
Authenticated encryption for the cryptography module.

Each purpose has its own random key which is held in the server side session and
never sent to the client, so tokens can't be read, altered or forged.
*/

function session_key ($purpose) {
	if (session_status () !== PHP_SESSION_ACTIVE) {
		session_start ();
	}
	if (!isset ($_SESSION['crypto_keys'][$purpose])) {
		$_SESSION['crypto_keys'][$purpose] = random_bytes (32);
	}
	return $_SESSION['crypto_keys'][$purpose];
}

// Returns nonce (12 bytes) + tag (16 bytes) + ciphertext
function seal ($plaintext, $purpose) {
	$nonce = random_bytes (12);
	$ciphertext = openssl_encrypt ($plaintext, 'aes-256-gcm', session_key ($purpose), OPENSSL_RAW_DATA, $nonce, $tag, $purpose);
	if ($ciphertext === false) {
		throw new Exception ("Encryption failed");
	}
	return $nonce . $tag . $ciphertext;
}

function unseal ($sealed, $purpose) {
	if (!is_string ($sealed) || strlen ($sealed) < 28) {
		throw new Exception ("Decryption failed");
	}
	$plaintext = openssl_decrypt (substr ($sealed, 28), 'aes-256-gcm', session_key ($purpose), OPENSSL_RAW_DATA, substr ($sealed, 0, 12), substr ($sealed, 12, 16), $purpose);
	if ($plaintext === false) {
		throw new Exception ("Decryption failed");
	}
	return $plaintext;
}
