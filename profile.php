<?php
session_start();
include("db.php");

$is_logged_in = isset($_SESSION['user_id']);
$user_id = $_SESSION['user_id'] ?? null;

if ($is_logged_in) {
    $query = "SELECT name, email, address, user_type FROM persone WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($name, $email, $address, $user_type);
    $stmt->fetch();
    $stmt->close();

    $query = "SELECT need FROM needs WHERE user_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user_needs = [];
    while ($row = $result->fetch_assoc()) {
        $user_needs[] = $row['need'];
    }
    $stmt->close();
} else {
    header("Location: login.php");
    exit;
}

$all_needs_options = ["أكل", "ملابس", "أجهزة"];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $delete_query = "DELETE FROM needs WHERE user_id = ?";
    $stmt = $conn->prepare($delete_query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->close();

    if (!empty($_POST['needs'])) {
        $insert_query = "INSERT INTO needs (user_id, need) VALUES (?, ?)";
        $stmt = $conn->prepare($insert_query);
        foreach ($_POST['needs'] as $need) {
            $stmt->bind_param("is", $user_id, $need);
            $stmt->execute();
        }
        $stmt->close();
    }

    header("Location: profile.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>الملف الشخصي - Give & Go</title>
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
    h2 { margin-bottom: 20px; color: #11281c; }
    .profile-info p { margin: 10px 0; font-size: 16px; }
    .checkbox-group { margin-bottom: 20px; }
    .checkbox-group label { display: block; margin: 5px 0; }
    button {
      padding: 10px 20px;
      background-color: #11281c;
      color: white;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }
    button:hover {
      background-color: #27ae60;
    }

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
  color: #11281c;
  margin-bottom: 20px;
}

.profile-info {
  margin-bottom: 20px;
}

.profile-info p {
  font-size: 16px;
  color: #444;
  margin: 8px 0;
}

.profile-card.full {
  background-color: white;
  border-radius: 25px 0 0 25px;
  box-shadow: 0 4px 16px rgba(0, 0, 0, 0.05);
  overflow: hidden;
  height: 100%;
  width: 100%;
  display: flex;
  flex-direction: column;
}

.profile-header img {
  width: 100%;
  height: 220px;
  object-fit: cover;
}

.profile-body {
  padding: 40px;
  flex: 1;
  overflow-y: auto;
  text-align: center;
}

.profile-body h2 {
  font-size: 26px;
  color: #11281c;
  margin-bottom: 25px;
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
  <l<ul class="sidebar-menu">
      <li class="menu-item" onclick="navigateTo('front.php')"><span>الصفحه الرئيسيه</span><span class="menu-icon">⌂</span></li>
      <li class="menu-item" onclick="navigateTo('profile.php')"><span>الملف الشخصي</span></li>
      <li class="menu-item" onclick="navigateTo('profile_notification.php')"><span>انتهاء الصلاحيه</span><span class="menu-icon">📅</span></li>
      <li class="menu-item" onclick="navigateTo('request_profile.php')"><span>الطلبات</span><span class="menu-icon">📋</span></li>
      <li class="menu-item active" onclick="navigateTo('email_replies.php')"><span>ردود الإيميل</span><span class="menu-icon">📧</span></li>
      <li class="menu-item" onclick="navigateTo('contact-us.php')"><span>المساعدة</span><span class="menu-icon">❓</span></li>
    </ul>
  </div>

  <main>
  <div class="profile-card full">
    <div class="profile-header">
      <img src="https://images.unsplash.com/photo-1677611998429-1baa4371456b?w=700&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NDN8fHdlYnNpdGUlMjBwcm9maWxlfGVufDB8fDB8fHww" alt="صورة الغلاف">
    </div>
    <div class="profile-body">
      <h2>الملف الشخصي</h2>
      <div class="profile-info">
        <p><strong>الاسم:</strong> <?= htmlspecialchars($name) ?></p>
        <p><strong>البريد الإلكتروني:</strong> <?= htmlspecialchars($email) ?></p>
        <p><strong>العنوان:</strong> <?= htmlspecialchars($address) ?></p>
        <p><strong>نوع المستخدم:</strong> <?= htmlspecialchars($user_type) ?></p>
      </div>

      <form method="POST">
        <h3>احتياجات المستخدم:</h3>
        <div class="checkbox-group">
          <?php foreach ($all_needs_options as $option): ?>
            <label>
              <input type="checkbox" name="needs[]" value="<?= $option ?>" <?= in_array($option, $user_needs) ? 'checked' : '' ?>>
              <?= $option ?>
            </label>
          <?php endforeach; ?>
        </div>
        <button type="submit">حفظ التعديلات</button>
      </form>
    </div>
  </div>
</main>


</div>
</body>
</html>
