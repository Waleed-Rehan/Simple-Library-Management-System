<?php
include "DB_connection.php"; // ✅ Fixed typo from 'DB_cennection.php'
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add New Book</title>
  <style>
    body {
      background: linear-gradient(to right, #eaf4ff, #d3eaff);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      color: #333;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px;
    }

    .form-wrapper {
      background-color: #fff;
      padding: 30px 40px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 500px;
    }

    h2 {
      text-align: center;
      color: #2a6ac9;
      margin-bottom: 25px;
      font-size: 1.8rem;
    }

    label {
      display: block;
      margin-bottom: 8px;
      font-weight: 600;
    }

    input[type="text"], input[type="submit"] {
      width: 100%;
      padding: 10px 12px;
      border: 1px solid #ccc;
      border-radius: 6px;
      margin-bottom: 20px;
      font-size: 1rem;
    }

    input[type="submit"] {
      background-color: #2a6ac9;
      color: white;
      font-weight: bold;
      border: none;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    input[type="submit"]:hover {
      background-color: #1f57a3;
    }

    .feedback {
      text-align: center;
      margin-top: 20px;
      font-weight: 600;
    }

    .success {
      color: #219653;
    }

    .error {
      color: #d32f2f;
    }
  </style>
</head>
<body>



<div class="form-wrapper">
  <h2>➕ Add a New Book</h2>

  <form action="add_book.php" method="POST">
    <label for="book_name">Book Name:</label>
    <input type="text" id="book_name" name="book_name" required>

    <label for="book_language">Book Language:</label>
    <input type="text" id="book_language" name="book_language" required>

    <input type="submit" value="Add Book" name="submit">
  </form>

  <div style="text-align: center; margin-top: 20px;">
    <a href="view_data.php">
      <button style="
        background-color: #5089c9;
        color: white;
        padding: 10px 18px;
        border-radius: 6px;
        font-weight: bold;
        border: none;
        cursor: pointer;
        transition: background-color 0.2s ease-in-out;
      ">📘 Show All Books</button>
    </a>
  </div>
</body>
</html>
