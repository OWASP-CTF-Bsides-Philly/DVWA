<?php
$id = isset($_POST['Submit']) ? ($_POST['id'] ?? null) : null;
if ($id !== null) {
    $row = false;
    if (is_scalar($id) && preg_match('/^[0-9]+$/D', (string)$id)) {
        $id = (int)$id;
        if ($_DVWA['SQLI_DB'] == MYSQL) {
            $stmt = $db->prepare('SELECT first_name, last_name FROM users WHERE user_id = ? LIMIT 1');
            $stmt->execute([$id]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            global $sqlite_db_connection;
            $stmt = $sqlite_db_connection->prepare('SELECT first_name, last_name FROM users WHERE user_id = :id LIMIT 1');
            $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
            $result = $stmt->execute();
            if ($result) { $row = $result->fetchArray(SQLITE3_ASSOC); $result->finalize(); }
        }
    }
    if ($row) {
        $first = htmlspecialchars($row['first_name'], ENT_QUOTES, 'UTF-8');
        $last = htmlspecialchars($row['last_name'], ENT_QUOTES, 'UTF-8');
        $html .= "<pre>ID: {$id}<br />First name: {$first}<br />Surname: {$last}</pre>";
    }
}
$number_of_rows = (int)$db->query('SELECT COUNT(*) FROM users')->fetchColumn();
?>
