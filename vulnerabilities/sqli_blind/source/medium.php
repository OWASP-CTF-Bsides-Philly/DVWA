<?php
$id = $_POST['id'] ?? null;
if ($id !== null) {
    $row = false;
    if (is_scalar($id) && preg_match('/^[0-9]+$/D', (string)$id)) {
        $id = (int)$id;
        if ($_DVWA['SQLI_DB'] == MYSQL) {
            $stmt = $db->prepare('SELECT first_name, last_name FROM users WHERE user_id = ? LIMIT 1');
            $stmt->bindValue(1, $id, PDO::PARAM_INT);
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            global $sqlite_db_connection;
            $stmt = $sqlite_db_connection->prepare('SELECT first_name, last_name FROM users WHERE user_id = :id LIMIT 1');
            $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
            $result = $stmt->execute();
            if ($result) { $row = $result->fetchArray(SQLITE3_ASSOC); $result->finalize(); }
        }
    }
    if ($row) $html .= '<pre>User ID exists in the database.</pre>';
    else { http_response_code(404); $html .= '<pre>User ID is MISSING from the database.</pre>'; }
}
?>
