<?php

if( isset( $_SESSION [ 'id' ] ) ) {
	// Get input
	$id = $_SESSION[ 'id' ];

	// User IDs are integers, reject anything else
	if( is_int( $id ) || ( is_string( $id ) && ctype_digit( $id ) ) ) {
		$id = intval( $id );

		switch ($_DVWA['SQLI_DB']) {
			case MYSQL:
				// Bind the ID so it can never alter the query
				$data = $db->prepare( 'SELECT first_name, last_name FROM users WHERE user_id = :id LIMIT 1;' );
				$data->bindValue( ':id', $id, PDO::PARAM_INT );
				$data->execute();
				$rows = $data->fetchAll( PDO::FETCH_ASSOC );
				break;
			case SQLITE:
				global $sqlite_db_connection;

				$rows = array();
				$stmt = $sqlite_db_connection->prepare( 'SELECT first_name, last_name FROM users WHERE user_id = :id LIMIT 1;' );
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

?>
