<?php
include 'db.php';
date_default_timezone_set("Asia/Riyadh");

$today = new DateTime();
$notify_days = [7, 5, 2, 1]; // الأيام المراد التذكير بها

foreach ($notify_days as $days_before) {
    $target_date = $today->modify("+$days_before day")->format("Y-m-d");

    // جلب العناصر التي تنتهي صلاحيتها خلال الأيام المحددة
    $sql = "SELECT fi.id, fi.food_name, fi.expiry_date, u.email 
            FROM food_items fi
            JOIN users u ON fi.user_id = u.id
            WHERE fi.expiry_date = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $target_date);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $food_id = $row['id'];
        $user_email = $row['email'];
        $food_name = $row['food_name'];

        // التحقق من أنه لم يتم إرسال إشعار لنفس اليوم و نفس الفترة
        $check = $conn->prepare("SELECT id FROM food_notifications WHERE food_item_id = ? AND notify_day = ? AND notified_at = ?");
        $today_str = date("Y-m-d");
        $check->bind_param("iis", $food_id, $days_before, $today_str);
        $check->execute();
        $res = $check->get_result();

        if ($res->num_rows == 0) {
            // أرسل الإيميل
            $subject = "تنبيه صلاحية: $food_name";
            $message = "العنصر '$food_name' ينتهي خلال $days_before يوم - تاريخ الانتهاء: {$row['expiry_date']}";
            $headers = "From: notify@givego.com";

            mail($user_email, $subject, $message, $headers); // تأكد من إعداد البريد في السيرفر المحلي

            // سجل الإشعار في الجدول
            $insert = $conn->prepare("INSERT INTO food_notifications (food_item_id, notify_day, notified_at) VALUES (?, ?, ?)");
            $insert->bind_param("iis", $food_id, $days_before, $today_str);
            $insert->execute();
        }
    }
}
?>
