<?php
session_start();
include 'db.php'; // يتصل بقاعدة بيانات employees

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT id, name, password, role FROM employees WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($id, $name, $stored_password, $role);
        $stmt->fetch();

        if ($password === $stored_password) {
            $_SESSION['employee_id'] = $id;
            $_SESSION['employee_name'] = $name;
            $_SESSION['employee_role'] = $role;

            if ($role === 'admin') {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: employee_dashboard.php");
            }
            exit;
        } else {
            $error = "كلمة المرور غير صحيحة.";
        }
    } else {
        $error = "البريد الإلكتروني غير موجود.";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل دخول الموظفين</title>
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
        .or { text-align:center; font-weight:bold; color:#555; width:80%; }
        .error { color:red; margin-bottom:10px; text-align:center; }
    </style>
</head>
<body>
    <div class="container">
        <div class="image-section">
            <div class="image-text">
                <h1>لوحة الموظفين</h1>
                <p>مرحباً بك، قم بتسجيل الدخول للوصول إلى مهامك</p>
            </div>
        </div>
        <div class="form-section">
            <div class="form-header">
                <img src="logo.png" alt="Logo" class="logo">
                <h2>تسجيل دخول الموظفين</h2>
            </div>
            <?php if (!empty($error)): ?>
                <div class="error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="POST" onsubmit="return validateForm()">
                <input type="email" name="email" placeholder="البريد الإلكتروني" required>
                <input type="password" name="password" placeholder="كلمة المرور" required>
                <button type="submit">تسجيل الدخول →</button>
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
