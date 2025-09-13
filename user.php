<?php
include 'connect.php';
session_start();


if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'User') {
    header('Location: index.php');
    exit();
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>User Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet" />
  <style>
    * {
      margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif;
    }
    body {
      background-color: #e8f5e9;
      padding: 30px 20px;
      min-height: 100vh;
    }
    .navbar {
      background-color: #2e7d32;
      padding: 15px 30px;
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
      border-radius: 0 0 10px 10px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    }

    .nav-left {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 18px;
      font-weight: 600;
    }

    .user-icon {
      font-size: 20px;
    }

    .admin-label {
      font-size: 18px;
    }
    .logout-btn {
      background-color: white;
      color: #2e7d32;
      border: none;
      padding: 8px 20px;
      font-weight: 600;
      border-radius: 20px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }
    .logout-btn:hover {
      background-color: #c8e6c9;
    }
    .card-grid {
      max-width: 1200px;
      margin: 0 auto;
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      justify-content: center;
    }
    .card {
      background-color: white;
      width: 23%;
      border-radius: 12px;
      box-shadow: 0 0 15px rgba(0, 100, 0, 0.15);
      padding: 15px;
      text-align: center;
      transition: transform 0.3s ease;
    }
    .card:hover {
      transform: translateY(-5px);
    }
    .card img {
      width: 100%;
      height: 150px;
      object-fit: cover;
      border-radius: 12px;
      margin-bottom: 15px;
    }
    .card h3 {
      color: #2e7d32;
      margin-bottom: 10px;
      font-weight: 600;
    }
    .card p {
      color: #444;
      font-size: 14px;
      margin-bottom: 12px;
    }
    .btn {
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
    }
    .btn:hover {
      background-color: #1b5e20;
    }
    @media (max-width: 1000px) {
      .card {
        width: 45%;
      }
    }
    @media (max-width: 600px) {
      .card {
        width: 100%;
      }
    }
  </style>
</head>
<body>

  <div class="navbar">
  <div class="nav-left">
    <span class="user-icon">👤</span>
    <span class="admin-label">User</span>
  </div>
    
    <a href="logout.php"><button class="logout-btn">Logout</button></a>
  </div>

  <h2 style="text-align:center; color:#2e7d32; margin-bottom: 25px;">Available Food Items</h2>

  <div class="card-grid">
    <?php
      $query = "SELECT * FROM food_items";
      $result = mysqli_query($connector, $query);

      while ($row = mysqli_fetch_assoc($result)) {
        echo "<div class='card'>";
        echo "<img src='" . htmlspecialchars($row['image']) . "' alt='Food Image' />";
        echo "<h3>" . htmlspecialchars($row['name']) . "</h3>";
        echo "<p><strong>Price:</strong> $" . htmlspecialchars($row['price']) . "</p>";
        echo "<p>" . htmlspecialchars($row['description']) . "</p>";
        echo "<a class='btn' href='food_details.php?id=" . $row['id'] . "'>View Details</a>";
        echo "</div>";
      }
    ?>
  </div>

</body>
</html>
