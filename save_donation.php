<?php
session_start();

// 0. التحقق من وجود user_id في الجلسة
if (empty($_SESSION['user_id'])) {
    die("يجب تسجيل الدخول أولاً.");
}
$person_id = (int) $_SESSION['user_id'];

// 1. الاتصال بقاعدة البيانات
$host     = "localhost";
$dbname   = "project";
$username = "root";
$password = "";

try {
    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die("فشل الاتصال بقاعدة البيانات: " . $e->getMessage());
}

// 2. التأكد من إرسال البيانات بواسطة POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // استقبال بيانات التبرع
    $type        = $_POST["donation-type"] ?? '';
    $description = $_POST["donation-description"] ?? '';
    $date        = $_POST["donation-date"] ?? '';
    $location    = $_POST["donation-location"] ?? '';

    // استقبال بيانات المتبرع
    $donorName    = $_POST["donor_name"]    ?? '';
    $donorEmail   = $_POST["donor_email"]   ?? '';
    $donorAddress = $_POST["donor_address"] ?? '';

    // رفع الصورة
    if (isset($_FILES["donation-image"]) && $_FILES["donation-image"]["error"] === UPLOAD_ERR_OK) {
        $imageTmp   = $_FILES["donation-image"]["tmp_name"];
        $imageName  = basename($_FILES["donation-image"]["name"]);
        $targetDir  = "uploads/";
        $uniqueName = time() . "" . preg_replace('/[^A-Za-z0-9\-\.]/', '_', $imageName);
        $imagePath  = $targetDir . $uniqueName;

        if (!move_uploaded_file($imageTmp, $imagePath)) {
            die("فشل في رفع الصورة.");
        }
    } else {
        die("لم يتم اختيار صورة أو حدث خطأ أثناء الرفع.");
    }

    // 4. إدخال البيانات في جدول donations مع حقول المتبرع و person_id
    $sql = "
        INSERT INTO donations
            (type, description, donation_date, location, image_path,
             donor_name, donor_email, donor_address, person_id)
        VALUES
            (:type, :description, :donation_date, :location, :image_path,
             :donor_name, :donor_email, :donor_address, :person_id)
    ";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':type'            => $type,
        ':description'     => $description,
        ':donation_date'   => $date,
        ':location'        => $location,
        ':image_path'      => $imagePath,
        ':donor_name'      => $donorName,
        ':donor_email'     => $donorEmail,
        ':donor_address'   => $donorAddress,
        ':person_id'       => $person_id
    ]);

    // 5. إعادة التوجيه أو عرض رسالة نجاح
    header("Location: thank_you.html");
    exit();
}
?>