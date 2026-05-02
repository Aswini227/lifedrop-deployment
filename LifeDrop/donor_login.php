<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

// DB connect
$conn = new mysqli("localhost", "root", "", "lifedrop");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Get inputs safely
    $email    = $conn->real_escape_string($_POST['email'] ?? '');
    $password = $conn->real_escape_string($_POST['password'] ?? '');

    // Find donor
    $sql = "SELECT id, name, email, blood_group FROM donors 
            WHERE email='$email' AND password='$password' 
            LIMIT 1";
    $result = $conn->query($sql);

    if ($result && $result->num_rows === 1) {
        $row = $result->fetch_assoc();

        // Update donor stats
        $upd = "UPDATE donors 
                SET credits = COALESCE(credits,0) + 10,
                    units = COALESCE(units,0) + 1,
                    last_donated = NOW()
                WHERE id = {$row['id']}";
        $conn->query($upd);
// Start session
        $_SESSION['donor_id']    = $row['id'];
        $_SESSION['donor_name']  = $row['name'];
        $_SESSION['donor_email'] = $row['email'];

        // Go to dashboard
        header("Location: donor_dashboard.php");
        exit;
    } else {
        $error = "Invalid email or password.";
    }
} else {
    $error = "Invalid request.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Donor Login</title></head>
<body style="font-family: Arial; text-align:center; margin-top:60px;">
  <h2 style="color:red;">❌ <?= htmlspecialchars($error ?? 'Unexpected error') ?></h2>
  <p><a href="donor_login.html">Back to Donor Login</a></p>
</body>
</html>