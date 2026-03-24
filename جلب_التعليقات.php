<?php
if (isset($_GET['post_id'])) {
    $conn = new mysqli("localhost", "root", "", "project");
    $conn->set_charset("utf8");

    $post_id = intval($_GET['post_id']);
    $sql = "SELECT نص_التعليق, تاريخ_التعليق FROM comments WHERE post_id = $post_id ORDER BY تاريخ_التعليق ASC";
    $result = $conn->query($sql);

    $comments = [];
    while ($row = $result->fetch_assoc()) {
        $comments[] = $row;
    }

    header('Content-Type: application/json');
    echo json_encode($comments);
    $conn->close();
}
?>
