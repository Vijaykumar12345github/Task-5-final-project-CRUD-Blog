<?php
session_start();
include 'db.php';

$result = $conn->query("SELECT * FROM posts ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head><title>Blog</title></head>
<body>
<h2>All Posts</h2>
<a href="add.php">Add New Post</a> | 
<?php if(isset($_SESSION['username'])): ?>
    Welcome, <?= $_SESSION['username'] ?> | <a href="logout.php">Logout</a>
<?php else: ?>
    <a href="login.php">Login</a> | <a href="register.php">Register</a>
<?php endif; ?>
<hr>

<?php while($row = $result->fetch_assoc()): ?>
    <h3><?= $row['title'] ?></h3>
    <p><?= $row['content'] ?></p>
    <small><?= $row['created_at'] ?></small><br>
    <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> | 
    <a href="delete.php?id=<?= $row['id'] ?>">Delete</a>
    <hr>
<?php endwhile; ?>

</body>
</html>
