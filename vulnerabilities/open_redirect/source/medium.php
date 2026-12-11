<?php

if (array_key_exists ("redirect", $_GET) && $_GET['redirect'] != "") {
	// Only redirect within this site: the info page or a rooted local path.
	// The path must not start // or /\ as browsers treat those as another host.
	if (is_string ($_GET['redirect']) &&
		preg_match ('~\A(info\.php(\?id=\d+)?|/(?!/)[\w./?=&%-]*)\z~', $_GET['redirect'])) {
		header ("location: " . $_GET['redirect']);
		exit;
	} else {
		http_response_code (500);
		?>
		<p>You can only redirect to pages on this site.</p>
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
