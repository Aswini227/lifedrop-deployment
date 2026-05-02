<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';
require 'PHPMailer/Exception.php';

$message_sent = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = $_POST['name'] ?? '';
    $email   = $_POST['email'] ?? '';
    $phone   = $_POST['phone'] ?? '';
    $reason  = $_POST['reason'] ?? '';

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'aswini98964@gmail.com'; 
        $mail->Password = 'irlsdzvzqevmnvje';

        
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        $mail->setFrom('aswini98964@gmail.com', 'LifeDrop Request');
        $mail->addAddress('aswini98964@gmail.com');

        $mail->isHTML(true);
        $mail->Subject = "🩸 Blood Request Received";
        $mail->Body    = "
            <h3>New Blood Request</h3>
            <strong>Name:</strong> $name<br>
            <strong>Email:</strong> $email<br>
            <strong>Phone:</strong> $phone<br>
            <strong>Reason:</strong><br>$reason
        ";

        $mail->send();
        $message_sent = true;
    } catch (Exception $e) {
        echo "<h2 style='color: red; text-align: center;'>❌ Mail Error: {$mail->ErrorInfo}</h2>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Request Blood - LifeDrop</title>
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

    h1 {
      text-align: center;
      margin-top: 30px;
      color: crimson;
    }

    form {
      max-width: 500px;
      margin: 30px auto;
      background: white;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    input, textarea {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 5px;
    }

    button {
      padding: 12px 20px;
      background-color: crimson;
      color: white;
      border: none;
      border-radius: 5px;
      font-weight: bold;
      cursor: pointer;
    }

    button:hover {
      background-color: darkred;
    }

    .message-box {
      text-align: center;
      padding: 20px;
      margin-top: 20px;
      color: green;
    }

    footer {
      text-align: center;
      padding: 15px;
      margin-top: 40px;
      background-color: #f1f1f1;
      font-size: 14px;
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

<h1>🩸 Request Blood</h1>

<?php if ($message_sent): ?>
  <div class="message-box">
    ✅ <strong>Request sent successfully!</strong><br>
    We will reach out to you shortly.
  </div>
<?php endif; ?>

<form method="POST" action="request_blood.php">
  <input type="text" name="name" placeholder="Your Full Name" required>
  <input type="email" name="email" placeholder="Your Email" required>
  <input type="tel" name="phone" placeholder="Phone Number" required>
  <textarea name="reason" rows="4" placeholder="Why do you need blood?" required></textarea>
  <button type="submit">Send Request</button>
</form>

<footer>
  © 2025 LifeDrop | Built with ❤️ for a better world
</footer>

</body>
</html>
