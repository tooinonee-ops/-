<?php
include 'db.php'; // استدعاء ملف الاتصال بقاعدة البيانات
session_start();

// الحصول على مسار إعادة التوجيه (redirect) الافتراضي
$redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'front.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // إذا أُرسِل الحقل كـ POST، نستخدمه
    $redirect = isset($_POST['redirect']) ? $_POST['redirect'] : $redirect;

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if (!empty($email) && !empty($password)) {
        $sql = "SELECT id, name, password FROM persone WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($id, $name, $hashed_password);
            $stmt->fetch();

            if (password_verify($password, $hashed_password)) {
                // ✅ حفظ معرّف المستخدم والاسم في الجلسة
                $_SESSION["user_id"] = $id;
                $_SESSION["name"] = $name;

                // إعادة التوجيه للصفحة المطلوبة
                header("Location: $redirect");
                exit();
            } else {
                $error = "كلمة المرور غير صحيحة.";
            }
        } else {
            $error = "البريد الإلكتروني غير مسجل.";
        }
        $stmt->close();
    } else {
        $error = "يرجى إدخال البريد الإلكتروني وكلمة المرور.";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap');
        body { display:flex; height:100vh; background: linear-gradient(to right, #14140a,#7e9246); align-items:center; justify-content:center; font-family:'Poppins', sans-serif; direction:rtl; }
        .container { width:900px; background:#fff; border-radius:10px; overflow:hidden; box-shadow:0 5px 15px rgba(0,0,0,0.2); display:flex; }
        .image-section { width:50%; background:url('https://images.unsplash.com/photo-1705668624980-aa92b32b0c33?w=700&auto=format&fit=crop&q=60') center/cover no-repeat; display:flex; align-items:center; justify-content:center; color:#fff; }
        .image-text { text-align:center; padding:20px; }
        .image-text h1 { font-size:36px; font-weight:700; margin-bottom:10px; text-shadow:2px 2px 5px rgba(0,0,0,0.5); }
        .image-text p { font-size:14px; font-weight:300; font-style:italic; margin:0; text-shadow:3px 3px 5px rgba(0,0,0,0.5); }
        .form-section { width:50%; padding:50px; display:flex; flex-direction:column; justify-content:center; align-items:center; }
        .form-header { display:flex; align-items:center; gap:10px; margin-bottom:20px; }
        .logo { width:50px; height:50px; border-radius:15%; }
        h2 { margin:0; font-size:24px; }
        form { width:100%; display:flex; flex-direction:column; gap:15px; align-items:center; }
        input { width:80%; border:none; border-bottom:1px solid #333; background:transparent; outline:none; padding:5px; color:#51966A; }
        button { width:80%; padding:12px; border:none; border-radius:5px; background:#2F4F4F; color:#fff; font-weight:bold; cursor:pointer; font-size:14px; }
        button.apple { background:#000; }
        .or { text-align:center; font-weight:bold; color:#555; width:80%; }
        .error { color:red; margin-bottom:10px; text-align:center; }
    </style>
</head>
<body>
    <div class="container">
        <div class="image-section">
            <div class="image-text">
                <h1>Launch your account</h1>
                <p>"Donate your extras and help those in need!"</p>
            </div>
        </div>
        <div class="form-section">
            <div class="form-header">
                <img src="logo.png" alt="Logo" class="logo">
                <h2>Sign in</h2>
            </div>
            <?php if (!empty($error)): ?>
                <div class="error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form action="login.php?redirect=<?= urlencode($redirect) ?>" method="POST" onsubmit="return validateForm()">
                <input type="hidden" name="redirect" value="<?= htmlspecialchars($redirect) ?>">
                <input type="email" name="email" placeholder="Email Address" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Login →</button>
                <div class="or">or</div>
                <a href="register.php"><button type="button" class="apple">Create an account</button></a>
            </form>
        </div>
    </div>
    <script>
        function validateForm() {
            const email = document.querySelector('input[name="email"]').value.trim();
            const password = document.querySelector('input[name="password"]').value;
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(email)) { alert("يرجى إدخال بريد إلكتروني صالح."); return false; }
            if (password.length < 6) { alert("يجب أن تكون كلمة المرور 6 أحرف على الأقل."); return false; }
            return true;
        }
    </script>
</body>
</html>
