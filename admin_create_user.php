<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';
requireLogin();
if (!userHasRole('admin')) {
    header('Location: index.php'); exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) $errors[] = 'Invalid CSRF token.';
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'user';

    if (strlen($username) < 3) $errors[] = 'Username must be at least 3 chars.';
    if (strlen($password) < 6) $errors[] = 'Password must be at least 6 chars.';
    if (!in_array($role, ['user','editor','admin'])) $errors[] = 'Invalid role.';

    if (!$errors) {
        $stmt = $mysqli->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        if ($stmt->get_result()->fetch_assoc()) $errors[] = 'Username taken.';
        $stmt->close();
    }

    if (!$errors) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $ins = $mysqli->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        $ins->bind_param('sss', $username, $hash, $role);
        if ($ins->execute()) {
            $success = 'User created.';
        } else $errors[] = 'DB error.';
        $ins->close();
    }
}

require_once __DIR__ . '/header.php';
?>
<h2>Create User (Admin)</h2>
<?php foreach($errors as $err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endforeach; ?>
<?php if (!empty($success)): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
<form method="post">
  <?= csrf_field() ?>
  <div class="mb-3"><label class="form-label">Username</label>
    <input class="form-control" type="text" name="username" value="<?= e($_POST['username'] ?? '') ?>"></div>
  <div class="mb-3"><label class="form-label">Password</label>
    <input class="form-control" type="password" name="password"></div>
  <div class="mb-3"><label class="form-label">Role</label>
    <select class="form-select" name="role">
      <option value="user">User</option>
      <option value="editor">Editor</option>
      <option value="admin">Admin</option>
    </select>
  </div>
  <button class="btn btn-primary" type="submit">Create</button>
</form>
<?php require_once __DIR__ . '/footer.php'; ?>
