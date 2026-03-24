<?php
session_start();
include("db.php");

if (empty($_SESSION['delivery_id'])) {
    header("Location: login_delivery.php");
    exit;
}

$delivery_id = $_SESSION['delivery_id'];
$request_id = $_GET['id'] ?? null;

if (!$request_id) {
    echo "معرّف الطلب غير موجود.";
    exit;
}

// جلب بيانات الطلب من جدول delivery_requests فقط
$stmt = $conn->prepare("SELECT * FROM delivery_requests WHERE id = ? AND delivery_id = ? AND approved = 1");
$stmt->bind_param("ii", $request_id, $delivery_id);
$stmt->execute();
$result = $stmt->get_result();
$request = $result->fetch_assoc();

if (!$request) {
    echo "الطلب غير موجود أو غير مخصص لك.";
    exit;
}

// حفظ أو تحديث البيانات في جدول delivery_shipment عند رفع الصور
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $uploadDir = "uploads_delivery/";
    $pickupName = $dropoffName = null;

    if (isset($_FILES['pickup_image']) && $_FILES['pickup_image']['error'] === 0) {
        $pickupName = uniqid() . "_" . basename($_FILES['pickup_image']['name']);
        move_uploaded_file($_FILES['pickup_image']['tmp_name'], $uploadDir . $pickupName);
    }

    if (isset($_FILES['dropoff_image']) && $_FILES['dropoff_image']['error'] === 0) {
        $dropoffName = uniqid() . "_" . basename($_FILES['dropoff_image']['name']);
        move_uploaded_file($_FILES['dropoff_image']['tmp_name'], $uploadDir . $dropoffName);
    }

    // تحقق إذا كان هناك سجل موجود مسبقاً
    $check = $conn->prepare("SELECT * FROM delivery_shipment WHERE delivery_id = ? AND address = ?");
    $check->bind_param("is", $delivery_id, $request['address']);
    $check->execute();
    $shipmentExists = $check->get_result()->fetch_assoc();

    if ($shipmentExists) {
        // تحديث الصور فقط
        if ($pickupName) {
            $stmt = $conn->prepare("UPDATE delivery_shipment SET pickup_image = ? WHERE id = ?");
            $stmt->bind_param("si", $pickupName, $request_id);
            $stmt->execute();
        }
        if ($dropoffName) {
            $stmt = $conn->prepare("UPDATE delivery_shipment SET dropoff_image = ? WHERE id = ?");
            $stmt->bind_param("si", $dropoffName, $request_id);
            $stmt->execute();
        }
    } else {
        // إدراج سجل جديد
        // تأكد من أنك قد حصلت على القيم التالية مسبقاً:
        // $delivery_id, $request['address'], $pickupName, $dropoffName

        $status = (!empty($pickupName) && !empty($dropoffName)) ? 'مكتملة' : 'قيد التنفيذ';

        // تحضير جملة الإدراج
        $stmt = $conn->prepare("INSERT INTO delivery_shipment (delivery_id, address, pickup_image, dropoff_image, status, created_at) VALUES (?, ?, ?, ?, ?, NOW())");

        // ربط القيم
        $stmt->bind_param("issss", $delivery_id, $request['address'], $pickupName, $dropoffName, $status);

        // تنفيذ الجملة
        $stmt->execute();
    }

    // تحقق من اكتمال الصور لتحديث الحالة
    $stmt = $conn->prepare("SELECT pickup_image, dropoff_image FROM delivery_shipment WHERE delivery_id = ? AND address = ?");
    $stmt->bind_param("is", $delivery_id, $request['address']);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    if (!empty($result['pickup_image']) && !empty($result['dropoff_image'])) {
        $stmt = $conn->prepare("UPDATE delivery_shipment SET status = 'مكتملة' WHERE id = ?");
        $stmt->bind_param("i", $request_id);
        $stmt->execute();
    }

    header("Location: delivery_shipment.php?id=$request_id");
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تفاصيل الطلب - Give & Go</title>
    <style>
        /* إعادة ضبط بسيطة */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            color: #333;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* ------------------ الهيدر ------------------ */
        header {
            position: sticky;
            top: 0;
            width: 100%;
            background: url('https://images.unsplash.com/photo-1707332479861-61d26a7500d0?w=1400&auto=format&fit=crop&q=60') no-repeat center/cover;
            height: 120px;
            display: flex;
            align-items: center;
            padding: 0 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.3);
        }
        .home-link {
            display: inline-flex;
            align-items: center;
            padding: 8px 12px;
            background-color: rgba(184,116,4,0.9);
            color: #fff;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
        }

        /* ------------------ المحتوى الرئيسي ------------------ */
        .container {
            flex: 1;
            max-width: 700px;
            margin: 20px auto;
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h2 {
            color: #b87404;
            margin-bottom: 20px;
            text-align: center;
        }
        .info { margin-bottom: 20px; }
        .info strong { color: #555; }
        .button {
            display: inline-block;
            margin-top: 10px;
            padding: 10px 20px;
            background: #b87404;
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
        }
        .form-group { margin-bottom: 15px; }
        input[type="file"] { display: block; margin-top: 5px; }

        /* ------------------ الفوتر ------------------ */
        footer {
            background-color: #b87404;
            color: #fff;
            text-align: center;
            padding: 15px 20px;
            font-size: 0.9rem;
            box-shadow: 0 -2px 5px rgba(0,0,0,0.2);
        }
    </style>
    <script>
        function showFullAddress() {
            document.getElementById("fullAddress").style.display = 'block';
            document.getElementById("showBtn").style.display = 'none';
        }
    </script>
</head>
<body>

<header>
    <a href="delivery_approved_requests.php" class="home-link">&#8592; الصفحة الشخصية</a>
</header>

<div class="container">
    <h2>تفاصيل الطلب</h2>
    <div class="info">
    <p><strong>العنوان المختصر:</strong> <?= htmlspecialchars($request['address'] ?? '') ?></p>
    
    <div id="fullAddress" style="display:none; margin-top:10px;">
        <p><strong>العنوان الكامل:</strong> <?= htmlspecialchars($request['full_address'] ?? '') ?></p>
    </div>
    
    <button id="showBtn" class="button" onclick="showFullAddress()">عرض العنوان الكامل</button>

    <?php
    // التحقق من حالة الطلب بناءً على delivery_id والعنوان
    $statusCheck = $conn->prepare("SELECT status FROM delivery_shipment WHERE delivery_id = ? AND address = ?");
    $statusCheck->bind_param("is", $delivery_id, $request['address']);
    $statusCheck->execute();
    $statusRes = $statusCheck->get_result()->fetch_assoc();
    $currentStatus = $statusRes['status'] ?? 'قيد التنفيذ';
    ?>

    <p><strong>حالة الطلب:</strong> <?= htmlspecialchars($currentStatus) ?></p>
</div>

<script>
function showFullAddress() {
    document.getElementById('fullAddress').style.display = 'block';
    document.getElementById('showBtn').style.display = 'none';
}
</script>

    <form method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label>رفع صورة استلام الطلب من المتبرع:</label>
            <input type="file" name="pickup_image" accept="image/*">
            <?php
            $stmt = $conn->prepare("SELECT pickup_image FROM delivery_shipment WHERE delivery_id = ? AND address = ?");
            $stmt->bind_param("is", $delivery_id, $request['address']);            
            $stmt->execute();
            $img = $stmt->get_result()->fetch_assoc();
            if (!empty($img['pickup_image'])): ?>
                <p>✅ تم الرفع: <a href="uploads_delivery/<?= htmlspecialchars($img['pickup_image']) ?>" target="_blank">عرض</a></p>
            <?php endif; ?>
        </div>
        <div class="form-group">
            <label>رفع صورة تسليم الطلب للمحتاج:</label>
            <input type="file" name="dropoff_image" accept="image/*">
            <?php
            $stmt = $conn->prepare("SELECT dropoff_image FROM delivery_shipment WHERE id = ?");
            $stmt->bind_param("i", $request_id);
            $stmt->execute();
            $img = $stmt->get_result()->fetch_assoc();
            if (!empty($img['dropoff_image'])): ?>
                <p>✅ تم الرفع: <a href="uploads_delivery/<?= htmlspecialchars($img['dropoff_image']) ?>" target="_blank">عرض</a></p>
            <?php endif; ?>
        </div>
        <button type="submit" class="button">تحديث الطلب</button>
    </form>
</div>

<footer>
    جميع الحقوق محفوظة &copy; 2025 — Give & Go
</footer>

</body>
</html>
