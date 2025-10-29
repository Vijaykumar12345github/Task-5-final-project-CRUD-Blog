<?php
include 'db.php';

if ($_POST) {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    
    // Server-side validation
    $errors = [];
    if (empty($title)) $errors[] = 'Title is required.';
    if (strlen($title) > 255) $errors[] = 'Title too long.';
    if (empty($content)) $errors[] = 'Content is required.';
    
    if (empty($errors)) {
        // Use prepared statement to prevent SQL injection
        $stmt = $conn->prepare("INSERT INTO posts (title, content) VALUES (?, ?)");
        $stmt->bind_param('ss', $title, $content);
        $stmt->execute();
        $stmt->close();
        header("Location: index.php");
        exit;
    }
}
?>

<form method="POST" onsubmit="return validateForm()">
    Title: <input type="text" name="title" required maxlength="255" value="<?= htmlspecialchars($_POST['title'] ?? '') ?>"><br>
    Content:<br>
    <textarea name="content" required><?= htmlspecialchars($_POST['content'] ?? '') ?></textarea><br>
    <button type="submit">Save</button>
</form>

<script>
function validateForm() {
    const title = document.querySelector('[name="title"]').value.trim();
    const content = document.querySelector('[name="content"]').value.trim();
    if (!title || !content) {
        alert('All fields are required.');
        return false;
    }
    return true;
}
</script>