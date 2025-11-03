<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    if (!checkRateLimit('reg_'.$ip, 10, 60)) {
        $errors[] = 'Too many registration attempts. Try again later.';
    }

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'user';

    // Validation rules
    if (strlen($username) < 3) $errors[] = 'Username must be at least 3 characters long.';
    if (!preg_match('/^[A-Za-z0-9_\.@-]+$/', $username)) $errors[] = 'Username contains invalid characters.';

    // Password validation
    if (strlen($password) < 8)
        $errors[] = 'Password must be at least 8 characters.';
    if (!preg_match('/[A-Z]/', $password))
        $errors[] = 'Password must contain at least one uppercase letter.';
    if (!preg_match('/[a-z]/', $password))
        $errors[] = 'Password must contain at least one lowercase letter.';
    if (!preg_match('/[0-9]/', $password))
        $errors[] = 'Password must contain at least one number.';
    if (!preg_match('/[@$!%*?&]/', $password))
        $errors[] = 'Password must contain at least one special symbol (@$!%*?&).';

    if (!verify_csrf($_POST['csrf_token'] ?? '')) $errors[] = 'Invalid CSRF token.';

    if (!$errors) {
        $stmt = $mysqli->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        if ($stmt->get_result()->fetch_assoc()) {
            $errors[] = 'Username already exists.';
        }
        $stmt->close();
    }

    if (!$errors) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $ins = $mysqli->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        $ins->bind_param('sss', $username, $hash, $role);
        if ($ins->execute()) {
            $_SESSION['user_id'] = $ins->insert_id;
            header('Location: index.php');
            exit;
        } else {
            $errors[] = 'Database error.';
        }
        $ins->close();
    }
}
require_once __DIR__ . '/header.php';
?>

<!-- 🌈 Stylish Registration Form -->
<style>
body {
    background: linear-gradient(to right, #11998e, #38ef7d);
    font-family: 'Poppins', sans-serif;
}
.register-box {
    max-width: 380px;
    margin: 80px auto;
    background: #fff;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 8px 16px rgba(0,0,0,0.2);
}
.register-box h2 {
    text-align: center;
    margin-bottom: 20px;
    font-weight: 600;
    color: #333;
}
.register-box input, .register-box select {
    width: 100%;
    padding: 10px;
    margin-bottom: 10px;
    border-radius: 8px;
    border: 1px solid #ccc;
}
.btn {
    width: 100%;
    background: #11998e;
    color: white;
    padding: 10px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s;
}
.btn:hover {
    background: #0d776d;
}
.error {
    color: red;
    font-size: 14px;
}
.password-hint {
    font-size: 13px;
    color: #555;
    margin-top: -5px;
}
</style>

<div class="register-box">
<h2>Register Account</h2>
<?php foreach($errors as $err): ?>
    <div class="error"><?= e($err) ?></div>
<?php endforeach; ?>

<form method="post">
    <?= csrf_field() ?>
    <label>Username</label>
    <input type="text" name="username" value="<?= e($_POST['username'] ?? '') ?>" required>

    <label>Password</label>
    <input type="password" name="password" id="password" required>
    <div class="password-hint" id="passwordHint">
        Must include uppercase, lowercase, number & symbol (@$!%*?&), min 8 chars.
    </div>

    <label>Role</label>
    <select name="role">
        <option value="user">User</option>
        <option value="admin">Admin</option>
        <option value="other">Other</option>
    </select>

    <button class="btn" type="submit">Register</button>
</form>
<p style="text-align:center;margin-top:10px;">Already registered? <a href="login.php">Login</a></p>
</div>

<script>
// Client-side password validation
document.getElementById('password').addEventListener('input', function() {
    const p = this.value;
    let msg = '';
    if (p.length < 8) msg += 'Min 8 chars. ';
    if (!/[A-Z]/.test(p)) msg += 'Add uppercase. ';
    if (!/[a-z]/.test(p)) msg += 'Add lowercase. ';
    if (!/[0-9]/.test(p)) msg += 'Add number. ';
    if (!/[@$!%*?&]/.test(p)) msg += 'Add symbol. ';
    document.getElementById('passwordHint').textContent = msg || 'Strong password ✅';
});
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
