<?php
include 'db.php';

$result = $conn->query("SELECT * FROM posts ORDER BY تاريخ_النشر DESC");

while ($row = $result->fetch_assoc()) {
    $post_id = $row['id'];
    echo '<div class="post">';
    echo '<h3>' . htmlspecialchars($row['عنوان']) . '</h3>';
    echo '<p>' . nl2br(htmlspecialchars($row['محتوى'])) . '</p>';
    echo '<div class="post-actions">';
    echo '<button class="comment-button" onclick="loadComments(' . $post_id . ')">💬 تعليقات</button>';
    echo '</div>';

    // قسم التعليقات
    echo '<div class="comment-section" id="comments-' . $post_id . '" style="display:none;">';

    $comments = $conn->query("SELECT * FROM comments WHERE post_id = $post_id ORDER BY تاريخ_التعليق ASC");
    while ($comment = $comments->fetch_assoc()) {
        echo '<div class="comment"><p>' . htmlspecialchars($comment['نص_التعليق']) . '</p></div>';
    }

    echo '<div class="comment-form">';
    echo '<textarea id="commentText-' . $post_id . '" placeholder="أضف تعليقك..."></textarea>';
    echo '<button onclick="submitComment(' . $post_id . ')">إرسال</button>';
    echo '</div>';

    echo '</div>'; // نهاية comment-section
    echo '</div>'; // نهاية post
}

$conn->close();
?>
