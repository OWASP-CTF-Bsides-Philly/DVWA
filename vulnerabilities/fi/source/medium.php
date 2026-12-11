<?php

// The page we wish to display
$file = $_GET[ 'page' ] ?? null;

// Only allow the pages this module links to
$allowedFiles = array( 'include.php', 'file1.php', 'file2.php', 'file3.php' );

if( $file !== null && !in_array( $file, $allowedFiles, true ) ) {
	// This isn't the page we want!
	echo "ERROR: File not found!";
	exit;
}

?>
