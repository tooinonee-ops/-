<?php
include 'db.php';

$update_message = '';
// ===== إدارة التبرعات =====
// تحديث التبرع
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

// حذف التبرع
if (isset($_GET['delete_donation_id'])) {
    $del_id = intval($_GET['delete_donation_id']);
    $conn->query("DELETE FROM requests WHERE donation_id = $del_id");
    $conn->query("DELETE FROM donations WHERE id = $del_id");
    header("Location: manage_donations.php");
    exit;
}

// جلب التبرعات
$donations = $conn->query("SELECT * FROM donations");

// ===== إدارة الطلبات =====
$add_message = '';

// حذف الطلب
if (isset($_GET['delete_request_id'])) {
    $rid = intval($_GET['delete_request_id']);
    if ($conn->query("DELETE FROM requests WHERE id = $rid")) {
        header("Location: manage_donations.php");
        exit;
    } else {
        echo "❌ خطأ في الحذف: " . $conn->error;
    }
}

// إضافة الطلب
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_request'])) {
    $donation_id = $_POST['donation_id'];
    $name = $_POST['name'];
    $address = $_POST['address'];
    $created_at = $_POST['created_at'];
    $email = $_POST['email'];
    $user_id = $_POST['user_id'];

    $conn->query("INSERT INTO requests (donation_id, name, address, created_at, email, user_id)
                  VALUES ('$donation_id', '$name', '$address', '$created_at', '$email', '$user_id')");
}

// تحديث الطلب
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_request'])) {
    $rid = $_POST['id'];
    $donation_id = $_POST['donation_id'];
    $name = $_POST['name'];
    $address = $_POST['address'];
    $created_at = $_POST['created_at'];
    $email = $_POST['email'];
    $user_id = $_POST['user_id'];

    $sql = "UPDATE requests SET 
                donation_id='$donation_id',
                name='$name',
                address='$address',
                created_at='$created_at',
                email='$email',
                user_id='$user_id'
            WHERE id='$rid'";
    if ($conn->query($sql) === TRUE) {
        $update_message = "✅ تم تحديث الطلب بنجاح";
    } else {
        $update_message = "❌ خطأ: " . $conn->error;
    }
}

// جلب الطلبات
$requests = $conn->query("SELECT * FROM requests");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة التبرعات والطلبات</title>
    <style>
        body { font-family: Arial; background-color:#3b3b45; color:#333; margin:0; padding:20px; }
        .container { width: 90%; margin: 30px auto; background-color: #acacb8; padding: 20px; border-radius: 10px; }
        h2 { text-align:center; color:#333; }
        table { width: 100%; border-collapse: collapse; background: #e3e3e7; margin-top: 20px; }
        th, td { padding: 10px; text-align: center; border: 1px solid #ccc; }
        th { background: #ddd; }
        .btn { padding: 5px 10px; border-radius: 5px; text-decoration: none; margin:0 2px; display:inline-block; }
        .btn-update { background: #3b3b45; color: white; }
        .btn-delete { background: darkred; color: white; }
        .btn:hover { background-color: darkkhaki; }
        .form-container { background: #e3e3e7; padding: 20px; margin-top: 20px; border-radius: 8px; }
        .form-container input, .form-container select { width: 100%; padding: 10px; margin-top: 10px; }
        .form-container input[type="submit"] { background-color: #3b3b45; color: white; cursor: pointer; }
    </style>
</head>
<body>
<div style="text-align: right; margin: 10px;">
    <a href="admin_dashboard.php" style="font-size: 24px; color: #e0bbff; text-decoration: none;">&#8592;</a>
</div>
    <!-- إدارة التبرعات -->
    <div class="container">
        <h2>إدارة التبرعات</h2>
        <?php if (!empty($update_message)): ?>
            <div style="color: green; text-align: center; font-weight: bold;"><?php echo $update_message; ?></div>
        <?php endif; ?>
        <table>
            <tr>
                <th>رقم</th><th>النوع</th><th>الوصف</th><th>تاريخ النشر</th><th>الموقع</th><th>اسم المتبرع</th><th>البريد</th><th>العنوان</th><th>إجراءات</th>
            </tr>
            <?php while($row = $donations->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['type']; ?></td>
                <td><?php echo $row['description']; ?></td>
                <td><?php echo $row['donation_date']; ?></td>
                <td><?php echo $row['location']; ?></td>
                <td><?php echo $row['donor_name']; ?></td>
                <td><?php echo $row['donor_email']; ?></td>
                <td><?php echo $row['donor_address']; ?></td>
                <td>
                    <a class="btn btn-update" href="?edit_id=<?php echo $row['id']; ?>">تحديث</a>
                    <a class="btn btn-delete" href="?delete_donation_id=<?php echo $row['id']; ?>" onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
        <?php if (isset($_GET['edit_id'])):
            $eid = $_GET['edit_id'];
            $er = $conn->query("SELECT * FROM donations WHERE id = $eid")->fetch_assoc();
        ?>
        <form method="POST" class="form-container">
            <h3>تحديث التبرع</h3>
            <input type="hidden" name="id" value="<?php echo $er['id']; ?>">
            <input type="text" name="type" value="<?php echo $er['type']; ?>" required>
            <input type="text" name="description" value="<?php echo $er['description']; ?>" required>
            <input type="date" name="donation_date" value="<?php echo $er['donation_date']; ?>" required>
            <input type="text" name="location" value="<?php echo $er['location']; ?>" required>
            <input type="text" name="donor_name" value="<?php echo $er['donor_name']; ?>" required>
            <input type="email" name="donor_email" value="<?php echo $er['donor_email']; ?>" required>
            <input type="text" name="donor_address" value="<?php echo $er['donor_address']; ?>" required>
            <input type="submit" name="update_donation" value="تحديث">
        </form>
        <?php endif; ?>
    </div>

    <!-- إدارة الطلبات -->
    <div class="container">
        <h2>إدارة الطلبات</h2>
        <?php if (!empty($add_message)): ?>
            <div style="color: green; text-align: center; font-weight: bold;"><?php echo $add_message; ?></div>
        <?php endif; ?>
        <table>
            <tr>
                <th>رقم</th><th>رقم التبرع</th><th>الاسم</th><th>العنوان</th><th>البريد</th><th>التاريخ</th><th>رقم المستخدم</th><th>إجراءات</th>
            </tr>
            <?php while ($rq = $requests->fetch_assoc()): ?>
            <tr>
                <td><?php echo $rq['id']; ?></td>
                <td><?php echo $rq['donation_id']; ?></td>
                <td><?php echo $rq['name']; ?></td>
                <td><?php echo $rq['address']; ?></td>
                <td><?php echo $rq['email']; ?></td>
                <td><?php echo $rq['created_at']; ?></td>
                <td><?php echo $rq['user_id']; ?></td>
                <td>
                    <a class="btn btn-update" href="?edit_req_id=<?php echo $rq['id']; ?>">تحديث</a>
                    <a class="btn btn-delete" href="?delete_request_id=<?php echo $rq['id']; ?>" onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
        <?php
        $is_req_update = isset($_GET['edit_req_id']);
        $reqd = ['id'=>'','donation_id'=>'','name'=>'','address'=>'','created_at'=>'','email'=>'','user_id'=>''];
        if ($is_req_update) {
            $rr = $conn->query("SELECT * FROM requests WHERE id=".(int)$_GET['edit_req_id'])->fetch_assoc();
            $reqd = $rr;
        }
        ?>
        <form method="POST" class="form-container">
            <h3><?php echo $is_req_update ? 'تحديث الطلب' : 'إضافة طلب جديد'; ?></h3>
            <?php if ($is_req_update): ?><input type="hidden" name="id" value="<?php echo $reqd['id']; ?>"><?php endif; ?>
            <select name="donation_id" required>
                <option value="">اختر رقم التبرع</option>
                <?php
                $dl = $conn->query("SELECT id FROM donations");
                while ($dlo = $dl->fetch_assoc()):
                    $sel = ($dlo['id']==$reqd['donation_id'])?'selected':'';
                ?>
                <option value="<?php echo $dlo['id']; ?>" <?php echo $sel; ?>><?php echo $dlo['id']; ?></option>
                <?php endwhile; ?>
            </select>
            <input type="text" name="name" value="<?php echo $reqd['name']; ?>" placeholder="الاسم" required>
            <input type="text" name="address" value="<?php echo $reqd['address']; ?>" placeholder="العنوان" required>
            <input type="email" name="email" value="<?php echo $reqd['email']; ?>" placeholder="البريد الإلكتروني" required>
            <input type="date" name="created_at" value="<?php echo $reqd['created_at']; ?>" required>
            <select name="user_id" required>
                <option value="">اختر المستخدم</option>
                <?php
                $usl = $conn->query("SELECT id, name FROM persone");
                while ($ulo = $usl->fetch_assoc()):
                    $selu = ($ulo['id']==$reqd['user_id'])?'selected':'';
                ?>
                <option value="<?php echo $ulo['id']; ?>" <?php echo $selu; ?>><?php echo $ulo['name'].' ('.$ulo['id'].')'; ?></option>
                <?php endwhile; ?>
            </select>
            <input type="submit" name="<?php echo $is_req_update ? 'update_request' : 'add_request'; ?>" value="<?php echo $is_req_update ? 'تحديث' : 'إضافة'; ?>">
        </form>
    </div>
</body>
</html>
<?php $conn->close(); ?>
