<?php
include 'db.php';
$update_message = '';

// حذف موظف
if (isset($_GET['delete_emp_id'])) {
    $id = intval($_GET['delete_emp_id']);
    $conn->query("DELETE FROM employees WHERE id = $id");
    header("Location: manage_all.php");
    exit;
}

// إضافة موظف
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_employee'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];
    $conn->query("INSERT INTO employees (name, email, password, role) 
                  VALUES ('$name', '$email', '$password', '$role')");
}

// تحديث موظف
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_employee'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];
    $sql = "UPDATE employees SET name='$name', email='$email', password='$password', role='$role' WHERE id='$id'";
    $update_message = $conn->query($sql) === TRUE ? "✅ تم التحديث بنجاح" : "❌ خطأ: " . $conn->error;
}
$employees_result = $conn->query("SELECT * FROM employees");

// بيانات نموذج التحديث
$is_update = false;
$id = $name = $email = $password = $role = '';
if (isset($_GET['edit_emp_id'])) {
    $is_update = true;
    $edit_id = $_GET['edit_emp_id'];
    $edit_result = $conn->query("SELECT * FROM employees WHERE id = $edit_id");
    if ($edit_result && $edit_result->num_rows > 0) {
        $row = $edit_result->fetch_assoc();
        extract($row);
    }
}

// إضافة مستخدم
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_user'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];
    $user_type = $_POST['user_type'];
    $address = $_POST['address'];

    $sql = "INSERT INTO persone (name, email, phone, password, user_type, address) 
            VALUES ('$name', '$email', '$phone', '$password', '$user_type', '$address')";
    $conn->query($sql);
}

// حذف مستخدم
if (isset($_GET['delete_user_id'])) {
    $id = $_GET['delete_user_id'];
    $conn->query("SET FOREIGN_KEY_CHECKS=0");
    $conn->query("DELETE FROM needs WHERE user_id = '$id'");
    $conn->query("DELETE FROM donations WHERE person_id = '$id'");
    $conn->query("DELETE FROM requests WHERE user_id = '$id'");
    $conn->query("DELETE FROM food_items WHERE user_id = '$id'");
    $conn->query("DELETE FROM persone WHERE id='$id'");
    $conn->query("SET FOREIGN_KEY_CHECKS=1");
}
$users_result = $conn->query("SELECT * FROM persone");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة الموظفين والمستخدمين</title>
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
    <h2>الموظفون</h2>

    <?php if (!empty($update_message)): ?>
        <div style="text-align:center; color:green; font-weight:bold;"><?= $update_message ?></div>
    <?php endif; ?>

    <table>
        <tr>
            <th>الرقم</th>
            <th>الاسم</th>
            <th>البريد</th>
            <th>كلمة المرور</th>
            <th>الدور</th>
            <th>العمليات</th>
        </tr>
        <?php while ($row = $employees_result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['name'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><?= $row['password'] ?></td>
                <td><?= $row['role'] ?></td>
                <td>
                    <a class="btn btn-update" href="?edit_emp_id=<?= $row['id'] ?>">تحديث</a>
                    <a class="btn btn-delete" href="?delete_emp_id=<?= $row['id'] ?>" onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>

    <!-- نموذج الموظفين -->
    <form method="POST" class="form-container">
        <h3><?= $is_update ? 'تحديث موظف' : 'إضافة موظف جديد' ?></h3>
        <?php if ($is_update): ?>
            <input type="hidden" name="id" value="<?= $id ?>">
        <?php endif; ?>
        <input type="text" name="name" value="<?= $name ?>" placeholder="الاسم" required>
        <input type="email" name="email" value="<?= $email ?>" placeholder="البريد الإلكتروني" required>
        <input type="text" name="password" value="<?= $password ?>" placeholder="كلمة المرور" required>
        <select name="role" required>
            <option value="">اختر الدور</option>
            <option value="admin" <?= $role == 'admin' ? 'selected' : '' ?>>مدير</option>
            <option value="employee" <?= $role == 'employee' ? 'selected' : '' ?>>موظف</option>
        </select>
        <input type="submit" name="<?= $is_update ? 'update_employee' : 'add_employee' ?>" value="<?= $is_update ? 'تحديث' : 'إضافة' ?>">
    </form>

    <!-- المستخدمين -->
    <h2>المستخدمون</h2>
    <form action="" method="POST" class="form-container">
        <h3>إضافة مستخدم جديد</h3>
        <input type="text" name="name" placeholder="الاسم" required>
        <input type="text" name="email" placeholder="البريد الإلكتروني" required>
        <input type="text" name="phone" placeholder="رقم الهاتف" required>
        <input type="text" name="password" placeholder="كلمة المرور" required>
        <input type="text" name="address" placeholder="العنوان" required>
        <select name="user_type" required>
            <option value="donor">Donor</option>
            <option value="needy">Needy</option>
        </select>
        <input type="submit" name="add_user" value="إضافة">
    </form>

    <table>
        <thead>
        <tr>
            <th>الاسم</th>
            <th>البريد الإلكتروني</th>
            <th>الهاتف</th>
            <th>كلمة المرور</th>
            <th>النوع</th>
            <th>العنوان</th>
            <th>العمليات</th>
        </tr>
        </thead>
        <tbody>
        <?php
        if ($users_result->num_rows > 0) {
            while($row = $users_result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['name']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['phone']}</td>
                        <td>{$row['password']}</td>
                        <td>{$row['user_type']}</td>
                        <td>{$row['address']}</td>
                        <td><a href='?delete_user_id={$row['id']}' class='btn btn-delete' onclick=\"return confirm('هل أنت متأكد؟');\">حذف</a></td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='7'>لا يوجد بيانات.</td></tr>";
        }
        ?>
        </tbody>
    </table>
</div>
</body>
</html>
