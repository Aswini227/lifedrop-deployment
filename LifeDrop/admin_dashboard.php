<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard - LifeDrop</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to bottom right, #fce4ec, #f8bbd0);
      margin: 0;
      padding: 0;
    }
    nav {
      background: crimson;
      padding: 15px;
      text-align: center;
    }
    nav a {
      color: white;
      margin: 0 15px;
      text-decoration: none;
      font-weight: bold;
    }
    nav a:hover {
      text-decoration: underline;
    }
    .container {
      max-width: 1000px;
      margin: 40px auto;
      background: white;
      padding: 40px;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(0,0,0,0.2);
      text-align: center;
    }
    h1 {
      color: crimson;
    }
    .card-box {
      display: flex;
      justify-content: space-around;
      margin-top: 40px;
    }
    .card {
      background: #ffe6e6;
      padding: 20px;
      width: 250px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      transition: transform 0.2s;
    }
    .card:hover {
      transform: translateY(-5px);
    }
    .card h2 {
      margin: 15px 0;
      color: crimson;
    }
    .card a {
      display: inline-block;
      margin-top: 10px;
      padding: 10px 20px;
      background: crimson;
      color: white;
      text-decoration: none;
      border-radius: 5px;
    }
    .card a:hover {
      background: darkred;
    }
  </style>
</head>
<body>

<nav>
  <a href="admin_dashboard.php">Dashboard</a>
  <a href="admin_donors.php">Donors</a>
  <a href="admin_requests.php">Receiver</a>
  <a href="admin_stock.php">Blood Stock</a>
  <a href="logout.php">Logout</a>
</nav>

<div class="container">
  <h1>Welcome Admin 🎉</h1>
  <p>Manage all donor, receiver, and stock activities here.</p>

  <div class="card-box">
    <div class="card">
      <h2>👨‍🦰 Donors</h2>
      <p>View and manage all donors</p>
      <a href="admin_donors.php">Go</a>
    </div>

    <div class="card">
      <h2>📩 Requests</h2>
      <p>Check receiver blood requests</p>
      <a href="admin_requests.php">Go</a>
    </div>

    <div class="card">
      <h2>🩸 Blood Stock</h2>
      <p>View available stock summary</p>
      <a href="admin_stock.php">Go</a>
    </div>
  </div>
</div>

</body>
</html>