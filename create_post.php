<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';
requireLogin();
$user = currentUser();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) $errors[] = 'Invalid CSRF token.';
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    if ($title === '') $errors[] = 'Title is required.';
    if (mb_strlen($title) > 255) $errors[] = 'Title too long (max 255).';
    if ($content === '') $errors[] = 'Content is required.';
    if (!$errors) {
        $stmt = $mysqli->prepare("INSERT INTO posts (title, content, user_id) VALUES (?, ?, ?)");
        $stmt->bind_param('ssi', $title, $content, $user['id']);
        if ($stmt->execute()) {
            $stmt->close();
            header('Location: index.php'); exit;
        } else {
            $errors[] = 'DB error: could not save.';
        }
        $stmt->close();
    }
}

require_once __DIR__ . '/header.php';
?>
<h2>Create Post</h2>
<?php foreach($errors as $err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endforeach; ?>
<form method="post">
  <?= csrf_field() ?>
  <div class="mb-3"><label class="form-label">Title</label>
    <input class="form-control" type="text" name="title" value="<?= e($_POST['title'] ?? '') ?>" maxlength="255" required>
  </div>
  <div class="mb-3"><label class="form-label">Content</label>
    <textarea class="form-control" name="content" rows="8" required><?= e($_POST['content'] ?? '') ?></textarea>
  </div>
  <button class="btn btn-primary" type="submit">Save</button>
</form>
<?php require_once __DIR__ . '/footer.php'; ?>
