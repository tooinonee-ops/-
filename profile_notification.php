<?php
session_start();

// تأكد من أن المستخدم مسجّل دخوله
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

include 'db.php';

$userId = (int) $_SESSION['user_id'];

$sql_notifications = "
    SELECT 
        n.notification_message, 
        f.food_name, 
        f.food_type, 
        f.expiry_date
    FROM expiry_notifications n
    JOIN food_items f 
      ON n.food_item_id = f.id
    WHERE f.user_id = ?
    ORDER BY f.expiry_date ASC
";

$stmt = $conn->prepare($sql_notifications);
$stmt->bind_param('i', $userId);
$stmt->execute();
$notifications = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>تنبيهات الصلاحية - Give & Go</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body, html { font-family: 'Segoe UI', sans-serif; background-color: #f7fdf9; height: 100%; margin: 0; }
    .wrapper { display: flex; height: 100vh; }

    .sidebar {
      width: 250px;
      background-color: #11281c;
      color: white;
      padding: 20px 0;
      display: flex;
      flex-direction: column;
    }

    .sidebar-header {
      padding: 0 20px 20px;
      border-bottom: 1px solid rgba(255,255,255,0.2);
      margin-bottom: 20px;
    }

    .sidebar-title {
      font-size: 20px;
      font-weight: bold;
    }

    .sidebar-menu {
      list-style-type: none;
    }

    .menu-item {
      padding: 12px 20px;
      cursor: pointer;
      transition: all 0.3s;
      display: flex;
      align-items: center;
    }

    .menu-item:hover {
      background-color: rgba(255,255,255,0.1);
    }

    .menu-item.active {
      background-color: rgba(255,255,255,0.2);
      border-right: 3px solid white;
    }

    .menu-icon {
      margin-left: 10px;
      font-size: 18px;
    }

    .main-content {
      flex: 1;
      padding: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .notification-container {
      background-color: white;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
      padding: 30px;
      max-width: 800px;
      width: 100%;
    }

    .content {
      text-align: center;
    }

    h2 {
      color: #11281c;
      margin-bottom: 20px;
      text-align: center;
    }

    .notification-box {
      background: #f9f9f9;
      border-right: 5px solid #2ecc71;
      padding: 15px 20px;
      margin-bottom: 15px;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    .notification-box.week-1 { border-color:#e74c3c; background:#fff5f5; }
    .notification-box.week-2 { border-color:#f39c12; background:#fffaf3; }

    .notification-message {
      font-size: 16px;
      color: #444;
      line-height: 1.8;
    }

    .no-notifications {
      background: #ecf9f1;
      padding: 20px;
      border-radius: 10px;
      text-align: center;
      color: #999;
    }

    .snackbar {
      visibility: hidden;
      min-width: 250px;
      max-width: 400px;
      background: #333;
      color: #fff;
      text-align: right;
      border-radius: 8px;
      padding: 16px 24px;
      position: fixed;
      z-index: 9999;
      right: 20px;
      bottom: 30px;
      font-size: 15px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
      transition: all 0.5s ease;
      opacity: 0;
    }

    .snackbar.show {
      visibility: visible;
      opacity: 1;
      bottom: 50px;
    }
  </style>
</head>
<body>
  <div class="wrapper">
  <div class="sidebar">
    <div class="sidebar-header">
      <div class="sidebar-title">القسم</div>
    </div>
    <ul class="sidebar-menu">
  <li class="menu-item">
    <a href="front.php" style="color: white; text-decoration: none; display: flex; justify-content: space-between;">
      <span>الصفحه الرئيسيه</span><span class="menu-icon">⌂</span>
    </a>
  </li>
  <li class="menu-item">
    <a href="profile.php" style="color: white; text-decoration: none; display: flex; justify-content: space-between;">
      <span>الملف الشخصي</span>
    </a>
  </li>
  <li class="menu-item active">
    <a href="profile_notification.php" style="color: white; text-decoration: none; display: flex; justify-content: space-between;">
      <span>انتهاء الصلاحيه</span><span class="menu-icon">📅</span>
    </a>
  </li>
  <li class="menu-item">
    <a href="request_profile.php" style="color: white; text-decoration: none; display: flex; justify-content: space-between;">
      <span>الطلبات</span><span class="menu-icon">📋</span>
    </a>
  </li>
  <li class="menu-item">
    <a href="email_replies.php" style="color: white; text-decoration: none; display: flex; justify-content: space-between;">
      <span>ردود الإيميل</span><span class="menu-icon">📧</span>
    </a>
  </li>
  <li class="menu-item">
    <a href="contact-us.php" style="color: white; text-decoration: none; display: flex; justify-content: space-between;">
      <span>المساعدة</span><span class="menu-icon">❓</span>
    </a>
  </li>
</ul>

  </div>

    <div class="main-content">
      <div class="notification-container">
        <div class="content">
          <h2>تنبيهات الصلاحية</h2>
          <?php if (empty($notifications)): ?>
            <div class="no-notifications">لا توجد تنبيهات حالياً.</div>
          <?php else: foreach ($notifications as $note): 
              $expiry=new DateTime($note['expiry_date']); $now=new DateTime(); $days=(int)$now->diff($expiry)->format('%r%a');
              $class=$days<=7?($days<=1?'week-1':'week-2'):'';
          ?>
            <div class="notification-box <?= $class ?>">
              <div class="notification-message">
                <strong>اسم الأكل:</strong> <?= htmlspecialchars($note['food_name']) ?><br>
                <strong>النوع:</strong> <?= htmlspecialchars($note['food_type']) ?><br>
                <strong>الانتهاء:</strong> <?= $days<0?'منتهي':"باقي {$days} يوم" ?><br>
                <strong>تنبيه:</strong> <?= htmlspecialchars($note['notification_message']) ?>
              </div>
            </div>
          <?php endforeach; endif; ?>
        </div>
      </div>
    </div>
  </div>
  <div id="snackbar" class="snackbar"></div>
  <script>
    function navigateTo(link){ window.location.href=link; }
    function showSnackbar(msg) {
      const sb=document.getElementById('snackbar'); sb.textContent=msg; sb.classList.add('show'); setTimeout(()=>sb.classList.remove('show'),5000);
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
    <?php foreach ($notifications as $note):
      $expiry=new DateTime($note['expiry_date']); $now=new DateTime(); $d=(int)$now->diff($expiry)->format('%r%a');
      if(in_array($d,[14,7,5,3,1])){
        $msg="صلاحية المنتج '".addslashes($note['food_name'])."' ستنتهي خلال {$d} يوم!";
        echo "showSnackbar('{$msg}');";
      }
    endforeach; ?>
  </script>
</body>
</html>