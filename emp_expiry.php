<?php
session_start();
include "db.php";

// التحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$query = "SELECT name, email, message, reply FROM content_us ORDER BY id DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>ردود الإيميل - Give & Go</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body, html { font-family: 'Segoe UI', sans-serif; background-color: #f7fdf9; height: 100%; }
    .container { display: flex; min-height: 100vh; }

    .sidebar {
      width: 250px; background-color: #11281c; color: white; padding: 20px 0; display: flex; flex-direction: column;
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

    h2 { color: #11281c; margin-bottom: 20px; }

    .reply-card {
      background-color: white;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      margin-bottom: 20px;
      padding: 20px;
    }
    .reply-card p {
      margin: 8px 0;
      color: #333;
      font-size: 15px;
    }
    .reply-card strong {
      color: #11281c;
    }

  </style>
  <script>
    function navigateTo(link) {
      window.location.href = link;
    }

    document.addEventListener('DOMContentLoaded', function() {
      const menuItems = document.querySelectorAll('.menu-item');
      const currentPage = window.location.pathname.split('/').pop();

      menuItems.forEach(item => {
        item.classList.remove('active');
        const itemPage = item.getAttribute('onclick').match(/'(.*?)'/)[1];
        if (itemPage === currentPage) {
          item.classList.add('active');
        }
      });
    });
  </script>
</head>
<body>
<div class="container">
  <div class="sidebar">
    <div class="sidebar-header">
      <div class="sidebar-title">القسم</div>
    </div>
    <ul class="sidebar-menu">
      <li class="menu-item" onclick="navigateTo('front.php')"><span>الصفحه الرئيسيه</span><span class="menu-icon">⌂</span></li>
      <li class="menu-item" onclick="navigateTo('profile.php')"><span>الملف الشخصي</span></li>
      <li class="menu-item" onclick="navigateTo('profile_notification.php')"><span>انتهاء الصلاحيه</span><span class="menu-icon">📅</span></li>
      <li class="menu-item" onclick="navigateTo('request_profile.php')"><span>الطلبات</span><span class="menu-icon">📋</span></li>
      <li class="menu-item active" onclick="navigateTo('email_replies.php')"><span>ردود الإيميل</span><span class="menu-icon">📧</span></li>
      <li class="menu-item" onclick="navigateTo('contact-us.php')"><span>المساعدة</span><span class="menu-icon">❓</span></li>
    </ul>
  </div>

  <main>
    <h2>ردود الإيميل</h2>

    <?php while($row = $result->fetch_assoc()): ?>
      <div class="reply-card">
        <p><strong>الاسم:</strong> <?= htmlspecialchars($row['name']) ?></p>
        <p><strong>البريد الإلكتروني:</strong> <?= htmlspecialchars($row['email']) ?></p>
        <p><strong>الرسالة:</strong> <?= nl2br(htmlspecialchars($row['message'])) ?></p>
        <p><strong>الرد:</strong> <?= $row['reply'] ? nl2br(htmlspecialchars($row['reply'])) : '<em>لم يتم الرد بعد</em>' ?></p>
      </div>
    <?php endwhile; ?>

  </main>
</div>
</body>
</html>
