<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name       = $_POST['name'];
    $email      = $_POST['email'];
    $phone      = $_POST['phone'];
    $blood_group= $_POST['blood_group'];  
    $age        = $_POST['age'];
    $gender     = $_POST['gender'];
    $address    = $_POST['address'];
    $city       = $_POST['city'];
    $state      = $_POST['state'];
    $pincode    = $_POST['pincode'];
    $role       = $_POST['role'];
    $password   = $_POST['password'];

    // Default values for new donor
    $credits = 0;
    $units = 1;
    $last_donated = date("Y-m-d");

    $conn = new mysqli("localhost", "root", "", "lifedrop");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    //  Insert with correct table columns
    $sql = "INSERT INTO donors 
            (name, email, phone, blood_group, age, gender, address, city, state, pincode, role, password, credits, units, last_donated)
            VALUES 
            ('$name', '$email', '$phone', '$blood_group', '$age', '$gender', '$address', '$city', '$state', '$pincode', '$role', '$password', '$credits', '$units',' $last_donated')";

    if ($conn->query($sql) === TRUE) {
        if ($role === 'Receiver') {
            header("Location: check_stock.php"); 
            exit();
        } else {
            // ✅ Donor gets initial 10 credits
            $updateCredits = "UPDATE donors SET credits = credits + 10 WHERE email = '$email'";
            $conn->query($updateCredits);

            header("Location: thankyou.html");
            exit();
        }
    } else {
        echo "<h2 style='color: red; text-align: center;'>❌ Error: " . $conn->error . "</h2>";
    }

    $conn->close();
}
?>