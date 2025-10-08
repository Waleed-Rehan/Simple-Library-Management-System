<?php
include "DB_connection.php"; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize inputs to prevent SQL injection
    $book_name     = trim($_POST["book_name"]);
    $book_language = trim($_POST["book_language"]);

    // Basic validation
    if (!empty($book_name) && !empty($book_language)) {
        // Use prepared statements for security
        $stmt = $connection->prepare("INSERT INTO books (`Book Name`, `Book Language`) VALUES (?, ?)");
        $stmt->bind_param("ss", $book_name, $book_language);

        if ($stmt->execute()) {
                // ✅ Redirect to show_all_books.php
                header("Location: view_data.php?added=1");
                exit();
            } else {
                echo "<div class='feedback error'>❌ Error: " . $stmt->error . "</div>";
            }

        $stmt->close();
    } else {
        echo "⚠️ Both fields are required.";
    }
}
?>
