<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';
requireLogin();
$user = currentUser();

$id = (int)($_GET['id'] ?? 0);
$stmt = $mysqli->prepare("SELECT * FROM posts WHERE id=? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$post) { header('Location: index.php'); exit; }
// allow owner or admin/editor
if ($post['user_id'] != $user['id'] && !userHasRole(['admin','editor'])) {
    die('Unauthorized');
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) $errors[] = 'Invalid CSRF token.';
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    if ($title === '' || $content === '') $errors[] = 'Both fields required.';
    if (mb_strlen($title) > 255) $errors[] = 'Title too long.';
    if (!$errors) {
        $up = $mysqli->prepare("UPDATE posts SET title=?, content=? WHERE id=?");
        $up->bind_param('ssi', $title, $content, $id);
        if ($up->execute()) { header('Location: index.php'); exit; }
        else $errors[] = 'Update failed.';
        $up->close();
    }
}
require_once __DIR__ . '/header.php';
?>
<h2>Edit Post</h2>
<?php foreach($errors as $err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endforeach; ?>
<form method="post">
  <?= csrf_field() ?>
  <div class="mb-3"><label class="form-label">Title</label>
    <input class="form-control" type="text" name="title" value="<?= e($_POST['title'] ?? $post['title']) ?>" maxlength="255" required>
  </div>
  <div class="mb-3"><label class="form-label">Content</label>
    <textarea class="form-control" name="content" rows="8" required><?= e($_POST['content'] ?? $post['content']) ?></textarea>
  </div>
  <button class="btn btn-primary" type="submit">Save</button>
</form>
<?php require_once __DIR__ . '/footer.php'; ?>
