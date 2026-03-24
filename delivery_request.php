<?php
session_start();

// التحقق من وجود user_id في الجلسة
// التحقق من وجود delivery_id في الجلسة (للساعي)
if (empty($_SESSION['delivery_id'])) {
  die("يجب تسجيل الدخول أولاً.");
}
$delivery_id = (int)$_SESSION['delivery_id'];


// الاتصال بقاعدة البيانات
include 'db.php';

// استعلام الطلبات مع جلب نوع التبرع من جدول donations
$sql = "SELECT r.*, d.type AS donation_type 
        FROM requests r 
        JOIN donations d ON r.donation_id = d.id 
        LEFT JOIN delivery_requests dr ON r.id = dr.request_id 
        WHERE dr.id IS NULL";
$res = $conn->query($sql);
$requests = $res->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>طلبات العملاء</title>
  <style>
    body, html {
      font-family: 'Tajawal', sans-serif;
      background-color: #ffffff;
      color:#333;
      margin:0;
      padding:0;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }
    .container {
      display: flex;
      flex: 1;
    }
    .content {
      flex:1;
      display:flex;
      flex-direction:column;
      align-items:center;
    }
    header {
      background-image: url('https://images.unsplash.com/photo-1707332479861-61d26a7500d0?w=700&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHx2aXN1YWwtc2VhcmNofDYzfHx8ZW58MHx8fHx8');
      background-size:cover;
      background-position:center;
      height:100px;
      width:100%;
      display:flex;
      justify-content:flex-start;
      align-items:center;
      padding:0 20px;
      box-sizing:border-box;
      margin-bottom:40px;
    }
    .home-link {
      text-decoration:none;
      color:#fff;
      font-size:18px;
      display:inline-flex;
      align-items:center;
    }
    .home-link span {
      font-size:20px;
      margin-right:8px;
    }
    .card-container {
      display:grid;
      grid-template-columns:repeat(auto-fit, minmax(300px,1fr));
      gap:20px;
      width:90%;
      max-width:1200px;
      margin:0 auto 40px auto;
      direction:rtl;
    }
    .card {
      background: #f5f5f5;
      border-radius: 8px;
      padding: 20px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }
    .description {
      margin-bottom:10px;
      flex-grow:1;
      color:#555;
    }
    .button {
      background:#b87404;
      color:white;
      padding:10px 15px;
      text-decoration:none;
      border-radius:5px;
      display:inline-block;
      margin-top:10px;
    }
    .button:hover {
      background:#c9a908;
    }
    footer {
      background-color:#b87404;
      color:#fff;
      padding:15px 20px;
      font-size:14px;
      width:100%;
      box-sizing:border-box;
      display:flex;
      justify-content:center;
      align-items:center;
      margin-top:auto;
    }
    .footer-content {
      text-align:center;
    }
  </style>
</head>
<body>

  <div class="content">
  <header>
    <div style="margin-right: auto;">
        <a href="delivery_profile.php" class="home-link" style="margin-left: 15px; background-color: #b87404; color: #fff; padding: 8px 12px; border-radius: 5px; text-decoration: none;"> الصفحة الشخصيه</a>
    </div>
</header>



    <div class="card-container">
      <?php foreach ($requests as $req): ?>
        <div class="card">
          <div class="description">العنوان: <?= htmlspecialchars($req['address']) ?></div>
          <div class="description">نوع الطلب: <?= htmlspecialchars($req['donation_type']) ?></div>
          <a class="button" href="delivery_request.php?request_id=<?= (int)$req['id'] ?>">تقديم طلب توصيل</a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <footer>
    <div class="footer-content">
      جميع الحقوق محفوظة &copy; 2025 - Give & Go
    </div>
  </footer>
</body>
</html>
