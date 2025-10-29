<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid CSRF token.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        // Rate-limit failed logins per IP
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        if (!checkRateLimit('login_'.$ip, 20, 60)) {
            $errors[] = 'Too many login attempts. Try again later.';
        }

        if (!$errors) {
            $stmt = $mysqli->prepare("SELECT id, password, role FROM users WHERE username = ? LIMIT 1");
            $stmt->bind_param('s', $username);
            $stmt->execute();
            $user = $stmt->get_result()->fetch_assoc();
            $stmt->close();
           if ($user && password_verify($password, $user['password'])) {
    // successful login
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['role'] = $user['role']; // store role in session

    if ($user['role'] === 'admin') {
        header('Location: admin_dashboard.php'); // redirect admin to admin panel
    } else {
        header('Location: index.php'); // normal user
    }
    exit;
}
 else {
                $errors[] = 'Invalid username or password.';
            }
        }
    }
}

require_once __DIR__ . '/header.php';
?>
<h2>Login</h2>
<?php foreach($errors as $err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endforeach; ?>
<form method="post">
  <?= csrf_field() ?>
  <div class="mb-3"><label class="form-label">Username</label>
    <input class="form-control" type="text" name="username">
  </div>
  <div class="mb-3"><label class="form-label">Password</label>
    <input class="form-control" type="password" name="password">
  </div>
  <button class="btn btn-primary" type="submit">Login</button>
</form>
<?php require_once __DIR__ . '/footer.php'; ?>
