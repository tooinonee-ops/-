<?php
session_start();
include 'db.php';

if (empty($_SESSION['delivery_id'])) {
    header("Location: login_delivery.php");
    exit;
}

$delivery_id = $_SESSION['delivery_id'];

// استعلام لجلب الطلبات الموافق عليها لهذا الساعي
$query = "SELECT id, address, created_at FROM delivery_requests WHERE delivery_id = ? AND approved = '1'";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $delivery_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>الطلبات الموافق عليها - Give & Go</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body, html { font-family: 'Segoe UI', sans-serif; background-color: #f7fdf9; height: 100%; }
    .container { display: flex; min-height: 100vh; }
    .sidebar {
      width: 250px;
      background-color: #b87404;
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
    main {
      flex: 1;
      padding: 30px;
      overflow-y: auto;
    }
    h2 {
      margin-bottom: 20px;
      color: #c9a908;
    }

    .requests-table {
      width: 100%;
      border-collapse: collapse;
      background-color: white;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      border-radius: 10px;
      overflow: hidden;
    }
    .requests-table th, .requests-table td {
      padding: 15px;
      text-align: center;
      border-bottom: 1px solid #eee;
    }
    .requests-table th {
      background-color: #c9a908;
      color: white;
    }
    .button {
  background-color: #c9a908;
  color: white;
  padding: 8px 14px;
  border: none;
  border-radius: 6px;
  text-decoration: none;
  transition: background-color 0.3s;
}
.button:hover {
  background-color: #27ae60;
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
  <!-- الشريط الجانبي -->
  <div class="sidebar">
    <div class="sidebar-header">
      <div class="sidebar-title">لوحة التحكم</div>
    </div>
    <ul class="sidebar-menu">
      <li class="menu-item" onclick="navigateTo('delivery_front.php')">الصفحة الرئيسية ⛟</li>
      <li class="menu-item" onclick="navigateTo('delivery_profile.php')">الملف الشخصي 👤</li>
      <li class="menu-item active" onclick="navigateTo('delivery_approved_requests.php')">الطلبات الموافق عليها ✅</li>
    </ul>
  </div>

  <!-- المحتوى الرئيسي -->
  <main>
    <h2>الطلبات التي تمت الموافقة عليها</h2>
    <?php if ($result->num_rows > 0): ?>
      <table class="requests-table">
  <tr>
    <th>العنوان</th>
    <th>تاريخ الطلب</th>
    <th>الإجراء</th>
  </tr>
  <?php while($row = $result->fetch_assoc()): ?>
  <tr>
    <td><?= htmlspecialchars($row['address']) ?></td>
    <td><?= htmlspecialchars($row['created_at']) ?></td>
    <td>
      <a href="delivery_shipment.php?id=<?= $row['id'] ?>" class="button">عرض التفاصيل</a>
    </td>
  </tr>
  <?php endwhile; ?>
</table>
    <?php else: ?>
      <p>لا توجد طلبات تمت الموافقة عليها بعد.</p>
    <?php endif; ?>
  </main>
</div>
</body>
</html>
