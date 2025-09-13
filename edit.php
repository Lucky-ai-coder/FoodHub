<?php
include 'connect.php';
session_start();



$id = $_GET['id'];
$query = "SELECT * FROM food_items WHERE id = '$id'";
$result = mysqli_query($connector, $query);



$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit Food</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet" />
  <style>
    
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }
    body {
      background-color: #e8f5e9;
      padding: 30px 20px;
      min-height: 100vh;
    }
    h2 {
      text-align: center;
      color: #2e7d32;
      margin-bottom: 25px;
      font-weight: 600;
    }
    form {
      max-width: 600px;
      background-color: white;
      margin: 0 auto;
      padding: 30px 40px;
      border-radius: 12px;
      box-shadow: 0 0 15px rgba(0, 100, 0, 0.15);
    }
    input[type="text"],
    input[type="url"],
    input[type="number"],
    textarea {
      width: 100%;
      padding: 10px;
      margin-bottom: 20px;
      border-radius: 10px;
      border: 1px solid #ccc;
      font-size: 14px;
      resize: vertical;
    }
    textarea {
      min-height: 80px;
    }
    input[type="submit"] {
      width: 100%;
      background-color: #2e7d32;
      color: white;
      border: none;
      padding: 14px;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      font-weight: 600;
      transition: background-color 0.3s;
    }
    input[type="submit"]:hover {
      background-color: #1b5e20;
    }
    @media (max-width: 600px) {
      form {
        padding: 20px;
      }
    }
  </style>
</head>
<body>

  <h2>Edit Food</h2>

  <form method="POST" action="db.php">
    <input type="hidden" name="id" value="<?= $row['id'] ?>" />

    <input type="text" name="name" placeholder="Food Name" required value="<?= $row['name'] ?>" />

    <textarea name="description" placeholder="Description" required><?= $row['description'] ?></textarea>

    <input type="number" name="price" placeholder="Price" required value="<?= $row['price'] ?>" />

    <input type="url" name="image" placeholder="Image URL" required value="<?= $row['image'] ?>" />

    <input type="submit" name="update" value="Update Food" />
  </form>

</body>
</html>
