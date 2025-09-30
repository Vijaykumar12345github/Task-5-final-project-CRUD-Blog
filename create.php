<?php
include 'db.php';
include 'header.php';
if (!isset($_SESSION['user'])) {
    header('Location: login.php'); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    $stmt = $conn->prepare("INSERT INTO posts (title, content) VALUES (?, ?)");
    $stmt->bind_param("ss", $title, $content);
    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        echo "<p>Error adding post: " . htmlspecialchars($conn->error) . "</p>";
    }
    $stmt->close();
}
?>

<h2>Create Post</h2>
<form method="post">
  <input name="title" required placeholder="Title" style="width:100%"><br><br>
  <textarea name="content" required placeholder="Content" style="width:100%;height:150px"></textarea><br>
  <button type="submit">Add Post</button>
</form>

</main></body></html>
