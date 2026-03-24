<?php
include 'db.php'; // الاتصال بقاعدة البيانات

session_start(); // بدء الجلسة

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if (empty($email) || empty($password)) {
        $error = "يرجى ملء جميع الحقول.";
    } else {
        $sql = "SELECT * FROM delivery_persons WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($user = $result->fetch_assoc()) {
            if (password_verify($password, $user["password"])) {
                $_SESSION["delivery_id"] = $user["id"];
                $_SESSION["delivery_name"] = $user["full_name"];
                $_SESSION["delivery_email"] = $user["email"];
                header("Location: delivery_front.php");
                exit();
            } else {
                $error = "كلمة المرور غير صحيحة.";
            }
        } else {
            $error = "لا يوجد حساب ساعي بهذا البريد الإلكتروني.";
        }

        $stmt->close();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل دخول الساعي</title>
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
    <div class="image-section"></div>
    <div class="form-section">
        <div class="form-header">
            <img src="logo.png" class="logo" alt="Logo">
            <h2>تسجيل دخول الساعي</h2>
        </div>
        <form method="POST" action="">
            <input type="email" name="email" placeholder="البريد الإلكتروني" required>
            <input type="password" name="password" placeholder="كلمة المرور" required>
            <button type="submit">دخول →</button>

            <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>

            <div class="or">أو</div>
            <a href="register_delivery.php"><button type="button">تسجيل كساعي</button></a>
        </form>
    </div>
</div>
</body>
</html>
