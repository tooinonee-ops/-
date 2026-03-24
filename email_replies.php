<?php
session_start();

if (empty($_SESSION['delivery_id'])) {
    die("يجب تسجيل الدخول كساعي أولاً.");
}

$delivery_name = $_SESSION['delivery_name'];
$delivery_email = $_SESSION['delivery_email'];
$request_id = isset($_GET['request_id']) ? (int)$_GET['request_id'] : 0;

$error = "";
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address = trim($_POST['address']);
    if (empty($_POST['agree'])) {
        $error = "يجب الموافقة على لائحة القوانين.";
    } elseif (empty($address)) {
        $error = "يرجى إدخال العنوان.";
    } else {
        // حفظ الطلب في قاعدة البيانات (مثال)
        include 'db.php';
        $stmt = $conn->prepare("INSERT INTO delivery_requests (request_id, delivery_id, address, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("iis", $request_id, $_SESSION['delivery_id'], $address);
        if ($stmt->execute()) {
            $success = true;
        } else {
            $error = "حدث خطأ أثناء حفظ الطلب.";
        }
        $stmt->close();
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل معلومات التوصيل</title>
    <style>
        body, html {
            font-family: 'Tajawal', sans-serif;
            background-color: #ffffff;
            color: #333;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .content {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        header {
            background-image: url('https://images.unsplash.com/photo-1707332479861-61d26a7500d0?w=700&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHx2aXN1YWwtc2VhcmNofDYzfHx8ZW58MHx8fHx8');
            background-size: cover;
            background-position: center;
            height: 100px;
            width: 100%;
            display: flex;
            justify-content: flex-start;
            align-items: center;
            padding: 0 20px;
            box-sizing: border-box;
            margin-bottom: 40px;
        }
        .home-link {
            text-decoration: none;
            color: #fff;
            font-size: 18px;
            display: inline-flex;
            align-items: center;
        }
        .form-container {
            background: #f5f5f5;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            width: 90%;
            max-width: 500px;
            margin-bottom: 40px;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-top: 15px;
        }
        input[type="text"], input[type="email"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            margin-top: 5px;
        }
        .note {
            background: #fffae6;
            padding: 10px;
            border-left: 5px solid #f1c40f;
            margin-bottom: 15px;
            color: #555;
        }
        .rules {
            display: none;
            background-color: #f0f0f0;
            padding: 10px;
            border-radius: 5px;
            margin-top: 10px;
        }
        .btn {
            margin-top: 20px;
            padding: 10px;
            background: #b87404;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
        }
        .btn:hover {
            background: #c9a908;
        }
        .error, .success {
            text-align: center;
            margin-bottom: 10px;
        }
        .error { color: red; }
        .success { color: green; }
        footer {
            background-color: #b87404; 
            color: #fff;
            padding: 15px 20px;
            font-size: 14px;
            width: 100%;
            box-sizing: border-box;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: auto;
        }
        .footer-content {
            text-align: center;
        }
    </style>
    <script>
        function showRules() {
            document.getElementById('rules').style.display = 'block';
        }
    </script>
</head>
<body>

<div class="content">
<header>
    <div style="margin-right: auto;">
        <a href="delivery_front.php" class="home-link" style="margin-left: 15px; background-color: #b87404; color: #fff; padding: 8px 12px; border-radius: 5px; text-decoration: none;">الطلبات المتاحة</a>
    </div>
</header>


    <div class="form-container">
        <h2>تسجيل معلومات التوصيل</h2>

        <?php if ($error): ?><p class="error"><?= $error ?></p><?php endif; ?>
        <?php if ($success): ?><p class="success">تم إرسال طلبك بنجاح!</p><?php endif; ?>

        <div class="note">
            🕗 ساعات التوصيل: من الساعة 8 صباحًا حتى 1 ظهرًا
        </div>

        <form method="POST">
            <label>اسم الموصل</label>
            <input type="text" value="<?= htmlspecialchars($delivery_name) ?>" readonly>

            <label>البريد الإلكتروني</label>
            <input type="email" value="<?= htmlspecialchars($delivery_email) ?>" readonly>

            <label for="address">العنوان</label>
            <input type="text" id="address" name="address" placeholder="أدخل عنوان التوصيل">

            <label>
                <input type="checkbox" name="agree" value="1"> أوافق على <a href="#" onclick="showRules(); return false;">لائحة القوانين</a>
            </label>

            <div id="rules" class="rules">
                <p>1. الالتزام بساعات التوصيل المحددة.</p>
                <p>2. المحافظة على خصوصية المستفيد.</p>
                <p>3. عدم استغلال الطلبات لأي أغراض شخصية.</p>
                <p>4. إبلاغ الإدارة بأي مشكلة تواجهها أثناء التوصيل.</p>
            </div>

            <button type="submit" class="btn">إرسال الطلب</button>
        </form>
    </div>
</div>

<footer>
    <div class="footer-content">
        جميع الحقوق محفوظة &copy; 2025 - Give & Go
    </div>
</footer>

</body>
</html>
