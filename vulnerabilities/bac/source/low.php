<?php
$stmt = $db->prepare('SELECT user_id, role FROM users WHERE user=?');
$stmt->execute([dvwaCurrentUser()]);
$current = $stmt->fetch(PDO::FETCH_ASSOC);
if (isset($_GET['action'], $_GET['user_id'])) {
    $id = filter_var($_GET['user_id'], FILTER_VALIDATE_INT);
    if (!$current || !$id || ($id !== (int)$current['user_id'] && dvwaCurrentUser() !== 'admin')) {
        $html .= '<p>Access denied. Insufficient privileges.</p>';
    } else {
        $stmt = $db->prepare('SELECT user_id, first_name, last_name, avatar FROM users WHERE user_id=?');
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $html .= '<div class="profile-info"><h3>User Profile</h3>';
            foreach ($row as $key=>$value) $html .= '<p>' . htmlspecialchars($key . ': ' . $value, ENT_QUOTES, 'UTF-8') . '</p>';
            $html .= '</div>';
        } else $html .= '<p>No user found.</p>';
    }
}
?>
