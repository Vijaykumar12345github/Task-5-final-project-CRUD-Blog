<?php
session_start();

// Check if user is logged in AND has admin role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/header.php';
?>

<h2>Welcome, Admin!</h2>
<p>You are logged in as <strong><?= htmlspecialchars($_SESSION['role']) ?></strong>.</p>

<ul>
  <li><a href="create.php">Create New Post</a></li>
  <li><a href="edit.php">Edit Posts</a></li>
  <li><a href="delete.php">Delete Posts</a></li>
  <li><a href="logout.php">Logout</a></li>
</ul>

<?php require_once __DIR__ . '/footer.php'; ?>
