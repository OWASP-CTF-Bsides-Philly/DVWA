<?php
if (isset($_POST['Login']) && is_string($_POST['username'] ?? null) && is_string($_POST['password'] ?? null)) {
    checkToken($_POST['user_token'] ?? '', $_SESSION['session_token'], 'index.php');
    $user = $_POST['username'];
    $db->beginTransaction();
    try {
        $q = $db->prepare('SELECT * FROM users WHERE user = ? LIMIT 1 FOR UPDATE');
        $q->execute([$user]);
        $row = $q->fetch();
        $recent = $row && strtotime($row['last_login']) > time() - 900;
        $count = $recent ? (int)$row['failed_login'] : 0;
        if ($row && $count < 3 && hash_equals($row['password'], md5($_POST['password']))) {
            $db->prepare('UPDATE users SET failed_login=0, last_login=NOW() WHERE user=?')->execute([$user]);
            $html .= '<p>Welcome to the password protected area <em>' . htmlspecialchars($user, ENT_QUOTES, 'UTF-8') . '</em></p><img src="' . htmlspecialchars($row['avatar'], ENT_QUOTES, 'UTF-8') . '" />';
        } else {
            if ($row && $count < 3) $db->prepare('UPDATE users SET failed_login=?, last_login=NOW() WHERE user=?')->execute([$count+1,$user]);
            $html .= '<pre>Username and/or password incorrect or account temporarily locked.</pre>';
        }
        $db->commit();
    } catch (Throwable $e) { $db->rollBack(); throw $e; }
}
generateSessionToken();
?>
