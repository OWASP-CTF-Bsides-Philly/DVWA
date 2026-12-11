<?php
$target = $_GET['redirect'] ?? '';
$allowed = ['info.php?id=1'=>'info.php?id=1','info.php?id=2'=>'info.php?id=2','1'=>'info.php?id=1','2'=>'info.php?id=2'];
if (!is_string($target) || !isset($allowed[$target])) { http_response_code(400); exit('Unknown redirect target.'); }
header('Location: ' . $allowed[$target]);
exit;
?>
