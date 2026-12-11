<?php

if( isset( $_POST[ 'Submit' ] ) ) {
	// Get input
	$id = $_POST[ 'id' ] ?? '';

	// User IDs are integers, reject anything else
	if( is_int( $id ) || ( is_string( $id ) && ctype_digit( $id ) ) ) {
		$id = intval( $id );

		switch ($_DVWA['SQLI_DB']) {
			case MYSQL:
				// Bind the ID so it can never alter the query
				$data = $db->prepare( 'SELECT first_name, last_name FROM users WHERE user_id = :id;' );
				$data->bindValue( ':id', $id, PDO::PARAM_INT );
				$data->execute();
				$rows = $data->fetchAll( PDO::FETCH_ASSOC );
				break;
			case SQLITE:
				global $sqlite_db_connection;

				$rows = array();
				$stmt = $sqlite_db_connection->prepare( 'SELECT first_name, last_name FROM users WHERE user_id = :id;' );
				$stmt->bindValue( ':id', $id, SQLITE3_INTEGER );
				$results = $stmt->execute();
				while( $row = $results->fetchArray( SQLITE3_ASSOC ) ) {
					$rows[] = $row;
				}
				break;
		}

		foreach( $rows as $row ) {
			// Get values
			$first = htmlspecialchars( $row[ 'first_name' ] );
			$last  = htmlspecialchars( $row[ 'last_name' ] );

			// Feedback for end user
			$html .= "<pre>ID: {$id}<br />First name: {$first}<br />Surname: {$last}</pre>";
		}
	}
}

// This is used later on in the index.php page
// Setting it here so we can close the database connection in here like in the rest of the source scripts
$query  = "SELECT COUNT(*) FROM users;";
$result = mysqli_query($GLOBALS["___mysqli_ston"],  $query ) or die( '<pre>' . ((is_object($GLOBALS["___mysqli_ston"])) ? mysqli_error($GLOBALS["___mysqli_ston"]) : (($___mysqli_res = mysqli_connect_error()) ? $___mysqli_res : false)) . '</pre>' );
$number_of_rows = mysqli_fetch_row( $result )[0];

mysqli_close($GLOBALS["___mysqli_ston"]);
?>
