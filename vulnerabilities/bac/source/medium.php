<?php
if (isset($_GET['action'], $_GET['user_id'])) {
    $id = filter_var($_GET['user_id'], FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
    $stmt = $db->prepare('SELECT user_id FROM users WHERE user = ? LIMIT 1');
    $stmt->execute([dvwaCurrentUser()]);
    $current = $stmt->fetchColumn();
    // The profile feature is self-service, including for admin accounts.
    if ($id === false || $current === false || $id !== (int)$current) {
        $html .= '<p>Access denied. You can only view your own profile.</p>';
    } else {
        $stmt = $db->prepare('SELECT user_id, first_name, last_name, avatar FROM users WHERE user_id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $e = static function ($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); };
            $html .= '<div class="profile-info"><h3>User Profile</h3><p>User ID: ' . $e($row['user_id']) . '</p><p>Name: ' . $e($row['first_name']) . ' ' . $e($row['last_name']) . '</p><p>Avatar: ' . $e($row['avatar']) . '</p></div>';
        }
    }
    $log = $db->prepare('INSERT INTO bac_log (user_id, target_id, ip_address, action) VALUES (?, ?, ?, ?)');
    $log->execute([$current ?: null, $id ?: null, $_SERVER['REMOTE_ADDR'] ?? '', isset($row) && $row ? 'profile_access' : 'unauthorized_access']);
}
