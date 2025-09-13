<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>FoodHub</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      background-color: #e8f5e9;
      height: 100vh;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    header, footer {
      background-color: #2e7d32;
      color: white;
      text-align: center;
      padding: 15px;
    }

    .container {
      flex: 1;
      text-align: center;
      padding: 20px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .title {
      font-size: 30px;
      color: #2e7d32;
      margin-bottom: 10px;
    }

    .description {
      font-size: 15px;
      color: #444;
      margin-bottom: 15px;
      max-width: 600px;
      margin: 0 auto 20px auto;
    }

    .food-section {
      display: flex;
      justify-content: center;
      gap: 30px;
      margin-bottom: 20px;
    }

    .food-card {
      background-color: white;
      border-radius: 15px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      width: 230px;
      padding: 12px;
    }

    .food-card img {
      width: 100%;
      height: 130px;
      object-fit: cover;
      border-radius: 10px;
      margin-bottom: 8px;
    }

    .food-name {
      font-weight: bold;
      color: #2e7d32;
      font-size: 16px;
      margin-bottom: 4px;
    }

    .food-desc {
      font-size: 13px;
      color: #555;
    }

    .login-btn {
      background-color: #2e7d32;
      color: white;
      padding: 10px ;
      border: none;
      border-radius: 25px;
      font-size: 14px;
      font-weight: 600;
      text-decoration: none;
      transition: background-color 0.3s;
      margin-top: 10px;
       margin: 10px auto;       
  display: block;            
  width: 150px;              
  text-align: center;
    }

    .login-btn:hover {
      background-color: #1b5e20;
    }
  </style>
</head>
<body>

  <header>
    <h1>Welcome to FoodHub</h1>
  </header>

  <div class="container">
    <h2 class="title">Explore Delicious Meals</h2>
    <p class="description">
      FoodHub helps you discover tasty dishes, anytime and anywhere.<br> 
      Dive into a world of flavor and satisfaction.
    </p>

    <div class="food-section">
      <div class="food-card">
        <img src="https://images.unsplash.com/photo-1600891964599-f61ba0e24092?auto=format&fit=crop&w=800&q=60" alt="Pasta">
        <div class="food-name">Creamy Pasta</div>
        <div class="food-desc">Rich and creamy Italian pasta with herbs and parmesan.</div>
      </div>
  <div class="food-card">
        <img src="https://i.pinimg.com/736x/25/c6/20/25c620e93456b923a6ad4e6de1ddfafb.jpg" alt="Pasta">
        <div class="food-name">Cake</div>
        <div class="food-desc">Creamy Italian cake with herbs and parmesan.</div>
      </div>



       <div class="food-card">
        <img src="https://i.pinimg.com/736x/b4/c3/7b/b4c37b8229da4378e2fb1ee93be50169.jpg" alt="Pasta">
        <div class="food-name">Grilled Chicken</div>
        <div class="food-desc">Satisfy your cravings with these Golden Crispy Chicken Tenders! </div>
      </div>
      <div class="food-card">
        <img src="https://images.unsplash.com/photo-1553621042-f6e147245754?auto=format&fit=crop&w=800&q=60" alt="Burger">
        <div class="food-name">Cheese Burger</div>
        <div class="food-desc">Juicy beef burger with cheddar, lettuce, and toasted buns.</div>
      </div>
    </div>
     <h3 class="title">Login for More ...</h3>

    <a href="index.php" class="login-btn">Login</a>
  </div>

  <footer>
    <p>&copy; 2025 FoodHub. All rights reserved.</p>
  </footer>

</body>
</html>
