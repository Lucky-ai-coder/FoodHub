<?php
include 'connect.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "DELETE FROM food_items WHERE id='$id'";
    mysqli_query($connector, $query);
}

header("Location: admin.php");
?>