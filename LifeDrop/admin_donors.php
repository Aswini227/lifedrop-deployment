<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "lifedrop");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT id, name, email, phone, blood_group, city, state, credits, units,last_donated FROM donors WHERE role='Donor' ORDER BY last_donated DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin - Donors</title>
  <style>
    body { font-family: 'Segoe UI', sans-serif; margin:0; padding:0; background:#f9f9f9; }
    nav { background:crimson; padding:15px; text-align:center; }
    nav a { color:white; margin:0 15px; text-decoration:none; font-weight:bold; }
    h2 { text-align:center; margin:20px 0; color:crimson; }
    table { width:95%; margin:20px auto; border-collapse:collapse; background:white; }
    th, td { border:1px solid #ddd; padding:10px; text-align:center; }
    th { background: #333; color:white; }
    tr:nth-child(even) { background:#f2f2f2; }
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

<h2>👨‍🦰 Registered Donors</h2>

<table>
  <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Blood Group</th>
    <th>City</th>
    <th>State</th>
    <th>Credits</th>
    <th>Units Donated</th>
    <th>Last Updated</th>
  </tr>
  <?php if ($result && $result->num_rows > 0): ?>
    <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['name'] ?></td>
        <td><?= $row['email'] ?></td>
        <td><?= $row['phone'] ?></td>
        <td><?= $row['blood_group'] ?></td>
        <td><?= $row['city'] ?></td>
        <td><?= $row['state'] ?></td>
        <td><?= $row['credits'] ?></td>
        <td><?= $row['units'] ?></td>
        <td><?= $row['last_donated'] ?></td>
      </tr>
    <?php endwhile; ?>
  <?php else: ?>
    <tr><td colspan="10">No donors found.</td></tr>
  <?php endif; ?>
</table>

</body>
</html>

<?php $conn->close(); ?>