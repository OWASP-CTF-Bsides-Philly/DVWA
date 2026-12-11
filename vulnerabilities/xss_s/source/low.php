<?php
if (isset($_POST['btnSign'])) {
    checkToken($_POST['user_token'] ?? '', $_SESSION['session_token'], 'index.php');
    if (is_string($_POST['mtxMessage'] ?? null) && is_string($_POST['txtName'] ?? null)) {
        $db->prepare('INSERT INTO guestbook (comment,name) VALUES (?,?)')->execute([trim($_POST['mtxMessage']),trim($_POST['txtName'])]);
    }
}
generateSessionToken();
?>
