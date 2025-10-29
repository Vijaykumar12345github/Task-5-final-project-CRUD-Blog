<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Rate limit registration attempts per IP
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    if (!checkRateLimit('reg_'.$ip, 10, 60)) {
        $errors[] = 'Too many registration attempts. Try again later.';
    }

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'user';

    // Validate role input
    if (!in_array($role, ['admin', 'user', 'other'])) {
        $role = 'user';
    }

    // Validate username
    if (strlen($username) < 3) $errors[] = 'Username must be at least 3 characters.';
    if (!preg_match('/^[A-Za-z0-9_\.@-]+$/', $username)) $errors[] = 'Username contains invalid characters.';

    // Strong password validation
    if (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters long.';
    }
    if (!preg_match('/[A-Z]/', $password)) {
        $errors[] = 'Password must contain at least one uppercase letter.';
    }
    if (!preg_match('/[a-z]/', $password)) {
        $errors[] = 'Password must contain at least one lowercase letter.';
    }
    if (!preg_match('/[0-9]/', $password)) {
        $errors[] = 'Password must contain at least one number.';
    }
    if (!preg_match('/[\W_]/', $password)) {
        $errors[] = 'Password must contain at least one special character.';
    }

    if (!verify_csrf($_POST['csrf_token'] ?? '')) $errors[] = 'Invalid CSRF token.';

    // Check if username already exists
    if (!$errors) {
        $stmt = $mysqli->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        if ($stmt->get_result()->fetch_assoc()) {
            $errors[] = 'Username taken.';
        }
        $stmt->close();
    }

    // Insert user if no errors
    if (!$errors) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $ins = $mysqli->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        $ins->bind_param('sss', $username, $hash, $role);
        if ($ins->execute()) {
            $_SESSION['user_id'] = $ins->insert_id;
            header('Location: index.php');
            exit;
        } else {
            $errors[] = 'Database error occurred.';
        }
        $ins->close();
    }
}

require_once __DIR__ . '/header.php';
?>
<h2>Register</h2>
<?php foreach($errors as $err): ?>
<div class="alert alert-danger"><?= e($err) ?></div>
<?php endforeach; ?>

<form method="post">
  <?= csrf_field() ?>
  <div class="mb-3">
    <label class="form-label">Username</label>
    <input class="form-control" type="text" name="username" value="<?= e($_POST['username'] ?? '') ?>">
  </div>
  <div class="mb-3">
    <label class="form-label">Password</label>
    <input class="form-control" type="password" name="password" placeholder="At least 8 chars, 1 uppercase, 1 special char">
  </div>
  <div class="mb-3">
    <label class="form-label">Select Role</label>
    <select class="form-control" name="role">
      <option value="user" <?= (($_POST['role'] ?? '') == 'user') ? 'selected' : '' ?>>User</option>
      <option value="admin" <?= (($_POST['role'] ?? '') == 'admin') ? 'selected' : '' ?>>Admin</option>
      <option value="other" <?= (($_POST['role'] ?? '') == 'other') ? 'selected' : '' ?>>Other</option>
    </select>
  </div>
  <button class="btn btn-primary" type="submit">Register</button>
</form>

<?php require_once __DIR__ . '/footer.php'; ?>
