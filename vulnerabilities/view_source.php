<?php

define( 'DVWA_WEB_PAGE_TO_ROOT', '../' );
require_once DVWA_WEB_PAGE_TO_ROOT . 'dvwa/includes/dvwaPage.inc.php';

dvwaPageStartup( array( 'authenticated' ) );

$page = dvwaPageNewGrab();
$page[ 'title' ] .= 'Source' . $page[ 'title_separator' ].$page[ 'title' ];

if (array_key_exists ("id", $_GET) && array_key_exists ("security", $_GET)) {
	$id       = $_GET[ 'id' ];
	$security = $_GET[ 'security' ];


	switch ($id) {
		case "fi" :
			$vuln = 'File Inclusion';
			break;
		case "brute" :
			$vuln = 'Brute Force';
			break;
		case "csrf" :
			$vuln = 'CSRF';
			break;
		case "exec" :
			$vuln = 'Command Injection';
			break;
		case "sqli" :
			$vuln = 'SQL Injection';
			break;
		case "sqli_blind" :
			$vuln = 'SQL Injection (Blind)';
			break;
		case "upload" :
			$vuln = 'File Upload';
			break;
		case "xss_r" :
			$vuln = 'Reflected XSS';
			break;
		case "xss_s" :
			$vuln = 'Stored XSS';
			break;
		case "xss_d" :
			$vuln = 'DOM XSS';
			break;
		case "weak_id" :
			$vuln = 'Weak Session IDs';
			break;
		case "javascript" :
			$vuln = 'JavaScript';
			break;
		case "authbypass" :
			$vuln = 'Authorisation Bypass';
			break;
		case "open_redirect" :
			$vuln = 'Open HTTP Redirect';
			break;
		case "bac":
			$vuln = 'Vulnerability: Broken Access Control';
			break;
		default:
			$vuln = "Unknown Vulnerability";
	}

	$source = @file_get_contents( DVWA_WEB_PAGE_TO_ROOT . "vulnerabilities/{$id}/source/{$security}.php" );
	$source = str_replace( array( '$html .=' ), array( 'echo' ), $source );
	$helperHtml = '';
	if ($id === 'sqli' && in_array($security, array('low', 'medium', 'high'), true)) {
		$helper = @file_get_contents(DVWA_WEB_PAGE_TO_ROOT . 'vulnerabilities/sqli/source/user_lookup.php');
		if ($helper !== false) {
			$helperHtml = "<h2>vulnerabilities/sqli/source/user_lookup.php</h2><div id=\"code\">" . highlight_string($helper, true) . "</div>";
		}
	}
	if ($id === 'sqli_blind' && in_array($security, array('low', 'medium', 'high'), true)) {
		$helper = @file_get_contents(DVWA_WEB_PAGE_TO_ROOT . 'vulnerabilities/sqli_blind/source/user_lookup.php');
		if ($helper !== false) {
			$helperHtml = "<h2>vulnerabilities/sqli_blind/source/user_lookup.php</h2><div id=\"code\">" . highlight_string($helper, true) . "</div>";
		}
	}
	if ($id === 'upload' && in_array($security, array('low', 'medium', 'high'), true)) {
		$helper = @file_get_contents(DVWA_WEB_PAGE_TO_ROOT . 'vulnerabilities/upload/source/image_upload.php');
		if ($helper !== false) {
			$helperHtml = "<h2>vulnerabilities/upload/source/image_upload.php</h2><div id=\"code\">" . highlight_string($helper, true) . "</div>";
		}
	}
	$rendererHtml = '';
	if ($id === 'xss_s') {
		$renderer = new ReflectionFunction('dvwaGuestbook');
		$lines = file($renderer->getFileName());
		$rendererSource = implode('', array_slice($lines, $renderer->getStartLine() - 1, $renderer->getEndLine() - $renderer->getStartLine() + 1));
		$rendererHtml = "<h2>Guestbook output renderer</h2><div id=\"code\">" . highlight_string("<?php\n" . $rendererSource, true) . "</div>";
	}
	$controllerHtml = '';
	if ($id === 'xss_d') {
		$controller = @file_get_contents(DVWA_WEB_PAGE_TO_ROOT . 'vulnerabilities/xss_d/index.php');
		$controllerHtml = "<h2>vulnerabilities/xss_d/index.php</h2><div id=\"code\">" . highlight_string($controller, true) . "</div>";
	}
	if ($id === 'csrf') {
		$helper = @file_get_contents(DVWA_WEB_PAGE_TO_ROOT . 'vulnerabilities/csrf/source/csrf_token.php');
		if ($helper !== false) {
			$helperHtml = "<h2>vulnerabilities/csrf/source/csrf_token.php</h2><div id=\"code\">" . highlight_string($helper, true) . "</div>";
		}
	}
	if ($id === 'javascript') {
		$controller = @file_get_contents(DVWA_WEB_PAGE_TO_ROOT . 'vulnerabilities/javascript/index.php');
		$controllerHtml = "<h2>vulnerabilities/javascript/index.php</h2><div id=\"code\">" . highlight_string($controller, true) . "</div>";
	}

	$js_html = "";
	if (file_exists (DVWA_WEB_PAGE_TO_ROOT . "vulnerabilities/{$id}/source/{$security}.js")) {
		$js_source = @file_get_contents( DVWA_WEB_PAGE_TO_ROOT . "vulnerabilities/{$id}/source/{$security}.js" );
		$js_html = "
		<h2>vulnerabilities/{$id}/source/{$security}.js</h2>
		<div id=\"code\">
			<table width='100%' bgcolor='white' style=\"border:2px #C0C0C0 solid\">
				<tr>
					<td><div id=\"code\">" . highlight_string( $js_source, true ) . "</div></td>
				</tr>
			</table>
		</div>
		";
	}

	$page[ 'body' ] .= "
	<div class=\"body_padded\">
		<h1>{$vuln} Source</h1>

		<h2>vulnerabilities/{$id}/source/{$security}.php</h2>
		<div id=\"code\">
			<table width='100%' bgcolor='white' style=\"border:2px #C0C0C0 solid\">
				<tr>
					<td><div id=\"code\">" . highlight_string( $source, true ) . "</div></td>
				</tr>
			</table>
		</div>
		{$helperHtml}
		{$rendererHtml}
		{$controllerHtml}
		{$js_html}
		<br /> <br />

		<form>
			<input type=\"button\" value=\"Compare All Levels\" onclick=\"window.location.href='view_source_all.php?id=$id'\">
		</form>
	</div>\n";
} else {
	$page['body'] = "<p>Not found</p>";
}

dvwaSourceHtmlEcho( $page );

?>
