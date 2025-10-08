<?php
include "DB_connection.php";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['book_id'])) {
    $book_id = intval($_POST['book_id']); // Sanitize input

    $stmt = $connection->prepare("DELETE FROM books WHERE id = ?");
    $stmt->bind_param("i", $book_id);

    if ($stmt->execute()) {
        echo "✅ Book deleted successfully.";
    } else {
        echo "❌ Error: " . $stmt->error;
    }

    $stmt->close();
}
?>
