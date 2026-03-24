<?php
// اضافة_تعليق.php
include 'db.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['العنوان'];
    $content = $_POST['المحتوى'];
    $date = date('Y-m-d H:i:s');

    $sql = "INSERT INTO posts (عنوان, محتوى, تاريخ_النشر) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $title, $content, $date);

    if ($stmt->execute()) {
        echo "<script>alert('تمت إضافة المشاركة بنجاح'); window.location.href='forum.php';</script>";
    } else {
        echo "خطأ: " . $conn->error;
    }

    $stmt->close();
    $conn->close();
}
?>
