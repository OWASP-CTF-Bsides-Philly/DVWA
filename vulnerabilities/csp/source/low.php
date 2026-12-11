<?php

$headerCSP = "Content-Security-Policy: script-src 'self';";

header($headerCSP);

?>
<?php
// Only scripts hosted on this site can be included
if (isset ($_POST['include']) && is_string ($_POST['include']) && preg_match ('~\A/(?!/)[\w./-]+\.js\z~', $_POST['include'])) {
$page[ 'body' ] .= "
	<script src='" . htmlspecialchars ($_POST['include'], ENT_QUOTES) . "'></script>
";
}
$page[ 'body' ] .= '
<form name="csp" method="POST">
	<p>You can include scripts hosted on this site, enter the path to include here:</p>
	<input size="50" type="text" name="include" value="" id="include" />
	<input type="submit" value="Include" />
</form>
';
