<?php
include 'db.php';

$update_message = '';

// حذف احتياج
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM needs WHERE needs_id = $id");
    header("Location: manage_needs.php");
    exit;
}

// إضافة احتياج
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_need'])) {
    $user_id = $_POST['user_id'];
    $need = $_POST['need'];
    $conn->query("INSERT INTO needs (user_id, need) VALUES ('$user_id', '$need')");
}

// تحديث احتياج
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_need'])) {
    $id = $_POST['needs_id'];
    $user_id = $_POST['user_id'];
    $need = $_POST['need'];
    $sql = "UPDATE needs SET user_id='$user_id', need='$need' WHERE needs_id='$id'";
    if ($conn->query($sql) === TRUE) {
        $update_message = "✅ تم التحديث بنجاح";
    } else {
        $update_message = "❌ خطأ: " . $conn->error;
    }
}

// جلب الاحتياجات
$result = $conn->query("SELECT * FROM needs");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة الاحتياجات</title>
    <style>
        body { font-family: Arial; background-color: #3b3b45; color: #333; }
        .container { width: 90%; margin: 30px auto; background-color: #acacb8; padding: 20px; border-radius: 10px; }
        table { width: 100%; border-collapse: collapse; background: #e3e3e7; margin-top: 20px; }
        th, td { padding: 10px; text-align: center; border: 1px solid #ccc; }
        th { background: #ddd; }
        .btn { padding: 5px 10px; border-radius: 5px; text-decoration: none; }
        .btn-update { background: #3b3b45; color: white; }
        .btn-delete { background: darkred; color: white; }
        .btn:hover { background-color: darkkhaki; }
        .form-container { background: #e3e3e7; padding: 20px; margin-top: 20px; border-radius: 8px; }
        .form-container input { width: 100%; padding: 10px; margin-top: 10px; }
        .form-container input[type="submit"] { background-color: #3b3b45; color: white; }
    </style>
</head>
<body>
<div style="text-align: right; margin: 10px;">
    <a href="admin_dashboard.php" style="font-size: 24px; color: #e0bbff; text-decoration: none;">&#8592;</a>
</div>
<div class="container">
    <h2 style="text-align:center;">إدارة الاحتياجات</h2>

    <?php if (!empty($update_message)): ?>
        <div style="text-align:center; color:green; font-weight:bold;"><?= $update_message ?></div>
    <?php endif; ?>

    <table>
        <tr>
            <th>رقم</th>
            <th>رقم المستخدم</th>
            <th>الاحتياج</th>
            <th>العمليات</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['needs_id'] ?></td>
            <td><?= $row['user_id'] ?></td>
            <td><?= $row['need'] ?></td>
            <td>
                <a class="btn btn-update" href="?edit_id=<?= $row['needs_id'] ?>">تحديث</a>
                <a class="btn btn-delete" href="?delete_id=<?= $row['needs_id'] ?>" onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <!-- نموذج إضافة أو تحديث -->
    <?php
    $need_id = '';
    $user_id = '';
    $need = '';
    $is_update = false;

    if (isset($_GET['edit_id'])) {
        $is_update = true;
        $id = $_GET['edit_id'];
        $edit_result = $conn->query("SELECT * FROM needs WHERE needs_id = $id");
        $row = $edit_result->fetch_assoc();
        $need_id = $row['needs_id'];
        $user_id = $row['user_id'];
        $need = $row['need'];
    }
    ?>

    <form method="POST" class="form-container">
        <h3><?= $is_update ? 'تحديث الاحتياج' : 'إضافة احتياج جديد' ?></h3>
        <?php if ($is_update): ?>
            <input type="hidden" name="needs_id" value="<?= $need_id ?>">
        <?php endif; ?>
        <input type="text" name="user_id" value="<?= $user_id ?>" placeholder="رقم المستخدم" required>
        <input type="text" name="need" value="<?= $need ?>" placeholder="الاحتياج" required>
        <input type="submit" name="<?= $is_update ? 'update_need' : 'add_need' ?>" value="<?= $is_update ? 'تحديث' : 'إضافة' ?>">
    </form>
</div>

</body>
</html>
