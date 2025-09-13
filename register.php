<?php
include 'connect.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Register</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background-color: #e8f5e9; /* light green */
      height: 100vh;
      display: flex;
      flex-direction: column;
    }

    header {
      background-color: #2e7d32; /* dark green */
      color: white;
      padding: 20px;
      text-align: center;
    }

    .form-wrapper {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
    }

    form {
      background-color: #fff;
      padding: 30px 40px;
      border-radius: 12px;
      box-shadow: 0 0 15px rgba(0, 100, 0, 0.15);
      width: 100%;
      max-width: 400px;
    }

    h2 {
      text-align: center;
      color: #2e7d32;
      margin-bottom: 25px;
    }

    label {
      display: block;
      color: #2e7d32;
      font-weight: 600;
      margin-bottom: 5px;
    }

    input[type="email"],
    input[type="password"],
    input[type="text"]
     {
      width: 100%;
      padding: 10px;
      margin-bottom: 20px;
      border: 1px solid #ccc;
      border-radius: 8px;
    }

    input[type="radio"] {
      margin-right: 6px;
    }

    .role-options {
      margin-bottom: 20px;
      color: #2e7d32;
    }

    input[type="submit"] {
      width: 100%;
      background-color: #2e7d32;
      color: white;
      border: none;
      padding: 12px;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      transition: background-color 0.3s;
    }

    input[type="submit"]:hover {
      background-color: #1b5e20;
    }

    p {
      text-align: center;
      margin-top: 15px;
      font-size: 14px;
    }

    a {
      color: #2e7d32;
      text-decoration: none;
      font-weight: 500;
    }

    a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <header>
    <h1>Register to FoodHub</h1>
  </header>

  <div class="form-wrapper">
    <form action="db.php" method="POST">
      <h2>Create Your Account</h2>
<label>Name</label>
      <input type="text" name="name" required>
      <label>Email</label>
      <input type="email" name="Email" required>

      <label>Role</label>
      <div class="role-options">
        <label><input type="radio" name="Role" value="Admin" required> Admin</label>
        <label><input type="radio" name="Role" value="User" required> User</label>
      </div>

      <label>Password</label>
      <input type="password" name="password" required>

      <input type="submit" value="Register" name="Register">
      
    </form>
  </div>