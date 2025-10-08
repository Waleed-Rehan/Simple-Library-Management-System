<?php
include "DB_connection.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);

$book = null;

// Handle update logic if form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['book_id'], $_POST['new_name'], $_POST['new_language'])) {
    $book_id      = intval($_POST['book_id']);
    $new_name     = trim($_POST['new_name']);
    $new_language = trim($_POST['new_language']);

    if (!empty($new_name) && !empty($new_language)) {
        $stmt = $connection->prepare("UPDATE books SET `Book Name` = ?, `Book Language` = ? WHERE id = ?");
        $stmt->bind_param("ssi", $new_name, $new_language, $book_id);

        if ($stmt->execute()) {
            header("Location: view_data.php?updated=1");
            exit();
        } else {
            echo "❌ Error updating book: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "⚠️ Both fields are required.";
    }
}

// Fetch current book data if `book_id` was passed from view
elseif (isset($_POST['book_id'])) {
    $book_id = intval($_POST['book_id']);
    $stmt = $connection->prepare("SELECT `Book Name`, `Book Language` FROM books WHERE id = ?");
    $stmt->bind_param("i", $book_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $book = $result->fetch_assoc();
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Book</title>
    <style>
 body {
    background: linear-gradient(to right, #f0faff, #d3eaff);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #333;
    margin: 0;
    padding: 0;
}

.form-box {
    width: 90%;
    max-width: 500px;
    margin: 80px auto;
    padding: 40px;
    background-color: #ffffff;
    border-radius: 12px;
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.1);
    animation: fadeIn 0.4s ease-in-out;
}

h2 {
    color: #2a6ac9;
    font-size: 1.8rem;
    margin-bottom: 25px;
}

label {
    text-align: left;
    font-weight: 600;
    margin-bottom: 6px;
    display: block;
}

input[type="text"] {
    width: 100%;
    padding: 10px 12px;
    margin-bottom: 20px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 1rem;
    transition: border-color 0.2s ease-in-out;
}

input[type="text"]:focus {
    border-color: #2a6ac9;
    outline: none;
}

input[type="submit"] {
    width: 100%;
    padding: 12px;
    font-weight: bold;
    background-color: #2a6ac9;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

input[type="submit"]:hover {
    background-color: #1f57a3;
}

p {
    font-size: 1.1rem;
    color: #d32f2f;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

    </style>
</head>
<body>

<div class="form-box">
    <h2>✏️ Update Book</h2>

    <?php if ($book): ?>
        <form method="POST">
            <input type="hidden" name="book_id" value="<?php echo $book_id; ?>">

            <label for="new_name">Book Name:</label>
            <input type="text" name="new_name" id="new_name" value="<?php echo htmlspecialchars($book['Book Name']); ?>" required>

            <label for="new_language">Book Language:</label>
            <input type="text" name="new_language" id="new_language" value="<?php echo htmlspecialchars($book['Book Language']); ?>" required>

            <input type="submit" value="Update Book">
        </form>
    <?php else: ?>
        <p>📭 No book selected for updating.</p>
    <?php endif; ?>
</div>

</body>
</html>
