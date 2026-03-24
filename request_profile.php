<?php
session_start();
include 'db.php'; // تأكد أن هذا الملف يحتوي على الاتصال $conn

if (empty($_SESSION['user_id'])) {
    echo '
    <!DOCTYPE html>
    <html lang="ar" dir="rtl">
    <head>
        <meta charset="UTF-8">
        <title>تسجيل الدخول مطلوب</title>
        <style>
            body { font-family: Arial, sans-serif; background-color: #f8f8f8; display: flex; justify-content: center; align-items: center; height: 100vh; }
            .message-box {
                background-color: #fff;
                padding: 30px;
                border-radius: 10px;
                box-shadow: 0 4px 8px rgba(0,0,0,0.1);
                text-align: center;
                max-width: 400px;
            }
            .message-box h2 { color: #e74c3c; margin-bottom: 15px; }
            .message-box a {
                display: inline-block;
                margin-top: 15px;
                padding: 10px 20px;
                background-color: #11281c;
                color: white;
                text-decoration: none;
                border-radius: 5px;
            }
        </style>
    </head>
    <body>
        <div class="message-box">
            <h2>يجب تسجيل الدخول أولاً</h2>
            <p>يرجى تسجيل الدخول للوصول إلى هذه الصفحة.</p>
            <a href="login.php">الذهاب إلى تسجيل الدخول</a>
        </div>
    </body>
    </html>';
    exit;
}


$user_id = (int)$_SESSION['user_id'];

// التحقق من نوع المستخدم
$sql_role = "SELECT user_type FROM persone WHERE id = ?";
$stmt_role = $conn->prepare($sql_role);
$stmt_role->bind_param("i", $user_id);
$stmt_role->execute();
$result_role = $stmt_role->get_result();
$role_data = $result_role->fetch_assoc();
$stmt_role->close();

if (!$role_data || $role_data['user_type'] !== 'needy') {
    echo '
    <!DOCTYPE html>
    <html lang="ar" dir="rtl">
    <head>
        <meta charset="UTF-8">
        <title>صلاحيات غير كافية</title>
        <style>
            body { font-family: Arial, sans-serif; background-color: #f8f8f8; display: flex; justify-content: center; align-items: center; height: 100vh; }
            .message-box {
                background-color: #fff;
                padding: 30px;
                border-radius: 10px;
                box-shadow: 0 4px 8px rgba(0,0,0,0.1);
                text-align: center;
                max-width: 400px;
            }
            .message-box h2 { color: #e67e22; margin-bottom: 15px; }
            .message-box a {
                display: inline-block;
                margin-top: 15px;
                padding: 10px 20px;
                background-color: #3498db;
                color: white;
                text-decoration: none;
                border-radius: 5px;
            }
        </style>
    </head>
    <body>
        <div class="message-box">
            <h2>هذه الصفحة مخصصة للمحتاجين فقط</h2>
            <p>ليس لديك الصلاحيات للدخول إلى هذه الصفحة.</p>
            <a href="profile.php">العودة إلى الصفحة الشخصية</a>
        </div>
    </body>
    </html>';
    exit;
}


// جلب الطلبات الخاصة بالمستخدم
$sql_requests = "
    SELECT r.id AS request_id, d.description, d.type, r.name, r.address, r.email, r.created_at
    FROM requests r
    JOIN donations d ON r.donation_id = d.id
    WHERE r.user_id = ?
    ORDER BY r.created_at DESC
";
$stmt_requests = $conn->prepare($sql_requests);
$stmt_requests->bind_param("i", $user_id);
$stmt_requests->execute();
$result_requests = $stmt_requests->get_result();
$requests = $result_requests->fetch_all(MYSQLI_ASSOC);
$stmt_requests->close();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>طلباتي</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body, html {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f7fdf9;
            height: 100%;
        }

        .container {
            display: flex;
            min-height: 100vh;
        }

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

        main {
            flex: 1;
            padding: 30px;
            overflow-y: auto;
        }

        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            text-align: right;
        }

        th {
            background-color: #11281c;
            color: white;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .no-data {
            text-align: center;
            color: #888;
            font-size: 18px;
            padding: 20px;
            background-color: #ecf9f1;
            border-radius: 10px;
        }
    </style>
    <script>
        function navigateTo(pageUrl) {
            window.location.href = pageUrl;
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
    <!-- الشريط الجانبي -->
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

    <!-- المحتوى الرئيسي -->
    <main>
        <h1>قائمة الطلبات المقدمة</h1>
        <?php if (!empty($requests)): ?>
        <table>
            <thead>
                <tr>
                    <th>الطلب</th>
                    <th>النوع</th>
                    <th>اسم المستلم</th>
                    <th>العنوان</th>
                    <th>البريد الإلكتروني</th>
                    <th>تاريخ الطلب</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($requests as $req): ?>
                    <tr>
                        <td><?= htmlspecialchars($req['description']) ?></td>
                        <td><?= htmlspecialchars($req['type']) ?></td>
                        <td><?= htmlspecialchars($req['name']) ?></td>
                        <td><?= htmlspecialchars($req['address']) ?></td>
                        <td><?= htmlspecialchars($req['email']) ?></td>
                        <td><?= htmlspecialchars($req['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
            <div class="no-data">لا توجد طلبات حتى الآن.</div>
        <?php endif; ?>
    </main>
</div>

</body>
</html>
