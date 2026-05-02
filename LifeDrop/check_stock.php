<?php
$conn = new mysqli("localhost", "root", "", "lifedrop");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Use SUM(units) instead of COUNT(*)
$sql = "SELECT blood_group, SUM(units) AS total_units 
        FROM donors 
        WHERE role = 'Donor' AND blood_group IS NOT NULL AND blood_group != '' 
        GROUP BY blood_group";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">  
  <title>Check Blood Availability - LifeDrop</title>
  <link rel="stylesheet" href="css/style.css">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to bottom right, #cce7ff, #e6f2ff);
      margin: 0;
      padding: 0;
    }

    nav {
      background-color: white;
      padding: 15px;
      text-align: center;
    }

    nav a {
      color: black;
      margin: 0 15px;
      text-decoration: none;
      font-weight: bold;
    }

    nav a:hover {
      text-decoration: underline;
    }

    h2 {
      text-align: center;
      color: crimson;
      margin: 30px 0 10px;
    }

    table {
      width: 80%;
      margin: 20px auto;
      border-collapse: collapse;
      background: white;
      box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
      border-radius: 8px;
      overflow: hidden;
    }

    th, td {
      padding: 14px;
      text-align: center;
      border-bottom: 1px solid #ddd;
    }

    th {
      background-color: #222;
      color: white;
      font-size: 16px;
    }

    td {
      font-size: 15px;
      color: #333;
    }

    .request-btn {
      display: block;
      width: max-content;
      margin: 30px auto;
      padding: 12px 25px;
      background-color: crimson;
      color: white;
      border-radius: 6px;
      text-decoration: none;
      font-weight: bold;
      font-size: 16px;
      transition: 0.3s ease;
    }

    .request-btn:hover {
      background-color: darkred;
    }

    footer {
      text-align: center;
      padding: 15px;
      background: #222;
      color: white;
      margin-top: 40px;
    }
  </style>
</head>
<body>

  <nav>
    <a href="index.html">Home</a>
    <a href="user_register.html">Register</a>
    <a href="contact.html">Contact</a>
    <a href="about.html">About</a>
  </nav>

  <h2>🩸 Available Blood Stock</h2>

  <?php if ($result && $result->num_rows > 0): ?>
  <table>
    <tr>
      <th>Blood Group</th>
      <th>Available Units</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?= htmlspecialchars($row['blood_group']) ?></td>
      <td><?= $row['total_units'] ?></td>
    </tr>
    <?php endwhile; ?>
  </table>
  <?php else: ?>
    <p style="text-align:center;">❌ No blood units available yet.</p>
  <?php endif; ?>

  <a class="request-btn" href="request_blood.php">➕ Request Blood</a>

  <footer>
    <p>© 2025 LifeDrop | Built with ❤ for a better world</p>
  </footer>

</body>
</html>

<?php $conn->close(); ?>