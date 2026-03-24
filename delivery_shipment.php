<?php
session_start();
include("db.php");

if (empty($_SESSION['delivery_id'])) {
    header("Location: login_delivery.php");
    exit;
}

$delivery_id = $_SESSION['delivery_id'];

$query = "SELECT full_name, email, phone, address, created_at FROM delivery_persons WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $delivery_id);
$stmt->execute();
$stmt->bind_result($full_name, $email, $phone, $address, $created_at);
$stmt->fetch();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>ملف الساعي - Give & Go</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body, html { font-family: 'Segoe UI', sans-serif; background-color: #f7fdf9; height: 100%; }
    .container { display: flex; min-height: 100vh; }
    .sidebar {
      width: 250px; background-color: #b87404; color: white; padding: 20px 0; display: flex; flex-direction: column;
    }
    .sidebar-header { padding: 0 20px 20px; border-bottom: 1px solid rgba(255,255,255,0.2); margin-bottom: 20px; }
    .sidebar-title { font-size: 20px; font-weight: bold; }
    .sidebar-menu { list-style-type: none; }
    .menu-item {
      padding: 12px 20px; cursor: pointer; transition: all 0.3s; display: flex; align-items: center;
    }
    .menu-item:hover { background-color: rgba(255,255,255,0.1); }
    .menu-item.active { background-color: rgba(255,255,255,0.2); border-right: 3px solid white; }
    .menu-icon { margin-left: 10px; font-size: 18px; }
    main { flex: 1; padding: 30px; overflow-y: auto; }
    h2 { margin-bottom: 20px; color: #b87404; }

    .profile-card {
      background-color: white;
      border-radius: 25px;
      box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
      overflow: hidden;
      max-width: 600px;
      margin: auto;
    }
    .profile-header img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      display: block;
    }
    .profile-body {
      padding: 30px;
      text-align: center;
    }
    .profile-body h2 {
      font-size: 24px;
      color: #c9a908;
      margin-bottom: 20px;
    }
    .profile-info p {
      font-size: 16px;
      color: #444;
      margin: 10px 0;
    }
  </style>
  <script>
    function navigateTo(link) {
      window.location.href = link;
    }
  </script>
</head>
<body>
<div class="container">
  <div class="sidebar">
    <div class="sidebar-header">
      <div class="sidebar-title">لوحة التحكم</div>
    </div>
    <ul class="sidebar-menu">
  <li class="menu-item" onclick="navigateTo('delivery_front.php')">الصفحة الرئيسية ⛟</li>
  <li class="menu-item active" onclick="navigateTo('delivery_profile.php')">الملف الشخصي 👤</li>
  <li class="menu-item" onclick="navigateTo('delivery_approved_requests.php')">الطلبات الموافق عليها ✅</li>
</ul>
  </div>

  <main>
    <div class="profile-card">
      <div class="profile-header">
        <img src="https://i.pinimg.com/474x/8d/aa/d8/8daad8a46533a9861e12a3c899a752c6.jpg" alt="صورة الغلاف">
      </div>
      <div class="profile-body">
        <h2>ملف الساعي</h2>
        <div class="profile-info">
          <p><strong>الاسم:</strong> <?= htmlspecialchars($full_name) ?></p>
          <p><strong>البريد الإلكتروني:</strong> <?= htmlspecialchars($email) ?></p>
          <p><strong>رقم الجوال:</strong> <?= htmlspecialchars($phone) ?></p>
          <p><strong>العنوان:</strong> <?= htmlspecialchars($address) ?></p>
          <p><strong>تاريخ التسجيل:</strong> <?= htmlspecialchars($created_at) ?></p>
        </div>
      </div>
    </div>
  </main>
</div>
</body>
</html>
