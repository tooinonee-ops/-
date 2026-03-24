<?php
session_start();

include 'db.php';

$user_id = $_SESSION["user_id"] ?? null; // استخدام null coalesce لتفادي التحذيرات

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // معالجة إضافة عنصر جديد
  $name = $_POST["food-name"];
  $type = $_POST["food-type"];
  $expiry = $_POST["expiry-date"];
  
  // فقط إذا كان المستخدم مسجلاً، نقوم بإضافة العنصر
  if ($name && $type && $expiry && $user_id) {
      $stmt = $conn->prepare("INSERT INTO food_items (food_name, food_type, expiry_date, user_id) VALUES (?, ?, ?, ?)");
      $stmt->bind_param("sssi", $name, $type, $expiry, $user_id);
      $stmt->execute();

      // الحصول على ID العنصر المضاف
      $food_item_id = $stmt->insert_id;

      // إدخال إشعار انتهاء الصلاحية
      $notification_message = "ينتهي العنصر '$name' في $expiry";
      $notification_date = date("Y-m-d");

      $notif_stmt = $conn->prepare("INSERT INTO expiry_notifications (food_item_id, notification_message, notification_date) VALUES (?, ?, ?)");
      $notif_stmt->bind_param("iss", $food_item_id, $notification_message, $notification_date);
      $notif_stmt->execute();

      // إغلاق البيان الثاني
      $notif_stmt->close();
  }
}


// إذا كان المستخدم مسجل دخول نستعلم عن العناصر الخاصة به
$food_items = [];
if ($user_id) {
    $result = $conn->query("SELECT * FROM food_items WHERE user_id = $user_id ORDER BY expiry_date ASC");
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $food_items[] = $row;
        }
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>تتبع الصلاحية</title>
  <style>
    /* تنسيقات الصفحة كما لديك */
    * {
      box-sizing: border-box;
      padding: 0;
      margin: 0;
    }
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f9f9f9;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }
    main {
      display: flex;
      justify-content: space-between;
      padding: 30px;
      gap: 20px;
      width: 90%;
      max-width: 1200px;
      margin: 20px auto;
      flex-grow: 1;
    }
    .form-section, .list-section {
      background-color: white;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 3px 10px rgba(0,0,0,0.08);
    }
    .form-section {
      width: 30%;
    }
    .form-section input,
    .form-section select,
    .form-section button {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: 1px solid #ddd;
      border-radius: 8px;
      font-size: 14px;
    }
    .form-section button {
      background-color: #27ae60;
      color: white;
      border: none;
      cursor: pointer;
      font-weight: bold;
    }
    .form-section button:hover {
      background-color: #219150;
    }
    .list-section {
      width: 65%;
    }
    .food-card {
      border: 1px solid #ddd;
      border-right: 8px solid;
      padding: 15px;
      border-radius: 8px;
      margin-bottom: 15px;
      background-color: #fdfdfd;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .food-info {
      display: flex;
      flex-direction: column;
    }
    .food-name {
      font-weight: bold;
      font-size: 18px;
    }
    .expiry {
      margin-top: 5px;
      font-size: 14px;
    }
    .expired {
      border-right-color: #e74c3c;
      background-color: #fceaea;
    }
    .near-expiry {
      border-right-color: #f39c12;
      background-color: #fff9e5;
    }
    .valid {
      border-right-color: #2ecc71;
      background-color: #eafaf1;
    }
    .label {
      font-size: 12px;
      padding: 4px 8px;
      border-radius: 5px;
      background-color: #ddd;
      margin-top: 5px;
      display: inline-block;
    }
    header {
      background-image: url(https://i.pinimg.com/474x/c7/df/90/c7df90442de19c78119c67eaec31468a.jpg);
      background-size: cover;
      background-position: center;
      height: 100px;
      width: 100%;
      display: flex;
      justify-content: flex-end;
      align-items: center;
      padding: 0 20px;
      box-sizing: border-box;
      margin-bottom: 20px;
    }
    footer {
      background-color: #27ae60;
      color: #fff;
      padding: 15px 20px;
      font-size: 14px;
      width: 100%;
      box-sizing: border-box;
      display: flex;
      justify-content: center;
      align-items: center;
      margin-top: auto;
      text-align: center;
    }
    .home-link {
      text-decoration: none;
      color: #fff;
      font-size: 18px;
      display: inline-flex;
      align-items: center;
      margin-left: auto;
    }
    .home-link span {
      font-size: 20px;
      margin-left: 8px;
    }
    .footer-content {
      text-align: center;
    }
    .login-message {
      text-align: center;
      color: #e74c3c;
      font-size: 18px;
      margin-top: 50px;
    }
  </style>
</head>
<body>
  <header>
    <a href="front.php" class="home-link"><span>🏠</span></a>
  </header>

  <main>
    <div class="form-section">
      <h3>إضافة عنصر جديد</h3>
      <form method="POST">
        <input type="text" name="food-name" placeholder="اسم العنصر" required />
        <select name="food-type" required>
          <option value="">اختر الفئة</option>
          <option value="منتجات ألبان">منتجات ألبان</option>
          <option value="لحوم">لحوم</option>
          <option value="أطعمة جاهزة">أطعمة جاهزة</option>
          <option value="خضار وفواكه">خضار وفواكه</option>
        </select>
        <input type="date" name="expiry-date" required />
        <button type="submit">إضافة العنصر</button>
      </form>
    </div>

    <div class="list-section">
      <h3>العناصر المضافة</h3>
      <?php if (!$user_id): ?>
          <div class="login-message">
            يجب عليك تسجيل الدخول لمشاهدة العناصر الخاصة بك.<br>
            <a href="login.php">انتقل إلى صفحة تسجيل الدخول</a>
          </div>
      <?php else: ?>
          <?php
          date_default_timezone_set("Asia/Riyadh");
          $today = new DateTime();
          foreach ($food_items as $food) {
              $expiry = new DateTime($food['expiry_date']);
              $diff = (int)$today->diff($expiry)->format("%r%a");
              $class = "";
              $status = "";

              if ($diff < 0) {
                  $class = "expired";
                  $status = "منتهي الصلاحية";
              } elseif ($diff <= 7) {
                  $class = "near-expiry";
                  $status = "ينتهي خلال $diff يوم";
              } else {
                  $class = "valid";
                  $status = "صالح - باقي $diff يوم";
              }

              echo "<div class='food-card $class'>
                      <div class='food-info'>
                        <span class='food-name'>{$food['food_name']}</span>
                        <span class='label'>{$food['food_type']}</span>
                        <span class='expiry'>تاريخ الصلاحية: {$food['expiry_date']}</span>
                      </div>
                      <span>$status</span>
                    </div>";
          }
          ?>
      <?php endif; ?>
    </div>
  </main>

  <footer>
    <div class="footer-content">
      جميع الحقوق محفوظة &copy; 2025 - Give & Go
    </div>
  </footer>
</body>
</html>