<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';
requireLogin();
if (!userHasRole('admin')) {
    header('Location: index.php');
    exit;
}
require_once __DIR__ . '/header.php';
?>
<h2>Admin Dashboard</h2>
<p>Welcome, <?= e(currentUser()['username']) ?>. Manage users and posts here.</p>
<ul>
  <li><a href="admin_create_user.php">Create user (admin/editor/user)</a></li>
  <li><a href="index.php">View site</a></li>
  <li><a href="logout.php">Logout</a></li>
</ul>
<?php require_once __DIR__ . '/footer.php'; ?>
