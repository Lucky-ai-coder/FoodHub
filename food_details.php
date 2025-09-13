<?php
include 'connect.php';
session_start();

$id = $_GET['id'];


$query = "SELECT * FROM food_items WHERE id = '$id'";
$result = mysqli_query($connector, $query);
$row = mysqli_fetch_assoc($result);


if (isset($_POST['submit_comment'])) {
    $comment = mysqli_real_escape_string($connector, $_POST['comment']);
    $user_id = $_SESSION['id'];
    $insert = "INSERT INTO comments (user_id, food_id, comment) VALUES ('$user_id', '$id', '$comment')";
    mysqli_query($connector, $insert);
    header("Location: food_details.php?id=$id");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Food Details</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet" />
  <style>
    *{
      font-family: 'Poppins', sans-serif;
    }
    body {
      background-color: #e8f5e9;

      margin: 0;
      padding: 20px;
    }

    .container {
      max-width: 800px;
      margin: 0 auto;
      background: #fff;
      border-radius: 12px;
      padding: 30px;
      box-shadow: 0 0 15px rgba(0, 100, 0, 0.15);
    }

    img {
      width: 100%;
      max-height: 300px;
      object-fit: cover;
      border-radius: 10px;
      margin-bottom: 20px;
    }

    h2 {
      color: #2e7d32;
      margin-bottom: 10px;
    }

    p {
      font-size: 15px;
      color: #444;
    }

    form {
      margin-top: 30px;
    }

    textarea {
      width: 100%;
      padding: 12px;
      border-radius: 8px;
      border: 1px solid #ccc;
      resize: vertical;
      margin-bottom: 15px;
      font-family: 'Poppins';
    }

    input[type="submit"] {
      display: inline-block;
      padding: 8px 16px;
      border-radius: 20px;
      font-size: 14px;
      font-weight: 600;
      text-decoration: none;
      color: white;
      background-color: #2e7d32;
      cursor: pointer;
      transition: background-color 0.3s;
      border:none;
    }

    input[type="submit"]:hover {
      background-color: #1b5e20;
    }

    .comment-box {
      margin-top: 20px;
      padding: 15px;
      border-bottom: 1px solid #ccc;
    }

    .comment-box strong {
      color: #2e7d32;
    }

    .back-link {
      display: inline-block;
      margin-top: 20px;
      text-decoration: none;
      color: #2e7d32;
      font-weight: 600;
    }

    .back-link:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <div class="container">
    <a class="back-link" href="user.php">&larr; Back to Home</a>
    
    <img src="<?= $row['image'] ?>" alt="Food Image">
    <h2><?= $row['name'] ?></h2>
    <p><strong>Price:</strong> $<?= $row['price'] ?></p>
    <p><?= $row['description'] ?></p>

    <?php if (isset($_SESSION['id'])) { ?>
      <form method="POST">
        <label><strong>Leave a Comment:</strong></label>
        <textarea name="comment" required></textarea>
        <input type="submit" name="submit_comment" value="Post Comment" />
      </form>
    <?php } ?>

    <h3 style="margin-top: 40px; color: #2e7d32;">Comments</h3>

  <?php
$comment_query = "SELECT comments.comment, user.name 
                  FROM comments, user 
                  WHERE comments.user_id = user.id 
                  AND comments.food_id = $id";

$comment_result = mysqli_query($connector, $comment_query);

while ($comment_row = mysqli_fetch_assoc($comment_result)) {
  echo "<div class='comment-box'>";
  echo "<p><strong>" . $comment_row['name'] . ":</strong> " . $comment_row['comment'] . "</p>";
  echo "</div>";
}
?>

</body>
</html>
