<?php
session_start();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Blog CRUD</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <nav>
    <a href="index.php">Home</a>
    <?php if(isset($_SESSION['user'])): ?>
      <a href="create.php">Create Post</a>
      <a href="logout.php">Logout (<?=htmlspecialchars($_SESSION['user'])?>)</a>
    <?php else: ?>
      <a href="register.php">Register</a>
      <a href="login.php">Login</a>
    <?php endif; ?>
  </nav>
  <main>
 </main>
</body>
</html>