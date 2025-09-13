<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Food</title>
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
      margin: 0 auto 40px auto;
      padding: 30px 40px;
      border-radius: 12px;
      box-shadow: 0 0 15px rgba(0, 100, 0, 0.15);
    }

    form input[type="text"],
    form input[type="url"],
    form input[type="number"],
    form textarea {
      width: 100%;
      padding: 10px;
      margin-bottom: 20px;
      border-radius: 10px;
      border: 1px solid #ccc;
      font-size: 14px;
      resize: vertical;
    }

    form textarea {
      min-height: 80px;
    }

    form input[type="submit"] {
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

    form input[type="submit"]:hover {
      background-color: #1b5e20;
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
      font-size: 14px;
      font-weight: 600;
      border-radius: 20px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .logout-btn:hover {
      background-color: #c8e6c9;
    }

    </style>


</head>
<body>
  


<div class="navbar">
  <div class="nav-left">
    <span class="user-icon">👤</span>
    <span class="admin-label">Admin</span>
  </div>
  <div class="nav-right">
     <a href ='admin.php'><button class='logout-btn'>Back</button></a>
    <a href="logout.php"><button class="logout-btn">Logout</button></a>
   
  </div>
</div>
<h2>Add New Food</h2>
<form method="POST" action="db.php">
  <input type="text" name="name" placeholder="Food Name" required />
  <textarea name="description" placeholder="Description" required></textarea>
  <input type="number" name="price" placeholder="Price" required />
  <input type="url" name="image" placeholder="Image URL" required />
  <input type="submit" name="submit" value="Add Food" />
</form>

</body>
</html>