<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['العنوان']) && isset($_POST['المحتوى'])) {
    $conn = new mysqli("localhost", "root", "", "project");
    $conn->set_charset("utf8");

    $title = $conn->real_escape_string($_POST['العنوان']);
    $content = $conn->real_escape_string($_POST['المحتوى']);

    $conn->query("INSERT INTO posts (عنوان, محتوى, تاريخ_النشر) VALUES ('$title', '$content', NOW())");
    $conn->close();

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <title>Give & Go - المنتدى</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f4f6f8;
      padding: 0;
      margin: 0;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      align-items: center;
    }

    header {
      background-image: url('https://plus.unsplash.com/premium_photo-1701462777886-a72962ce254f?w=700&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDY4fHx8ZW58MHx8fHx8');
      background-size: cover;
      background-position: center;
      height: 120px;
      width: 100%;
      display: flex;
      justify-content: space-between; /* تغيير هنا لجعل العناصر تتوزع بين الطرفين */
      align-items: center;
      padding: 0 20px;
      box-sizing: border-box;
      margin-bottom: 20px;
    }

    header .home-link {
      color: white;
      font-size: 20px;
    }

    header .home-link span {
      margin-left: 10px;
    }

    .overlay-text {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      color: white;
      font-size: 28px;
      font-weight: bold;
      text-align: center;
      z-index: 2;
    }

    main {
      width: 90%;
      max-width: 1000px;
      padding: 20px;
      background-color: #fff;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      margin-bottom: 20px;
      flex-grow: 1; /* لجعل main يتوسع ويملأ المساحة المتبقية */
    }

    .post {
      padding: 15px;
      margin-bottom: 15px;
      border-bottom: 1px solid #eee;
    }

    .post h3 {
      margin-top: 0;
      color: #333;
    }

    .post p {
      color: #555;
      line-height: 1.6;
    }

    .post-actions {
      margin-top: 10px;
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .comment-button {
      background: none;
      border: none;
      color: #777;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 5px;
      font-size: 14px;
    }

    .comment-button:hover {
      color: #2ecc71;
    }

    .comment-section {
      margin-top: 20px;
      padding-left: 20px;
    }

    .comment {
      padding: 10px;
      margin-bottom: 10px;
      border-left: 2px solid #ddd;
    }

    .comment p {
      color: #666;
      font-size: 14px;
      margin-bottom: 5px;
    }

    .comment-form {
      margin-top: 20px;
    }

    .comment-form textarea {
      width: calc(100% - 20px);
      padding: 10px;
      margin-bottom: 10px;
      border: 1px solid #ddd;
      border-radius: 5px;
      min-height: 80px;
      resize: vertical;
    }

    .comment-form button {
      background-color: #2ecc71;
      color: white;
      border: none;
      padding: 8px 15px;
      border-radius: 5px;
      cursor: pointer;
      font-size: 14px;
    }

    .comment-form button:hover {
      background-color: #27ae60;
    }

    #postForm {
      background-color: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 0 5px rgba(0, 0, 0, 0.05);
      margin-bottom: 20px;
    }

    #postForm input[type="text"], #postForm textarea {
      width: calc(100% - 20px);
      padding: 10px;
      margin-bottom: 10px;
      border: 1px solid #ddd;
      border-radius: 5px;
    }

    #postForm textarea {
      min-height: 100px;
    }

    #postForm button {
      background-color: #2ecc71;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 5px;
      cursor: pointer;
      font-size: 16px;
    }

    #postForm button:hover {
      background-color: #27ae60;
    }

    .new-post-button {
      background-color: #2ecc71;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 5px;
      cursor: pointer;
      font-size: 16px;
      margin-bottom: 20px;
    }

    .new-post-button:hover {
      background-color: #27ae60;
    }

    footer {
      background-color: #27ae60;
      color: #fff;
      padding: 15px 20px;
      font-size: 14px;
      width: 100%;
      box-sizing: border-box;
      display: flex;
      justify-content: center;
      align-items: center;
      margin-top: auto; /* لجعل الفوتر يلتصق بأسفل الصفحة */
      text-align: center;
    }

    .home-link {
      text-decoration: none;
      color: #fff;
      font-size: 18px;
      display: inline-flex;
      align-items: center;
    }

    .home-link span {
      font-size: 20px;
      margin-left: 8px;
    }
  </style>
  <script>
    function toggleForm() {
      var form = document.getElementById("postForm");
      form.style.display = (form.style.display === "none" || form.style.display === "") ? "block" : "none";
    }

    function loadComments(postId) {
      const commentsSection = document.getElementById('comments-' + postId);
      const commentsContainer = commentsSection.querySelector('.comments-container');

      if (commentsSection.style.display === 'none' || commentsSection.style.display === '') {
        fetch('جلب_التعليقات.php?post_id=' + postId)
          .then(response => response.json())
          .then(data => {
            commentsContainer.innerHTML = '';
            if (data.length > 0) {
              data.forEach(comment => {
                const div = document.createElement('div');
                div.classList.add('comment');
                div.innerHTML = `
                  <p>${comment['نص_التعليق']}</p>
                  <p style="font-size: 11px; color: #999;">تاريخ التعليق: ${comment['تاريخ_التعليق']}</p>
                `;
                commentsContainer.appendChild(div);
              });
            } else {
              commentsContainer.innerHTML = '<div class="comment"><p>لا يوجد تعليقات حتى الآن.</p></div>';
            }
          });
        commentsSection.style.display = 'block';
      } else {
        commentsSection.style.display = 'none';
      }
    }

    function submitComment(postId) {
      var commentText = document.getElementById('commentText-' + postId).value;

      if (commentText.trim() === "") {
        alert("يرجى كتابة تعليق.");
        return;
      }

      var formData = new FormData();
      formData.append('post_id', postId);
      formData.append('comment', commentText);

      fetch('اضافة_تعليق.php', {
        method: 'POST',
        body: formData
      }).then(response => response.text()).then(data => {
        document.getElementById('commentText-' + postId).value = '';
        loadComments(postId);
      }).catch(error => {
        console.error('حدث خطأ أثناء إرسال التعليق:', error);
      });
    }
  </script>
</head>
<body>

  <header>
    <a href="front.php" class="home-link"><span>🏠</span></a>
  </header>

  <main>
    <button onclick="toggleForm()" class="new-post-button">مشاركة موضوع جديد</button>

    <form id="postForm" action="" method="post" style="display:none;">
      <input type="text" name="العنوان" placeholder="أدخل عنوان الموضوع" required />
      <textarea name="المحتوى" placeholder="أدخل محتوى الموضوع" required></textarea>
      <button type="submit">نشر المشاركة</button>
    </form>

    <div id="posts">
<?php
        $conn = new mysqli("localhost", "root", "", "project");
        if ($conn->connect_error) {
          die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
        }
        $conn->set_charset("utf8");

        $sql = "SELECT p.id, p.عنوان, p.محتوى, p.تاريخ_النشر FROM posts p ORDER BY p.تاريخ_النشر DESC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
            echo '<div class="post">';
            echo '<h3>' . htmlspecialchars($row['عنوان']) . '</h3>';
            echo '<p>' . nl2br(htmlspecialchars($row['محتوى'])) . '</p>';
            echo '<p style="font-size: 12px; color: #888;">تاريخ النشر: ' . $row['تاريخ_النشر'] . '</p>';
            echo '<div class="post-actions">';
            echo '<button class="comment-button" onclick="loadComments(' . $row['id'] . ')"><span>💬</span> تعليق</button>';
            echo '</div>';

            echo '<div id="comments-' . $row['id'] . '" class="comment-section" style="display:none;">';
            echo '<h4>التعليقات:</h4>';
            echo '<div class="comments-container"></div>'; // ✅ العنصر الجديد لإظهار التعليقات بالجافاسكريبت

            echo '<div class="comment-form">';
            echo '<textarea id="commentText-' . $row['id'] . '" placeholder="أضف تعليقًا"></textarea>';
            echo '<button onclick="submitComment(' . $row['id'] . ')">إرسال تعليق</button>';
            echo '</div>';
            echo '</div>';

            echo '</div>';
          }
        } else {
          echo '<p>لا توجد مشاركات حتى الآن.</p>';
        }

        $conn->close();
      ?>
    </div>
  </main>

  <footer>
    <div class="footer-content">
      جميع الحقوق محفوظة &copy; 2025 - Give & Go
    </div>
  </footer>

</body>
</html>
