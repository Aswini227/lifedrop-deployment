<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';
require 'PHPMailer/Exception.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = $_POST['name'];
    $email   = $_POST['email'];
    $message = $_POST['message'];

    $mail = new PHPMailer(true);

    try {
       
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'aswini98964@gmail.com';   
        $mail->Password = 'irlsdzvzqevmnvje';

        
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        
        $mail->setFrom('aswini98964@gmail.com', 'LifeDrop Contact‑Form');

        
        $mail->addReplyTo($email, $name);
       
        $mail->addAddress('aswini98964@gmail.com');

        
        $mail->isHTML(true);
        $mail->Subject = 'New Contact Message from LifeDrop';
        $mail->Body    = "
            <h3>New Contact Form Submission</h3>
            <strong>Name:</strong> $name<br>
            <strong>Email:</strong> $email<br>
            <strong>Message:</strong><br>$message
        ";

        
        $mail->send();

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Message Sent – LifeDrop</title>
  <style>
    body{font-family:Arial,sans-serif;background:#f9f9f9;margin:0;text-align:center}
    nav{background:crimson;padding:15px}
    nav a{color:#fff;margin:0 15px;text-decoration:none;font-weight:bold}
    .box{background:#fff;max-width:600px;margin:60px auto;padding:40px;
         border-radius:10px;box-shadow:0 0 15px rgba(0,0,0,0.1)}
    h2{color:green}
    .btn{display:inline-block;margin-top:20px;padding:10px 20px;
         background:crimson;color:#fff;border-radius:5px;text-decoration:none}
    footer{margin-top:40px;background:#f1f1f1;padding:15px;font-size:14px}
  </style>
</head>
<body>
  <nav>
    <a href="index.html">Home</a>
    <a href="user_register.html">Register</a>
   
    <a href="contact.html">Contact</a>
    <a href="about.html">About</a>
  </nav>

  <div class="box">
    <h2>✅ Message Sent Successfully 📨</h2>
    <p>Thank you for contacting LifeDrop. We'll get back to you soon.</p>
    <a href="index.html" class="btn">Back to Home</a>
  </div>

  <footer>© 2025 LifeDrop | Built with ❤️ for a better world</footer>
</body>
</html>
<?php
    } catch (Exception $e) {
        
        echo "<h2 style='color:red;text-align:center'>❌ Mail Error: {$mail->ErrorInfo}</h2>";
    }
}
?>
