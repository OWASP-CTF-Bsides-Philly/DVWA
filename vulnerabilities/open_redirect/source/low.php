<?php

if (array_key_exists ("redirect", $_GET) && $_GET['redirect'] != "") {
	// Only the local info page, with an optional numeric quote ID, is a valid target
	if (is_string ($_GET['redirect']) && preg_match ('/\Ainfo\.php(\?id=\d+)?\z/', $_GET['redirect'])) {
		header ("location: " . $_GET['redirect']);
		exit;
	} else {
		http_response_code (500);
		?>
		<p>You can only redirect to the info page.</p>
		<?php
		exit;
	}
}

http_response_code (500);
?>
<p>Missing redirect target.</p>
<?php
exit;
?>
