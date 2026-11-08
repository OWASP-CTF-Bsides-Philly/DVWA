<?php

define('DVWA_WEB_PAGE_TO_ROOT', '../');
require_once DVWA_WEB_PAGE_TO_ROOT . 'dvwa/includes/dvwaPage.inc.php';

dvwaPageStartup(array('authenticated'));

$page = dvwaPageNewGrab();
$page['title'] = 'Source' . $page['title_separator'] . $page['title'];

if (array_key_exists("id", $_GET)) {
	$id = $_GET['id'];

	$lowsrc = @file_get_contents("./{$id}/source/low.php");
	$lowsrc = str_replace(array('$html .='), array('echo'), $lowsrc);
	$lowsrc = highlight_string($lowsrc, true);

	$medsrc = @file_get_contents("./{$id}/source/medium.php");
	$medsrc = str_replace(array('$html .='), array('echo'), $medsrc);
	$medsrc = highlight_string($medsrc, true);

	$highsrc = @file_get_contents("./{$id}/source/high.php");
	$highsrc = str_replace(array('$html .='), array('echo'), $highsrc);
	$highsrc = highlight_string($highsrc, true);

	$impsrc = @file_get_contents("./{$id}/source/impossible.php");
	$impsrc = str_replace(array('$html .='), array('echo'), $impsrc);
	$impsrc = highlight_string($impsrc, true);
	$helperHtml = '';
	if ($id === 'sqli') {
		$helper = @file_get_contents(DVWA_WEB_PAGE_TO_ROOT . 'vulnerabilities/sqli/source/user_lookup.php');
		if ($helper !== false) {
			$helperHtml = "<h3>Shared SQL Injection Lookup</h3><div id=\"code\">" . highlight_string($helper, true) . "</div>";
		}
	}
	if ($id === 'sqli_blind') {
		$helper = @file_get_contents('./sqli_blind/source/user_lookup.php');
		if ($helper !== false) {
			$helperHtml = "<h3>Shared Blind SQL Injection Lookup</h3><div id=\"code\">" . highlight_string($helper, true) . "</div>";
		}
	}
	if ($id === 'upload') {
		$helper = @file_get_contents('./upload/source/image_upload.php');
		if ($helper !== false) {
			$helperHtml = "<h3>Shared File Upload Validation</h3><div id=\"code\">" . highlight_string($helper, true) . "</div>";
		}
	}
	$rendererHtml = '';
	if ($id === 'xss_s') {
		$renderer = new ReflectionFunction('dvwaGuestbook');
		$lines = file($renderer->getFileName());
		$rendererSource = implode('', array_slice($lines, $renderer->getStartLine() - 1, $renderer->getEndLine() - $renderer->getStartLine() + 1));
		$rendererHtml = "<h3>Guestbook output renderer</h3><div id=\"code\">" . highlight_string("<?php\n" . $rendererSource, true) . "</div>";
	}
	$controllerHtml = '';
	if ($id === 'xss_d') {
		$controller = @file_get_contents('./xss_d/index.php');
		$controllerHtml = "<h3>Shared DOM XSS controller</h3><div id=\"code\">" . highlight_string($controller, true) . "</div>";
	}
	if ($id === 'csrf') {
		$helper = @file_get_contents('./csrf/source/csrf_token.php');
		if ($helper !== false) {
			$helperHtml = "<h3>Shared CSRF token checks</h3><div id=\"code\">" . highlight_string($helper, true) . "</div>";
		}
	}
	if ($id === 'javascript') {
		$controller = @file_get_contents('./javascript/index.php');
		$controllerHtml = "<h3>Shared JavaScript challenge controller</h3><div id=\"code\">" . highlight_string($controller, true) . "</div>";
	}

	switch ($id) {
		case "javascript":
			$vuln = 'JavaScript';
			break;
		case "fi":
			$vuln = 'File Inclusion';
			break;
		case "brute":
			$vuln = 'Brute Force';
			break;
		case "csrf":
			$vuln = 'CSRF';
			break;
		case "exec":
			$vuln = 'Command Injection';
			break;
		case "sqli":
			$vuln = 'SQL Injection';
			break;
		case "sqli_blind":
			$vuln = 'SQL Injection (Blind)';
			break;
		case "upload":
			$vuln = 'File Upload';
			break;
		case "xss_r":
			$vuln = 'Reflected XSS';
			break;
		case "xss_s":
			$vuln = 'Stored XSS';
			break;
		case "xss_d":
			$vuln = 'DOM XSS';
			break;
		case "weak_id":
			$vuln = 'Weak Session IDs';
			break;
		case "authbypass":
			$vuln = 'Authorisation Bypass';
			break;
		case "open_redirect":
			$vuln = 'Open HTTP Redirect';
			break;
		case "bac":
			$vuln = 'Vulnerability: Broken Access Control';
			break;
		default:
			$vuln = "Unknown Vulnerability";
	}

	$page['body'] .= "
	<div class=\"body_padded\">
		<h1>{$vuln}</h1>
		<br />

		<h3>Impossible {$vuln} Source</h3>
		<table width='100%' bgcolor='white' style=\"border:2px #C0C0C0 solid\">
			<tr>
				<td><div id=\"code\">{$impsrc}</div></td>
			</tr>
		</table>
		<br />

		<h3>High {$vuln} Source</h3>
		<table width='100%' bgcolor='white' style=\"border:2px #C0C0C0 solid\">
			<tr>
				<td><div id=\"code\">{$highsrc}</div></td>
			</tr>
		</table>
		<br />

		<h3>Medium {$vuln} Source</h3>
		<table width='100%' bgcolor='white' style=\"border:2px #C0C0C0 solid\">
			<tr>
				<td><div id=\"code\">{$medsrc}</div></td>
			</tr>
		</table>
		<br />

		<h3>Low {$vuln} Source</h3>
		<table width='100%' bgcolor='white' style=\"border:2px #C0C0C0 solid\">
			<tr>
				<td><div id=\"code\">{$lowsrc}</div></td>
			</tr>
		</table>
		{$rendererHtml}
		{$controllerHtml}
		<br /> <br />
		{$helperHtml}

		<form>
			<input type=\"button\" value=\"<-- Back\" onclick=\"history.go(-1);return true;\">
		</form>

	</div>\n";
} else {
	$page['body'] = "<p>Not found</p>";
}

dvwaSourceHtmlEcho($page);

?>
