<?php
include 'connect.php';

$comment_id = $_GET['id'];
$food_id = $_GET['food_id'];

$query = "DELETE FROM comments WHERE id = $comment_id";
mysqli_query($connector, $query);

header("Location: view.php?id=$food_id");

?>
