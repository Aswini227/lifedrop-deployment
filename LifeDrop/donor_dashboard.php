<?php
session_start();
if (!isset($_SESSION['donor_id'])) {
    header("Location: donor_login.html");
    exit();
}

$conn = new mysqli("localhost", "root", "", "lifedrop");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$donor_id = $_SESSION['donor_id'];

// ✅ fetch donor details correctly
$sql = "SELECT name, credits, units, last_donated FROM donors WHERE id='$donor_id'";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $donor = $result->fetch_assoc();
    $name   = $donor['name'];
    $credits = $donor['credits'];
    $units   = $donor['units'];
    $last_donation = $donor['last_donated'];
} else {
    // fallback if donor not found
    $name = "Unknown Donor";
    $credits = 0;
    $units = 0;
    $last_donation = null;
}

// ✅ donor badge
if ($credits < 20) {
    $badge = "🌱 Beginner Donor";
} elseif ($credits < 50) {
    $badge = "💪 Active Donor";
} else {
    $badge = "🏆 Hero Donor";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Donor Dashboard - LifeDrop</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
      background: #f9f9f9;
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
    .container {
      max-width: 900px;
      margin: 30px auto;
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
      text-align: center;
    }
    h1 {
      color: crimson;
      margin-bottom: 10px;
    }
    .credits {
      font-size: 1.5rem;
      background: #ffe6e6;
      padding: 15px;
      border-radius: 8px;
      margin: 20px 0;
      color: #333;
    }
    .badge {
      font-size: 1.2rem;
      margin-bottom: 20px;
      color: #555;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }
    th, td {
      border: 1px solid #ddd;
      padding: 12px;
      text-align: center;
    }
    th {
      background: crimson;
      color: white;
    }
    tr:nth-child(even) {
      background: #f2f2f2;
    }
    .quote {
      font-style: italic;
      margin: 20px 0;
      color: #666;
    }
  </style>
</head>
<body>

<nav>
  <a href="index.html">Home</a>
  <a href="donor_dashboard.php">Dashboard</a>
</nav>

<div class="container">
  <h1>Welcome, <?= htmlspecialchars($name) ?> 🎉</h1>
  <p class="credits">You currently have <strong><?= $credits ?> Credits</strong></p>
  <p>Total Donations (Units): <strong><?= $units ?></strong></p>
  <p class="badge">Your Donor Status: <strong><?= $badge ?></strong></p>
  <p>Last Donation Date: <?= $last_donation ? $last_donation : "Not donated yet" ?></p>

  <div class="quote">
    ❤ "Every drop of your blood saves a life. Keep being a hero!"
  </div>

  <h2>Available Rewards 🎁</h2>
  <table>
    <tr>
      <th>Reward</th>
      <th>Required Credits</th>
      <th>Status</th>
    </tr>
    <tr>
      <td>Free Health Checkup 🏥</td>
      <td>20</td>
      <td><?= $credits >= 20 ? "✅ Available" : "❌ Not enough" ?></td>
    </tr>
    <tr>
      <td>Discount at Partner Pharmacy 💊</td>
      <td>30</td>
      <td><?= $credits >= 30 ? "✅ Available" : "❌ Not enough" ?></td>
    </tr>
    <tr>
      <td>Donor Recognition Badge 🏅</td>
      <td>50</td>
      <td><?= $credits >= 50 ? "✅ Available" : "❌ Not enough" ?></td>
    </tr>
  </table>
</div>

</body>
</html>

<?php $conn->close(); ?>