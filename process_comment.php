<?php
// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve the comment from the form
    $comment = $_POST['comment'];

    // Validate and sanitize the comment (you can add your own validation rules)
    $comment = trim($comment);
    $comment = htmlspecialchars($comment);

    // Create a connection to the SQLite database
    $db = new PDO('sqlite3:/home/raivo/Documents/WebPage/guestbook.db');

    // Prepare the SQL statement to insert the comment
    $statement = $db->prepare('INSERT INTO guestbook (comment) VALUES (:comment)');
    $statement->bindParam(':comment', $comment);

    // Execute the statement
    if ($statement->execute()) {
        // Comment inserted successfully
        echo 'Comment added to the guestbook.';
    } else {
        // Error occurred while inserting comment
        echo 'An error occurred. Please try again.';
    }
}
?>

