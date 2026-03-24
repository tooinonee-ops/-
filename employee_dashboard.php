<?php
// الاتصال بقاعدة البيانات
include 'db.php';

// ===== إدارة التعليقات =====
if (isset($_GET['delete_comment_id'])) {
    $id = intval($_GET['delete_comment_id']);
    $conn->query("DELETE FROM comments WHERE id = $id");
    header("Location: emp_message.php");
    exit;
}

// ===== إدارة المشاركات =====
$update_message = '';
if (isset($_GET['delete_post_id'])) {
    $id = intval($_GET['delete_post_id']);
    $conn->query("DELETE FROM posts WHERE id = $id");
    header("Location: emp_message.php");
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_post'])) {
    $title = $_POST['عنوان'];
    $content = $_POST['محتوى'];
    $post_date = $_POST['تاريخ_النشر'];
    $conn->query("INSERT INTO posts (عنوان, محتوى, تاريخ_النشر) VALUES ('$title', '$content', '$post_date')");
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_post'])) {
    $id = $_POST['id'];
    $title = $_POST['عنوان'];
    $content = $_POST['محتوى'];
    $post_date = $_POST['تاريخ_النشر'];
    if ($conn->query("UPDATE posts SET عنوان='$title', محتوى='$content', تاريخ_النشر='$post_date' WHERE id='$id'") === TRUE) {
        $update_message = "✅ تم التحديث بنجاح";
    } else {
        $update_message = "❌ خطأ: " . $conn->error;
    }
}

// ===== إدارة رسائل اتصل بنا =====
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_user'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];
    $conn->query("INSERT INTO content_us (name, email, message) VALUES ('$name', '$email', '$message')");
}
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_user'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];
    $conn->query("UPDATE content_us SET name='$name', email='$email', message='$message' WHERE id='$id'");
}
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['reply_message'])) {
    $id = $_POST['id'];
    $reply = $_POST['reply'];
    $conn->query("UPDATE content_us SET reply='$reply' WHERE id='$id'");
}
if (isset($_GET['delete_cu_id'])) {
    $id = intval($_GET['delete_cu_id']);
    $conn->query("DELETE FROM content_us WHERE id='$id'");
    header("Location: emp_message.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم - الكل</title>
    <style>
        body { font-family: Arial; background-color:#3b3b45; color:#333; margin:0; padding:20px; }
        h2 { text-align:center; color:#333; margin-top:40px; }
        .container { width: 90%; margin: 0 auto; background-color: #acacb8; padding: 20px; border-radius: 10px; }
        table { width: 100%; border-collapse: collapse; background: #e3e3e7; margin-top: 20px; }
        th, td { padding: 10px; text-align: center; border: 1px solid #ccc; }
        th { background: #ddd; }
        .btn { padding: 5px 10px; border-radius: 5px; text-decoration: none; margin: 0 2px; display:inline-block; }
        .btn-delete { background: darkred; color: white; }
        .btn-update { background: #3b3b45; color: white; }
        .btn-info { background: #3498db; color: white; }
        .btn:hover { background-color: darkkhaki; }
        .form-container { background: #e3e3e7; padding: 20px; margin-top: 20px; border-radius: 8px; }
        .form-container input, .form-container textarea, .form-container select { width: 100%; padding: 10px; margin-top: 10px; }
        .form-container input[type="submit"] { background-color: #3b3b45; color: white; cursor: pointer; }
    </style>
</head>
<body>
<div style="text-align: right; margin: 10px;">
    <a href="employee_dashboard.php" style="font-size: 24px; color: #e0bbff; text-decoration: none;">&#8592;</a>
</div>
    <!-- التعليقات -->
    <div class="container">
        <h2>إدارة التعليقات</h2>
        <table>
            <tr>
                <th>رقم</th>
                <th>رقم المشاركة</th>
                <th>نص التعليق</th>
                <th>تاريخ التعليق</th>
                <th>إجراءات</th>
            </tr>
            <?php
            $res = $conn->query("SELECT * FROM comments");
            while ($row = $res->fetch_assoc()):
            ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['post_id'] ?></td>
                <td><?= $row['نص_التعليق'] ?></td>
                <td><?= $row['تاريخ_التعليق'] ?></td>
                <td>
                    <a class="btn btn-delete" href="?delete_comment_id=<?= $row['id'] ?>" onclick="return confirm('هل أنت متأكد من الحذف؟');">حذف</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

    <!-- المشاركات -->
    <div class="container">
        <h2>إدارة المشاركات</h2>
        <?php if (!empty($update_message)): ?>
            <div style="text-align:center; color:green; font-weight:bold;"><?= $update_message ?></div>
        <?php endif; ?>
        <table>
            <tr>
                <th>رقم</th>
                <th>العنوان</th>
                <th>المحتوى</th>
                <th>تاريخ النشر</th>
                <th>العمليات</th>
            </tr>
            <?php
            $res = $conn->query("SELECT * FROM posts");
            while ($row = $res->fetch_assoc()):
            ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['عنوان'] ?></td>
                <td><?= $row['محتوى'] ?></td>
                <td><?= $row['تاريخ_النشر'] ?></td>
                <td>
                    <a class="btn btn-update" href="?edit_id=<?= $row['id'] ?>">تحديث</a>
                    <a class="btn btn-delete" href="?delete_post_id=<?= $row['id'] ?>" onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
        <!-- نموذج إضافة/تحديث -->
        <?php
        $is_update = isset($_GET['edit_id']);
        $post = ['id'=>'','عنوان'=>'','محتوى'=>'','تاريخ_النشر'=>''];
        if ($is_update) {
            $r = $conn->query("SELECT * FROM posts WHERE id=".(int)$_GET['edit_id'])->fetch_assoc();
            $post = $r;
        }
        ?>
        <form method="POST" class="form-container">
            <h3><?= $is_update ? 'تحديث المشاركة' : 'إضافة مشاركة جديدة' ?></h3>
            <?php if ($is_update): ?><input type="hidden" name="id" value="<?= $post['id'] ?>"><?php endif; ?>
            <input type="text" name="عنوان" value="<?= $post['عنوان'] ?>" placeholder="العنوان" required>
            <textarea name="محتوى" rows="4" placeholder="المحتوى" required><?= $post['محتوى'] ?></textarea>
            <input type="date" name="تاريخ_النشر" value="<?= $post['تاريخ_النشر'] ?>" required>
            <input type="submit" name="<?= $is_update ? 'update_post' : 'add_post' ?>" value="<?= $is_update ? 'تحديث' : 'إضافة' ?>">
        </form>
    </div>

    <!-- رسائل اتصل بنا -->
    <div class="container">
        <h2>Contact Management</h2>
        <!-- إضافة رسالة -->
        <form action="" method="POST" class="form-container">
            <h3>إرسال رسالة جديدة</h3>
            <input type="text" name="name" placeholder="Name" required>
            <input type="text" name="email" placeholder="Email" required>
            <input type="text" name="message" placeholder="Message" required>
            <input type="submit" name="add_user" value="Add">
        </form>
        <!-- جدول الرسائل -->
        <table>
            <thead>
                <tr>
                    <th>Name</th><th>Email</th><th>Message</th><th>Reply</th><th>Procedures</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $res = $conn->query("SELECT * FROM content_us");
                if ($res->num_rows > 0) {
                    while ($row = $res->fetch_assoc()) {
                        echo "<tr>
                                <td>{$row['name']}</td>
                                <td>{$row['email']}</td>
                                <td>{$row['message']}</td>
                                <td>".($row['reply']?:'No reply yet')."</td>
                                <td>
                                  <a class='btn btn-info' href='?edit_id={$row['id']}'>Update</a>
                                  <a class='btn btn-delete' href='?delete_cu_id={$row['id']}' onclick=\"return confirm('هل أنت متأكد؟');\">Delete</a>
                                  <a class='btn btn-info' href='?reply_id={$row['id']}'>Reply</a>
                                </td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>There is no data to display.</td></tr>";
                }
                ?>
            </tbody>
        </table>
        <!-- نموذج تحديث -->
        <?php
        if (isset($_GET['edit_id']) && !isset($_GET['reply_id'])) {
            $r = $conn->query("SELECT * FROM content_us WHERE id=".(int)$_GET['edit_id'])->fetch_assoc();
        ?>
        <h2>Update contact</h2>
        <form action="" method="POST" class="form-container">
            <input type="hidden" name="id" value="<?= $r['id'] ?>">
            <input type="text" name="name" value="<?= $r['name'] ?>" required>
            <input type="text" name="email" value="<?= $r['email'] ?>" required>
            <input type="text" name="message" value="<?= $r['message'] ?>" required>
            <input type="submit" name="update_user" value="Update">
        </form>
        <?php } ?>

        <!-- نموذج رد -->
        <?php
        if (isset($_GET['reply_id'])) {
            $r = $conn->query("SELECT * FROM content_us WHERE id=".(int)$_GET['reply_id'])->fetch_assoc();
        ?>
        <h2>Reply to User</h2>
        <form action="" method="POST" class="form-container">
            <input type="hidden" name="id" value="<?= $r['id'] ?>">
            <textarea name="reply" required><?= $r['reply'] ?></textarea>
            <input type="submit" name="reply_message" value="Send Reply">
        </form>
        <?php } ?>
    </div>

</body>
</html>

<?php $conn->close(); ?>
