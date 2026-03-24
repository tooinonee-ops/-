<?php
session_start();
include 'db.php';

// --- 1. جلب بيانات المتبرع من جدول persone ---
$userId = $_SESSION['user_id'] ?? null;  // تأكد من أنك تحفظ user_id عند تسجيل الدخول
$donor = [
    'name'    => '',
    'email'   => '',
    'address' => ''
];
if ($userId) {
    $stmt = $conn->prepare("SELECT name, email, address FROM persone WHERE id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        $donor = $row;
    }
    $stmt->close();
}

// --- 2. جلب قائمة التبرعات من جدول donations (للإحصائيات أو أي استخدام مستقبلي) ---
$donations = [];
$result = $conn->query("SELECT * FROM donations ORDER BY donation_date DESC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $donations[] = $row;
    }
    $result->free();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>منصة التبرعات الخيرية</title>
  <style>
    /* --- أنماط CSS كما في الملف الأصلي --- */
    :root {
      --primary-color: #2ecc71;
      --secondary-color: #f8f9fa;
      --text-color: #333;
      --light-text: #777;
    }
    body {
      font-family: 'Tajawal', 'Segoe UI', sans-serif;
      background-color: #f5f5f5;
      color: var(--text-color);
      margin: 0; padding: 0; line-height: 1.6;
    }
    .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
    header {
      background-image: url('https://plus.unsplash.com/premium_photo-1701462777886-a72962ce254f?w=700&auto=format&fit=crop&q=60');
      background-size: cover; background-position: center; height: 100px; position: relative;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .home-link {
  text-decoration: none;
  color: #2ecc71;
  font-size: 18px;
  display: inline-flex;
  align-items: center;
  position: absolute;
  top: 10px;
  right: 20px;
}

    .home-link span { font-size: 20px; margin-left: 8px; }
    .overlay-text {
      position: absolute; top: 50%; left: 50%;
      transform: translate(-50%, -50%);
      color: white; font-size: 28px; font-weight: bold; text-align: center; z-index: 2;
    }
    .donation-cards {
      display: grid; grid-template-columns: repeat(auto-fill,minmax(350px,1fr));
      gap: 30px; margin-top: 40px;
    }
    .donation-card {
      background: white; border-radius: 10px; overflow: hidden;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1); transition: transform .3s ease;
    }
    .donation-card:hover { transform: translateY(-10px); }
    .card-image { height: 200px; overflow: hidden; }
    .card-image img {
      width: 100%; height: 100%; object-fit: cover;
      transition: transform .5s ease;
    }
    .donation-card:hover .card-image img { transform: scale(1.05); }
    .card-content { padding: 20px; }
    .card-title { font-size: 1.5rem; margin: 0 0 10px; color: var(--primary-color); }
    .card-description { color: var(--light-text); margin-bottom: 15px; }
    .card-date {
      display: inline-block; background: var(--primary-color); color: white;
      padding: 5px 10px; border-radius: 5px; font-weight: bold;
      margin-bottom: 15px;
    }
    .card-location {
      display: flex; align-items: center; color: var(--light-text);
      margin-bottom: 15px;
    }
    .card-location svg { margin-left: 5px; }
    .donate-btn {
      display: inline-block; background: var(--primary-color); color: white;
      padding: 10px 20px; border-radius: 5px; text-decoration: none; font-weight: bold;
      transition: background .3s ease;
    }
    .donate-btn:hover { background: #27ae60; }
    .divider { border: none; height: 1px; background: #eee; margin: 40px 0; }
    .add-donation {
      background: white; padding: 30px; border-radius: 10px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1); margin-top: 50px;
    }
    .add-donation h2 { margin-top: 0; color: var(--primary-color); }
    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
    .form-group input,
    .form-group textarea,
    .form-group select {
      width: 100%; padding: 10px; border: 1px solid #ddd;
      border-radius: 5px; font-family: inherit;
    }
    .form-group textarea { min-height: 100px; }
    .submit-btn {
      background: var(--primary-color); color: white; border: none;
      padding: 12px 25px; border-radius: 5px; cursor: pointer;
      font-weight: bold; font-size: 16px; transition: background .3s ease;
    }
    .submit-btn:hover { background: #27ae60; }
    footer {
      background: white; text-align: center; padding: 20px; margin-top: 50px;
      box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
    }
    @media (max-width: 768px) {
      .donation-cards { grid-template-columns: 1fr; }
      .header-content { flex-direction: column; text-align: center; }
    }
  </style>
</head>
<body>

<header>
  <a href="front.php" class="home-link"><span>🏠</span></a>
  <div class="overlay-text">
    ما الذي ترغب في التبرع به؟
  </div>
</header>

<div class="container">
  
  <!-- بطاقات التبرعات (ثابتة) -->
  <div class="donation-cards">
    <!-- تبرع 1 -->
    <div class="donation-card">
      <div class="card-image">
        <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=700&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8Zm9vZHxlbnwwfHwwfHx8MA%3D%3D" alt="تبرع غذائي">
      </div>
      <div class="card-content">
        <h3 class="card-title">تبرع غذائي</h3>
        <p class="card-description">تبرع بمواد غذائية للمحتاجين والأسر العفيفة في منطقتك.</p>
        <span class="card-date">غذاء</span>
        <div class="card-location">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
            <circle cx="12" cy="10" r="3"></circle>
          </svg>
          السعودية
        </div>
        <a href="#" class="donate-btn">معاً لمجتمع أفضل</a>
      </div>
    </div>
    <!-- تبرع 2 -->
    <div class="donation-card">
      <div class="card-image">
        <img src="https://plus.unsplash.com/premium_photo-1673125287084-e90996bad505?w=700&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NDl8fGNsb3RoaW5nfGVufDB8fDB8fHww" alt="تبرع ملابس">
      </div>
      <div class="card-content">
        <h3 class="card-title">تبرع ملابس</h3>
        <p class="card-description">تبرع بملابس جديدة أو مستعملة بحالة جيدة للأطفال والعائلات المحتاجة.</p>
        <span class="card-date">ملبس</span>
        <div class="card-location">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
            <circle cx="12" cy="10" r="3"></circle>
          </svg>
          السعودية
        </div>
        <a href="#" class="donate-btn">معاً لمجتمع أفضل</a>
      </div>
    </div>
    <!-- تبرع 3 -->
    <div class="donation-card">
      <div class="card-image">
        <img src="https://images.unsplash.com/photo-1529653762956-b0a27278529c?w=700&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8OHx8cGhvbmV8ZW58MHx8MHx8fDA%3D" alt="تبرع أجهزة">
      </div>
      <div class="card-content">
        <h3 class="card-title">تبرع بالأجهزة</h3>
        <p class="card-description">ساهم في توفير الأجهزة للمحتاجين.</p>
        <span class="card-date">أجهزة</span>
        <div class="card-location">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
            <circle cx="12" cy="10" r="3"></circle>
          </svg>
          السعودية
        </div>
        <a href="#" class="donate-btn">معاً لمجتمع أفضل</a>
      </div>
    </div>
  </div>
  
  <hr class="divider">
  
  <!-- نموذج إضافة تبرع -->
  <div class="add-donation">
    <h2>أضف تبرع جديد</h2>
    <form action="save_donation.php" method="post" enctype="multipart/form-data">
      
      <!-- حقول المتبرع -->
      <div class="form-group">
        <label for="donor-name">اسم المتبرع</label>
        <input type="text" id="donor-name" name="donor_name"
               value="<?= htmlspecialchars($donor['name']) ?>" required>
      </div>
      
      <div class="form-group">
        <label for="donor-email">البريد الإلكتروني</label>
        <input type="email" id="donor-email" name="donor_email"
               value="<?= htmlspecialchars($donor['email']) ?>" required>
      </div>
      
      <div class="form-group">
        <label for="donor-address">العنوان</label>
        <textarea id="donor-address" name="donor_address" required><?= htmlspecialchars($donor['address']) ?></textarea>
      </div>
      
      <!-- حقول التبرع -->
      <div class="form-group">
        <label for="donation-type">نوع التبرع</label>
        <select id="donation-type" name="donation-type" required>
          <option value="">اختر نوع التبرع</option>
          <option value="أكل">أكل</option>
          <option value="ملابس">ملابس</option>
          <option value="أجهزة">أجهزة</option>
          <option value="ديكور">ديكور</option>
        </select>
      </div>
      
      <div class="form-group">
        <label for="donation-description">وصف التبرع</label>
        <textarea id="donation-description" name="donation-description" required></textarea>
      </div>
      
      <div class="form-group">
        <label for="donation-date">تاريخ التبرع</label>
        <input type="date" id="donation-date" name="donation-date" required>
      </div>
      
      <div class="form-group">
        <label for="donation-location">المكان</label>
        <input type="text" id="donation-location" name="donation-location" required>
      </div>
      
      <div class="form-group">
        <label for="donation-image">صورة التبرع</label>
        <input type="file" id="donation-image" name="donation-image" accept="image/*" required>
      </div>
      
      <button type="submit" class="submit-btn">إضافة التبرع</button>
    </form>
  </div>
  
</div>

<footer>
  <div class="container">
    <p>© 2024 منصة التبرعات الخيرية. جميع الحقوق محفوظة.</p>
  </div>
</footer>

</body>
</html>