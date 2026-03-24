<?php
include 'db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = trim($_POST["name"]);
    $email    = trim($_POST["email"]);
    $phone    = trim($_POST["phone"]);
    $address  = trim($_POST["address"]);
    $password_raw = $_POST["password"];
    $password = password_hash($password_raw, PASSWORD_BCRYPT);

    // التحقق من البيانات
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (!preg_match("/^[0-9]{9}$/", $phone)) {
        $error = "Phone number must be exactly 9 digits.";
    } elseif (!preg_match("/^\d{6}$/", $password_raw)) {
        $error = "Password must be exactly 6 digits.";
    } elseif (empty($name) || empty($email) || empty($phone) || empty($address)) {
        $error = "Please fill in all fields.";
    } else {
        $sql = "INSERT INTO delivery_persons (full_name, email, phone, address, password) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssss", $name, $email, $phone, $address, $password);

        if ($stmt->execute()) {
            header("Location: login_delivery.php");
            exit();
        } else {
            $error = "Registration error: " . $stmt->error;
        }
        $stmt->close();
    }
}

$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delivery Sign Up</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap');
        body {
            display: flex;
            height: 100vh;
            background: linear-gradient(to right, #5C4033, #FFD700);
            align-items: center;
            justify-content: center;
            font-family: 'Poppins', sans-serif;
        }
        .container {
            display: flex;
            width: 900px;
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        .image-section {
            width: 50%;
            background: url('https://i.pinimg.com/474x/8d/aa/d8/8daad8a46533a9861e12a3c899a752c6.jpg') center/cover no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            padding: 30px;
        }
        .image-text {
            text-align: center;
        }
        .image-text h1 {
            font-size: 36px;
            text-shadow: 2px 2px 5px rgba(0,0,0,0.5);
        }
        .form-section {
            width: 50%;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .form-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }
        .logo {
            width: 50px;
            height: 50px;
            border-radius: 15%;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        form input {
            width: 100%;
            border: none;
            border-bottom: 1px solid black;
            background-color: transparent;
            padding: 5px;
            color: #51966A;
            outline: none;
        }
        button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 5px;
            background: #2F4F4F;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }
        .or {
            text-align: center;
            font-weight: bold;
            color: #555;
        }
        .error {
            color: red;
            text-align: center;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="image-section">
    </div>
    <div class="form-section">
        <div class="form-header">
            <img src="logo.png" class="logo" alt="Logo">
            <h2>Sign up (Delivery)</h2>
        </div>
        <form action="register_delivery.php" method="POST">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="text" name="phone" placeholder="Phone Number" required>
            <input type="text" name="address" placeholder="Address" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Register Now →</button>

            <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>

            <div class="or">or</div>
            <a href="login_delivery.php"><button type="button">Go to Login</button></a>
        </form>
    </div>
</div>
</body>
</html>
