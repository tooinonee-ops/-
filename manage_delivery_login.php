<?php
include("db.php");

// استعلامات جلب البيانات
$requests = mysqli_query($conn, "SELECT * FROM delivery_requests");
$shipments = mysqli_query($conn, "SELECT * FROM delivery_shipment");
$deliveryPersons = mysqli_query($conn, "SELECT * FROM delivery_persons");

// معالجة الموافقة على طلب التوصيل
if (isset($_GET['approve_id'])) {
    $id = $_GET['approve_id'];
    mysqli_query($conn, "UPDATE delivery_requests SET approved=1 WHERE id=$id");
    header("Location: manage_delivery_login.php");
}

// معالجة حذف الشحنة
if (isset($_GET['delete_shipment_id'])) {
    $id = $_GET['delete_shipment_id'];
    mysqli_query($conn, "DELETE FROM delivery_shipment WHERE id=$id");
    header("Location: manage_delivery_login.php");
}

// معالجة حذف الساعي
if (isset($_GET['delete_delivery_id'])) {
    $id = $_GET['delete_delivery_id'];
    mysqli_query($conn, "DELETE FROM delivery_persons WHERE id=$id");
    header("Location: manage_delivery_login.php");
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة التوصيل</title>
    <style>
        body { font-family: Arial; background-color:#3b3b45; color:#333; }
        .container { width: 90%; margin: 30px auto; background-color: #acacb8; padding: 20px; border-radius: 10px; }
        table { width: 100%; border-collapse: collapse; background: #e3e3e7; margin-top: 20px; }
        th, td { padding: 10px; text-align: center; border: 1px solid #ccc; }
        th { background: #ddd; }
        .btn { padding: 5px 10px; border-radius: 5px; text-decoration: none; }
        .btn-approve { background: #3b3b45; color: white; }
        .btn-delete { background: darkred; color: white; }
        .form-container { background: #e3e3e7; padding: 20px; margin-top: 20px; border-radius: 8px; }
        .form-container input, .form-container select { width: 100%; padding: 10px; margin-top: 10px; }
        .form-container input[type="submit"] { background-color: #3b3b45; color: white; }
        h2 { text-align:center; margin-top: 40px; }
    </style>
</head>
<body>
<div style="text-align: right; margin: 10px;">
    <a href="admin_dashboard.php" style="font-size: 24px; color: #e0bbff; text-decoration: none;">&#8592;</a>
</div>

<div class="container">
<h2>طلبات التوصيل</h2>
<table>
    <tr>
        <th>ID</th>
        <th>رقم الطلب (request_id)</th>
        <th>رقم الساعي (delivery_id)</th>
        <th>العنوان</th>
        <th>تاريخ الطلب</th>
        <th>الحالة</th>
        <th>الإجراء</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($requests)): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['request_id'] ?></td>
            <td><?= $row['delivery_id'] ?></td>
            <td><?= $row['address'] ?></td>
            <td><?= $row['created_at'] ?></td>
            <td class="status-text"><?= $row['approved'] == 1 ? 'موافق عليه' : 'قيد الانتظار' ?></td>
            <td>
                <?php if ($row['approved'] != 1): ?>
                    <a class="btn btn-approve" href="?approve_id=<?= $row['id'] ?>">موافقة</a>
                <?php else: ?>
                    ✅
                <?php endif; ?>
            </td>
        </tr>
    <?php endwhile; ?>
</table>


    <h2>إدارة الشحنات</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>عنوان التوصيل</th>
            <th>صورة الاستلام</th>
            <th>صورة التسليم</th>
            <th>الحالة</th>
            <th>تاريخ الإضافة</th>
            <th>الإجراء</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($shipments)): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['address'] ?></td>
                <td>
                    <?= $row['pickup_image'] ? "<img src='{$row['pickup_image']}' width='70'>" : "-" ?>
                </td>
                <td>
                    <?= $row['dropoff_image'] ? "<img src='{$row['dropoff_image']}' width='70'>" : "-" ?>
                </td>
                <td><?= $row['status'] ?></td>
                <td><?= $row['created_at'] ?></td>
                <td>
                    <a class="btn btn-approve" href="edit_shipment.php?id=<?= $row['id'] ?>">تعديل</a>
                    <a class="btn btn-delete" href="?delete_shipment_id=<?= $row['id'] ?>" onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>

    <h2>السُعاة (Delivery Persons)</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>الاسم الكامل</th>
            <th>الهاتف</th>
            <th>العنوان</th>
            <th>البريد الإلكتروني</th>
            <th>تاريخ الإضافة</th>
            <th>الإجراء</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($deliveryPersons)): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['full_name'] ?></td>
                <td><?= $row['phone'] ?></td>
                <td><?= $row['address'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><?= $row['created_at'] ?></td>
                <td>
                    <a class="btn btn-approve" href="edit_delivery.php?id=<?= $row['id'] ?>">تعديل</a>
                    <a class="btn btn-delete" href="?delete_delivery_id=<?= $row['id'] ?>" onclick="return confirm('هل تريد حذف الساعي؟')">حذف</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
