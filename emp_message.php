<?php
include 'db.php';

// إضافة رسالة تحديث
$update_message = '';

// التحديث
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_donation'])) {
    $id = $_POST['id'];
    $type = $_POST['type'];
    $description = $_POST['description'];
    $donation_date = $_POST['donation_date'];
    $location = $_POST['location'];
    $donor_name = $_POST['donor_name'];
    $donor_email = $_POST['donor_email'];
    $donor_address = $_POST['donor_address'];

    $sql = "UPDATE donations SET 
        type='$type',
        description='$description',
        donation_date='$donation_date',
        location='$location',
        donor_name='$donor_name',
        donor_email='$donor_email',
        donor_address='$donor_address'
        WHERE id='$id'";

    if ($conn->query($sql) === TRUE) {
        $update_message = "✅ تم التحديث بنجاح";
    } else {
        $update_message = "❌ خطأ في التحديث: " . $conn->error;
    }
}

// حذف
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);

    $conn->query("DELETE FROM requests WHERE donation_id = $id");
    $conn->query("DELETE FROM donations WHERE id = $id");
    header("Location: emp_donations.php");
    exit;
}

// جلب التبرعات
$result = $conn->query("SELECT * FROM donations");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة التبرعات</title>
    <style>
        body { font-family: Arial; background-color:#3b3b45; color:#333; }
        .container { width: 90%; margin: 30px auto; background-color: #acacb8; padding: 20px; border-radius: 10px; }
        table { width: 100%; border-collapse: collapse; background: #e3e3e7; margin-top: 20px; }
        th, td { padding: 10px; text-align: center; border: 1px solid #ccc; }
        th { background: #ddd; }
        .btn { padding: 5px 10px; border-radius: 5px; text-decoration: none; }
        .btn-update { background: #3b3b45; color: white; }
        .btn-delete { background: darkred; color: white; }
        .form-container { background: #e3e3e7; padding: 20px; margin-top: 20px; border-radius: 8px; }
        .form-container input { width: 100%; padding: 10px; margin-top: 10px; }
        .form-container input[type="submit"] { background-color: #3b3b45; color: white; }
    </style>
</head>
<body>
<div style="text-align: right; margin: 10px;">
    <a href="employee_dashboard.php" style="font-size: 24px; color: #e0bbff; text-decoration: none;">&#8592;</a>
</div>
<div class="container">
    <h2>إدارة التبرعات</h2>

    <?php if (!empty($update_message)): ?>
        <div style="color: green; text-align: center; font-weight: bold;">
            <?= $update_message ?>
        </div>
    <?php endif; ?>

    <table>
        <tr>
            <th>رقم</th>
            <th>النوع</th>
            <th>الوصف</th>
            <th>تاريخ التبرع</th>
            <th>الموقع</th>
            <th>اسم المتبرع</th>
            <th>البريد</th>
            <th>العنوان</th>
            <th>إجراءات</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['type'] ?></td>
                <td><?= $row['description'] ?></td>
                <td><?= $row['donation_date'] ?></td>
                <td><?= $row['location'] ?></td>
                <td><?= $row['donor_name'] ?></td>
                <td><?= $row['donor_email'] ?></td>
                <td><?= $row['donor_address'] ?></td>
                <td>
                    <a class="btn btn-update" href="?edit_id=<?= $row['id'] ?>">تحديث</a>
                    <a class="btn btn-delete" href="?delete_id=<?= $row['id'] ?>" onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>

    <?php
    // نموذج التحديث
    if (isset($_GET['edit_id'])):
        $edit_id = $_GET['edit_id'];
        $edit_result = $conn->query("SELECT * FROM donations WHERE id = $edit_id");
        $donation = $edit_result->fetch_assoc();
    ?>
    <form action="" method="POST" class="form-container">
        <h3>تحديث التبرع</h3>
        <input type="hidden" name="id" value="<?= $donation['id'] ?>">
        <input type="text" name="type" value="<?= $donation['type'] ?>" required>
        <input type="text" name="description" value="<?= $donation['description'] ?>" required>
        <input type="date" name="donation_date" value="<?= $donation['donation_date'] ?>" required>
        <input type="text" name="location" value="<?= $donation['location'] ?>" required>
        <input type="text" name="donor_name" value="<?= $donation['donor_name'] ?>" required>
        <input type="email" name="donor_email" value="<?= $donation['donor_email'] ?>" required>
        <input type="text" name="donor_address" value="<?= $donation['donor_address'] ?>" required>
        <input type="submit" name="update_donation" value="تحديث">
    </form>
    <?php endif; ?>
</div>
</body>
</html>
