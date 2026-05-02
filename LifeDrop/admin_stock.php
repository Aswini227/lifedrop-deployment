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

// fetch blood group availability from donors table
$sql = "SELECT blood_group, SUM(units) AS total_units 
        FROM donors 
        WHERE role = 'Donor'
        GROUP BY blood_group";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin - Blood Stock</title>
  <style>
    body { font-family: 'Segoe UI', sans-serif; margin:0; padding:0; background:#f9f9f9; }
    nav { background:crimson; padding:15px; text-align:center; }
    nav a { color:white; margin:0 15px; text-decoration:none; font-weight:bold; }
    h2 { text-align:center; margin:20px 0; color:crimson; }
    table { width:70%; margin:20px auto; border-collapse:collapse; background:white; }
    th, td { border:1px solid #ddd; padding:12px; text-align:center; }
    th { background:#333; color:white; }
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

<h2>🩸 Current Blood Stock</h2>

<table>
  <tr>
    <th>Blood Group</th>
    <th>Total Units</th>
  </tr>
  <?php if ($result && $result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['blood_group'] ?></td>
        <td><?= $row['total_units'] ?></td>
      </tr>
    <?php endwhile; ?>
  <?php else: ?>
    <tr><td colspan="2">No stock available yet.</td></tr>
  <?php endif; ?>
</table>

</body>
</html>

<?php $conn->close(); ?>