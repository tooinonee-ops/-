<?php
session_start();
include 'db.php'; // db.php ينشئ $conn كـ PDO

// ضبط الوضع الافتراضي لاسترجاع الصفوف كمصفوفة ارتباطية
$conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

// التحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    $redirect = urlencode($_SERVER['REQUEST_URI']);
    header("Location: login.php?redirect={$redirect}");
    exit;
}

// جلب معرّف التبرع من GET
$donation_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($donation_id <= 0) {
    die("معرّف التبرع غير موجود أو غير صالح.");
}

// جلب وصف التبرع
$stmt = $conn->prepare("SELECT description FROM donations WHERE id = :id");
$stmt->bindValue(':id', $donation_id, PDO::PARAM_INT);
$stmt->execute();
$donation = $stmt->fetch();
if (!$donation) {
    die("التبرع غير موجود.");
}

// جلب بيانات المستخدم
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT name, email, phone FROM persone WHERE id = :uid");
$stmt->bindValue(':uid', $user_id, PDO::PARAM_INT);
$stmt->execute();
$user = $stmt->fetch();
if (!$user) {
    die("المستخدم غير موجود.");
}

// معالجة إرسال الطلب
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address = trim($_POST['address']);
    if (empty($address)) {
        $error = 'يرجى إدخال العنوان.';
    } else {
        $insert = $conn->prepare(
            'INSERT INTO requests (donation_id, name, phone, address) VALUES (:did, :name, :phone, :address)'
        );
        $insert->execute([
            ':did'     => $donation_id,
            ':name'    => $user['name'],
            ':phone'   => $user['phone'],
            ':address' => $address
        ]);
        echo "<script>alert('تم إرسال الطلب بنجاح!'); window.location.href='donations.php';</script>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>طلب التبرع</title>
  <style>
    body { font-family: 'Tajawal', sans-serif; background-color: #f9f9f9; padding: 20px; direction: rtl; }
    .container { max-width: 600px; margin: auto; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
    h2 { color: #27ae60; margin-bottom: 20px; }
    label { display: block; margin-top: 15px; color: #333; }
    input[type="text"], textarea { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 5px; }
    .button { margin-top: 20px; background-color: #27ae60; color: white; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; }
    .button:hover { background-color: #1e8449; }
    .error { color: red; margin-top: 10px; }
  </style>
</head>
<body>
  <div class="container">
    <h2>طلب التبرع: <?= htmlspecialchars($donation['description'], ENT_QUOTES, 'UTF-8') ?></h2>

    <?php if (!empty($error)): ?>
      <div class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <form method="POST">
      <label>الاسم:</label>
      <input type="text" value="<?= htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') ?>" readonly>

      <label>الإيميل:</label>
      <input type="text" value="<?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?>" readonly>

      <label>الجوال:</label>
      <input type="text" value="<?= htmlspecialchars($user['phone'], ENT_QUOTES, 'UTF-8') ?>" readonly>

      <label for="address">العنوان (اكتبه هنا):</label>
      <textarea name="address" id="address" rows="3" required><?= isset($_POST['address']) ? htmlspecialchars($_POST['address'], ENT_QUOTES, 'UTF-8') : '' ?></textarea>

      <button class="button" type="submit">تأكيد الطلب</button>
    </form>
  </div>
</body>
</html>