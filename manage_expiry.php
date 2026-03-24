<?php
include 'db.php';

$update_message = '';
$add_message = '';

// ===== حذف أو تحديث تنبيهات انتهاء الصلاحية =====
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM expiry_notifications WHERE id = $id");
    header("Location: manage_items_notifications.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_notification'])) {
    $id = $_POST['id'];
    $food_item_id = $conn->real_escape_string($_POST['food_item_id']);
    $notification_message = $conn->real_escape_string($_POST['notification_message']);
    $notification_date = $conn->real_escape_string($_POST['notification_date']);

    $sql = "UPDATE expiry_notifications SET 
                food_item_id='$food_item_id',
                notification_message='$notification_message',
                notification_date='$notification_date'
            WHERE id='$id'";
    if ($conn->query($sql) === TRUE) {
        $update_message = "✅ تم تحديث التنبيه بنجاح";
    } else {
        $update_message = "❌ خطأ: " . $conn->error;
    }
}

$notifications = $conn->query("SELECT * FROM expiry_notifications");

// ===== حذف أو إضافة أو تحديث أصناف الطعام =====
if (isset($_GET['delete_food_id'])) {
    $id = intval($_GET['delete_food_id']);
    $conn->query("DELETE FROM expiry_notifications WHERE food_item_id = $id");
    $conn->query("DELETE FROM food_items WHERE id = $id");
    header("Location: manage_items_notifications.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_food_item'])) {
    $food_name = $_POST['food_name'];
    $food_type = $_POST['food_type'];
    $expiry_date = $_POST['expiry_date'];
    $user_id = $_POST['user_id'];

    $sql = "INSERT INTO food_items (food_name, food_type, expiry_date, user_id)
            VALUES ('$food_name', '$food_type', '$expiry_date', '$user_id')";
    if ($conn->query($sql) === TRUE) {
        $add_message = "✅ تم إضافة الصنف بنجاح";
    } else {
        $add_message = "❌ خطأ في الإضافة: " . $conn->error;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_food_item'])) {
    $id = $_POST['id'];
    $food_name = $_POST['food_name'];
    $food_type = $_POST['food_type'];
    $expiry_date = $_POST['expiry_date'];
    $user_id = $_POST['user_id'];

    $sql = "UPDATE food_items SET 
                food_name='$food_name',
                food_type='$food_type',
                expiry_date='$expiry_date',
                user_id='$user_id'
            WHERE id='$id'";
    if ($conn->query($sql) === TRUE) {
        $update_message = "✅ تم تحديث الصنف بنجاح";
    } else {
        $update_message = "❌ خطأ في التحديث: " . $conn->error;
    }
}

$food_items = $conn->query("SELECT * FROM food_items");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة التنبيهات والأصناف</title>
    <style>
        body { font-family: Arial; background-color: #3b3b45; color: #333; margin: 0; padding: 20px; }
        .container { width: 90%; margin: 30px auto; background-color: #acacb8; padding: 20px; border-radius: 10px; }
        h2 { text-align: center; color: #333; }
        table { width: 100%; border-collapse: collapse; background: #e3e3e7; margin-top: 20px; }
        th, td { padding: 10px; text-align: center; border: 1px solid #ccc; }
        th { background: #ddd; }
        .btn { padding: 5px 10px; border-radius: 5px; text-decoration: none; margin: 0 2px; display:inline-block; }
        .btn-update { background: #3b3b45; color: white; }
        .btn-delete { background: darkred; color: white; }
        .btn:hover { background-color: darkkhaki; }
        .form-container { background: #e3e3e7; padding: 20px; margin-top: 20px; border-radius: 8px; }
        .form-container input { width: 100%; padding: 10px; margin-top: 10px; }
        .form-container input[type="submit"] { background-color: #3b3b45; color: white; cursor: pointer; }
    </style>
</head>
<body>
<div style="text-align: right; margin: 10px;">
    <a href="admin_dashboard.php" style="font-size: 24px; color: #e0bbff; text-decoration: none;">&#8592;</a>
</div>
    <!-- إدارة تنبيهات انتهاء الصلاحية -->
    <div class="container">
        <h2>إدارة تنبيهات انتهاء الصلاحية</h2>
        <?php if (!empty($update_message)): ?>
            <div style="text-align:center; color:green; font-weight:bold;"><?= $update_message ?></div>
        <?php endif; ?>
        <table>
            <tr>
                <th>الرقم</th>
                <th>رقم الطعام</th>
                <th>الرسالة</th>
                <th>تاريخ التنبيه</th>
                <th>العمليات</th>
            </tr>
            <?php while ($row = $notifications->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['food_item_id'] ?></td>
                <td><?= $row['notification_message'] ?></td>
                <td><?= $row['notification_date'] ?></td>
                <td>
                    <a class="btn btn-update" href="?edit_id=<?= $row['id'] ?>">تحديث</a>
                    <a class="btn btn-delete" href="?delete_id=<?= $row['id'] ?>" onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>

        <?php if (isset($_GET['edit_id'])):
            $id = $_GET['edit_id'];
            $edit_result = $conn->query("SELECT * FROM expiry_notifications WHERE id = $id");
            $row = $edit_result->fetch_assoc();
        ?>
        <form method="POST" class="form-container">
            <h3>تحديث التنبيه</h3>
            <input type="hidden" name="id" value="<?= $row['id'] ?>">
            <input type="text" name="food_item_id" value="<?= $row['food_item_id'] ?>" placeholder="رقم الطعام" required>
            <input type="text" name="notification_message" value="<?= $row['notification_message'] ?>" placeholder="رسالة التنبيه" required>
            <input type="date" name="notification_date" value="<?= $row['notification_date'] ?>" required>
            <input type="submit" name="update_notification" value="تحديث">
        </form>
        <?php endif; ?>
    </div>

    <!-- إدارة أصناف الطعام -->
    <div class="container">
        <h2>إدارة أصناف الطعام</h2>
        <?php if (!empty($add_message)): ?>
            <div style="text-align:center; color:green; font-weight:bold;"><?= $add_message ?></div>
        <?php endif; ?>
        <?php if (!empty($update_message) && !isset($_GET['edit_id'])): ?>
            <div style="text-align:center; color:green; font-weight:bold;"><?= $update_message ?></div>
        <?php endif; ?>
        <table>
            <tr>
                <th>الرقم</th>
                <th>اسم الطعام</th>
                <th>نوع الطعام</th>
                <th>تاريخ الانتهاء</th>
                <th>رقم المستخدم</th>
                <th>العمليات</th>
            </tr>
            <?php while ($row = $food_items->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['food_name'] ?></td>
                <td><?= $row['food_type'] ?></td>
                <td><?= $row['expiry_date'] ?></td>
                <td><?= $row['user_id'] ?></td>
                <td>
                    <a class="btn btn-update" href="?edit_food_id=<?= $row['id'] ?>">تحديث</a>
                    <a class="btn btn-delete" href="?delete_food_id=<?= $row['id'] ?>" onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>

        <!-- نموذج إضافة صنف -->
        <form method="POST" class="form-container">
            <h3>إضافة صنف جديد</h3>
            <input type="text" name="food_name" placeholder="اسم الطعام" required>
            <input type="text" name="food_type" placeholder="نوع الطعام" required>
            <input type="date" name="expiry_date" required>
            <input type="number" name="user_id" placeholder="رقم المستخدم" required>
            <input type="submit" name="add_food_item" value="إضافة">
        </form>

        <!-- نموذج تحديث الصنف -->
        <?php if (isset($_GET['edit_food_id'])):
            $id = $_GET['edit_food_id'];
            $edit_result = $conn->query("SELECT * FROM food_items WHERE id = $id");
            $row = $edit_result->fetch_assoc();
        ?>
        <form method="POST" class="form-container">
            <h3>تحديث الصنف</h3>
            <input type="hidden" name="id" value="<?= $row['id'] ?>">
            <input type="text" name="food_name" value="<?= $row['food_name'] ?>" required>
            <input type="text" name="food_type" value="<?= $row['food_type'] ?>" required>
            <input type="date" name="expiry_date" value="<?= $row['expiry_date'] ?>" required>
            <input type="number" name="user_id" value="<?= $row['user_id'] ?>" required>
            <input type="submit" name="update_food_item" value="تحديث">
        </form>
        <?php endif; ?>
    </div>

</body>
</html>
