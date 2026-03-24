<?php
session_start();
include 'db.php'; // تأكد من أن هذا الملف ينشئ الاتصال بـ $conn باستخدام mysqli

// التحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    $current = urlencode($_SERVER['REQUEST_URI']);
    header("Location: login.php?redirect=$current");
    exit;
}

// الحصول على معرف التبرع
$donation_id = isset($_GET['id']) ? intval($_GET['id']) : null;
if (!$donation_id) {
    die("معرف التبرع غير موجود.");
}

// جلب بيانات التبرع
$donation_stmt = $conn->prepare("SELECT description FROM donations WHERE id = ?");
$donation_stmt->bind_param("i", $donation_id);
$donation_stmt->execute();
$donation_stmt->store_result();

if ($donation_stmt->num_rows === 0) {
    $donation_stmt->close();
    die("التبرع غير موجود.");
}

$donation_stmt->bind_result($description);
$donation_stmt->fetch();
$donation_stmt->close();

// جلب بيانات المستخدم
$user_id = $_SESSION['user_id'];
$user_stmt = $conn->prepare("SELECT name, email FROM persone WHERE id = ?");
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user_stmt->store_result();

if ($user_stmt->num_rows === 0) {
    $user_stmt->close();
    die("المستخدم غير موجود.");
}

$user_stmt->bind_result($name, $email);
$user_stmt->fetch();
$user_stmt->close();

// معالجة إرسال الطلب
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address = trim($_POST['address']);

    $insert_stmt = $conn->prepare(
      "INSERT INTO requests (donation_id, user_id, name, email, address) VALUES (?, ?, ?, ?, ?)"
  );
  $insert_stmt->bind_param("iisss", $donation_id, $user_id, $name, $email, $address);
  
    $insert_stmt->execute();
    $insert_stmt->close();

    echo "<script>alert('تم إرسال الطلب بنجاح!'); window.location.href='thank_you_needy.html';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>طلب التبرع</title>
  <style>
    body, html { font-family: 'Tajawal', sans-serif; background-color: #ffffff; color:#333; margin:0; padding:0; }
    .container { max-width: 600px; margin: auto; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
    h2 { color: #27ae60; margin-bottom: 20px; }
    label { display: block; margin-top: 15px; color: #333; }
    input[type="text"], textarea { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 5px; }
    .button { margin-top: 20px; background-color: #27ae60; color: white; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; }
    .button:hover { background-color: #1e8449; }
    .container { display: flex; min-height:100vh; }
    .sidebar { width:300px; background:#2ecc71; color:#fff; padding:20px; box-sizing:border-box; overflow-y:auto; }
    .sidebar h3, .sidebar h4 { margin-bottom:10px; color:#fff; }
    .sidebar .rec-section { margin-bottom:20px; }
    .sidebar .rec-cards { display: grid; grid-template-columns: 1fr; gap: 10px; max-height: 300px; overflow-y: auto; padding-right: 5px; }
    .sidebar .card { background:#27ae60; border-radius:8px; padding:10px; color:#fff; text-align:center; }
    .sidebar .card a { text-decoration:none; }
    .content { flex:1; display:flex; flex-direction:column; align-items:center; }
    header {
      background-image: url('https://images.unsplash.com/photo-1545431619-92b140e1d334?q=80&w=2340&auto=format&fit=crop&ixlib=rb-4.0.3');
      background-size:cover; background-position:center; height:100px; width:100%;
      display:flex; justify-content:flex-start; align-items:center; padding:0 20px;
      box-sizing:border-box; margin-bottom:20px;
    }
    .home-link { text-decoration:none; color:#fff; font-size:18px; display:inline-flex; align-items:center; }
    .home-link span { font-size:20px; margin-right:8px; }

    .form-container {
      width: 90%; max-width: 600px; background: #fff; padding: 25px; border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1); margin-bottom: 40px; box-sizing: border-box;
    }

    .form-container h2 { color: #27ae60; margin-bottom: 20px; }
    label { display: block; margin-top: 15px; color: #333; }
    input[type="text"], textarea {
      width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 5px;
    }
    .button {
      margin-top: 20px; background-color: #27ae60; color: white; padding: 10px 15px;
      border: none; border-radius: 5px; cursor: pointer;
    }
    .button:hover { background-color: #1e8449; }
    .error { color: red; margin-top: 10px; }
    footer {
      background-color:#27ae60; color:#fff; padding:15px 20px; font-size:14px;
      width:100%; box-sizing:border-box; display:flex; justify-content:center; align-items:center; margin-top:auto;
    }
  </style>
</head>
<body>
<header>
    <a href="front.php" class="home-link"><span>🏠</span> الرجوع</a>
</header>

<div class="container">
  <div class="content">
    <!-- العنوان يظهر أولاً -->
    <div class="form-container">
      <h2>طلب التبرع</h2>
      <p><?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?></p>

      <form method="POST">
        <label>الاسم:</label>
        <input type="text" value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>" readonly>

        <label>الإيميل:</label>
        <input type="text" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" readonly>

        <label for="address">العنوان (اكتبه هنا):</label>
        <textarea name="address" id="address" rows="3" required></textarea>

        <button class="button" type="submit">تأكيد الطلب</button>
      </form>
    </div>
  </div>
</div>

<footer>
  <div class="footer-content">جميع الحقوق محفوظة &copy; <?= date('Y') ?></div>
</footer>
</body>
</html>
