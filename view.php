<?php
include 'connect.php';
session_start();
$id = $_GET['id'];


$food_id = (int)$_GET['id'];

$query = "SELECT comments.id, comments.comment, user.name 
          FROM comments 
          JOIN user ON comments.user_id = user.id 
          WHERE comments.food_id = $food_id";

$result = mysqli_query($connector, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View Comments</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #e8f5e9;
      padding: 20px;
    }

    h2 {
      text-align: center;
      color: #2e7d32;
      margin-bottom: 30px;
    }

    .comment-box {
      background-color: white;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0, 100, 0, 0.1);
      padding: 15px 20px;
      margin: 10px auto;
      max-width: 600px;
      position: relative;
    }

    .comment-box p {
      font-size: 15px;
      color: #333;
    }

    .delete-btn {
      position: absolute;
      top: 15px;
      right: 15px;
      background-color: #dc3545;
      color: white;
      border: none;
      padding: 5px 12px;
      border-radius: 20px;
      cursor: pointer;
      font-size: 13px;
      transition: background-color 0.3s;
    }

    .delete-btn:hover {
      background-color: #bb2d3b;
    }

    .back-btn {
      display: block;
      width: 120px;
      margin: 30px auto 0;
      background-color: #2e7d32;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 20px;
      text-align: center;
      text-decoration: none;
      font-weight: 600;
      transition: background-color 0.3s;
    }

    .back-btn:hover {
      background-color: #1b5e20;
    }
  </style>
</head>
<body>

  <h2>All Comments for This Food</h2>

  <?php
while ($row = mysqli_fetch_assoc($result)) {
  echo "<div class='comment-box'>";
  echo "<p><strong>" . htmlspecialchars($row['name']) . ":</strong> " . htmlspecialchars($row['comment']) . "</p>";
  echo "<a href='delete_comment.php?id=" . $row['id'] . "&food_id=" . $food_id . "'>";
  echo "<button class='delete-btn'>Delete</button>";
  echo "</a>";
  echo "</div>";
}
?>

  <a href="admin.php" class="back-btn">← Back</a>

</body>
</html>
