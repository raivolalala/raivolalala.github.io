<?php
// Create a connection to the SQLite database
$db = new PDO('sqlite3:/home/raivo/Documents/WebPage/guestbook.db');

// Retrieve comments from the database
$statement = $db->query('SELECT comment FROM guestbook');
$comments = $statement->fetchAll(PDO::FETCH_COLUMN);
?>

