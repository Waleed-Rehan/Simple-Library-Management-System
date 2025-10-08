<?php
include "DB_connection.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Library Management</title>
    <style>
        body {
            background: linear-gradient(to right, #f0faff, #e6f0ff);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
        }

        h2 {
            text-align: center;
            margin-top: 40px;
            color: #294e80;
            font-size: 2rem;
        }

        .button-wrapper {
            text-align: center;
            margin: 20px;
        }

        .add-btn {
            background-color: #5089c9;
            color: white;
            padding: 10px 18px;
            border-radius: 6px;
            font-weight: bold;
            border: none;
            cursor: pointer;
            transition: background-color 0.2s ease-in-out;
            text-decoration: none;
        }

        .add-btn:hover {
            background-color: #4173aa;
        }

        table {
            width: 80%;
            margin: 0 auto 40px auto;
            border-collapse: collapse;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            background-color: #ffffff;
        }

        th, td {
            padding: 12px 20px;
            border: 1px solid #d5dbe0;
            text-align: center;
        }

        th {
            background-color: #f5f9ff;
            color: #405d78;
        }

        tr:hover {
            background-color: #eef4ff;
        }

        form {
            display: inline;
        }

        .action-btn {
            padding: 8px 16px;
            margin: 2px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.2s ease-in-out;
        }

        .delete-btn {
            background-color: #f76c6c;
            color: white;
        }

        .delete-btn:hover {
            background-color: #e95b5b;
        }

        .update-btn {
            background-color: #65b891;
            color: white;
        }

        .update-btn:hover {
            background-color: #59a984;
        }

        .no-books {
            text-align: center;
            margin-top: 60px;
            font-size: 1.2rem;
            color: #666;
        }
    </style>
</head>
<body>

    <h2>📚 Simple Library Management System</h2>

    <div class="button-wrapper">
        <a href="index.php" class="add-btn">➕ Add New Book</a>
    </div>

    <?php
    $sql = "SELECT id, `Book Name`, `Book Language` FROM books";
    $result = $connection->query($sql);

    if ($result && $result->num_rows > 0) {
        echo "<table>
                <tr>
                    <th>Book Name</th>
                    <th>Book Language</th>
                    <th>Actions</th>
                </tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>" . htmlspecialchars($row["Book Name"]) . "</td>
                    <td>" . htmlspecialchars($row["Book Language"]) . "</td>
                    <td>
                        <form action='delete_book.php' method='POST'>
                            <input type='hidden' name='book_id' value='" . $row["id"] . "'>
                            <input type='submit' class='action-btn delete-btn' value='Delete'>
                        </form>
                        <form action='update_book.php' method='POST'>
                            <input type='hidden' name='book_id' value='" . $row["id"] . "'>
                            <input type='submit' class='action-btn update-btn' value='Update'>
                        </form>
                    </td>
                </tr>";
        }
        echo "</table>";
    } else {
        echo "<div class='no-books'>📭 No books found in the library.</div>";
    }
    ?>

</body>
</html>
