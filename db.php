<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "project";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$message = ""; // To store success or error messages

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = $_POST['Full_Name'];
  $email = $_POST['Email'];
  $message = $_POST['Message'];

  $sql = "INSERT INTO content_us (name, email, message) VALUES (?, ?, ?)";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("sss", $name, $email, $message);

  if ($stmt->execute()) {
    $message = "<p style='color: green;'>Thank you for contacting us! We will get back to you soon.</p>";
  } else {
    $message = "<p style='color: red;'>Error: " . $stmt->error . "</p>";
  }

  $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Page</title>
    <style>
        /* إعادة تعيين بعض الأنماط الأساسية */
        * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body, html {
  font-family: 'Segoe UI', sans-serif;
  background-color: #f7fdf9;
  height: 100%;
  margin: 0;
}

.wrapper {
  display: flex;
  height: 100vh; /* يضمن ملء الشاشة بالكامل */
}

        
        /* الشريط الجانبي */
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

        /* المحتوى الرئيسي */
        .main-content {
            flex: 1;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .contact-container {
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
        
        h1 {
            color: #11281c;
            margin-bottom: 20px;
        }
        
        .contact-info {
            background: #11281c;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 8px;
        }
        
        .contact-info h3 {
            color: #f5f8fa;
            margin-bottom: 10px;
        }
        
        .form {
            margin-top: 20px;
        }
        
        .form input[type="text"],
        .form input[type="email"],
        .form textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #11281c;
            border-radius: 4px;
            font-size: 16px;
        }
        
        .form textarea {
            height: 120px;
            resize: vertical;
        }
        
        .form button {
            background-color: #11281c;
            color: white;
            border: none;
            padding: 12px 25px;
            font-size: 16px;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .form button:hover {
            background-color: #11281c;
        }
        
        .message {
            margin-top: 15px;
            padding: 10px;
            border-radius: 4px;
        }
        p {
            color: white;
        }
        
    </style>
</head>
<body>
  <div class="wrapper">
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

    <script>
        // دالة للتنقل بين الصفحات
        function navigateTo(pageUrl) {
            window.location.href = pageUrl;
        }
        
        // يمكنك إضافة هذا الكود إذا أردت تحديد العنصر النشط بناء على الصفحة الحالية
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
    
    <div class="main-content">
    <!-- المحتوى الرئيسي -->
    <div class="main-content">
        <div class="contact-container">
            <div class="content">
                <h1>Contact</h1>
                
                <div class="contact-info">
                    <h3>Working Days</h3>
                    <p>Sunday - Thursday<br> From 8:00am to 5:00pm</p>
                    <p>Email: GIVandGO@gamil.com</p>
                    <p>Phone: 055 785 199</p>
                </div>

                <div class="form">
                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
                        <input type="text" placeholder="Full Name" name="Full_Name" required>
                        <input type="email" placeholder="Email" name="Email" required>
                        <textarea placeholder="Message" name="Message" required></textarea>
                        <button type="submit">SUBMIT REQUEST</button>
                        <div class="message">
                            <?= $message; ?>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
</body>
</html>