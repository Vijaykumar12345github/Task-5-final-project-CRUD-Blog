<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/header.php';

// Pagination settings
$limit = 5;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Search
$search = trim($_GET['search'] ?? '');
$searchParam = "%$search%";

// Count total
if ($search !== '') {
    $countSql = "SELECT COUNT(*) AS total FROM posts p JOIN users u ON p.user_id=u.id
                 WHERE p.title LIKE ? OR p.content LIKE ?";
    $stmtCount = $mysqli->prepare($countSql);
    $stmtCount->bind_param('ss', $searchParam, $searchParam);
} else {
    $stmtCount = $mysqli->prepare("SELECT COUNT(*) AS total FROM posts");
}
$stmtCount->execute();
$total = (int)$stmtCount->get_result()->fetch_assoc()['total'];
$stmtCount->close();

// Fetch posts
if ($search !== '') {
    $sql = "SELECT p.id,p.title,p.content,p.created_at,u.username,p.user_id
            FROM posts p JOIN users u ON p.user_id=u.id
            WHERE p.title LIKE ? OR p.content LIKE ?
            ORDER BY p.created_at DESC LIMIT ?,?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param('ssii', $searchParam, $searchParam, $offset, $limit);
} else {
    $sql = "SELECT p.id,p.title,p.content,p.created_at,u.username,p.user_id
            FROM posts p JOIN users u ON p.user_id=u.id
            ORDER BY p.created_at DESC LIMIT ?,?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param('ii', $offset, $limit);
}
$stmt->execute();
$res = $stmt->get_result();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="mb-0">All Posts</h2>
  <form class="d-flex" method="get" action="index.php">
    <input class="form-control me-2" type="search" name="search" value="<?= e($search) ?>" placeholder="Search posts...">
    <button class="btn btn-primary" type="submit">Search</button>
  </form>
</div>

<?php if ($search !== ''): ?>
  <p class="text-muted small">Showing results for: <strong><?= e($search) ?></strong> — <?= $total ?> matched</p>
<?php endif; ?>

<?php while ($post = $res->fetch_assoc()): ?>
  <div class="card mb-3">
    <div class="card-body">
      <h5 class="card-title"><?= e($post['title']) ?></h5>
      <h6 class="card-subtitle mb-2 text-muted">
        By <?= e($post['username']) ?> on <?= e($post['created_at']) ?>
      </h6>
      <p class="card-text"><?= nl2br(e(strlen($post['content'])>700 ? substr($post['content'],0,700).'...' : $post['content'])) ?></p>
      <?php if (isLoggedIn() && $post['user_id'] == $_SESSION['user_id']): ?>
        <a href="edit_post.php?id=<?= $post['id'] ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
       <form method="post" action="delete_post.php" style="display:inline" onsubmit="return confirm('Delete this post?')">
  <?= csrf_field() ?>
  <input type="hidden" name="id" value="<?= (int)$post['id'] ?>">
  <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
</form>

      <?php endif; ?>
    </div>
  </div>
<?php endwhile; ?>

<?php
$totalPages = max(1, (int)ceil($total / $limit));
if ($totalPages > 1): ?>
<nav aria-label="Pagination">
  <ul class="pagination justify-content-center">
    <?php for ($i = 1; $i <= $totalPages; $i++):
      $active = ($i === $page) ? ' active' : '';
      $url = '?page='.$i.($search !== '' ? '&search='.urlencode($search) : '');
    ?>
      <li class="page-item<?= $active ?>"><a class="page-link" href="<?= $url ?>"><?= $i ?></a></li>
    <?php endfor; ?>
  </ul>
</nav>
<?php endif; ?>

<?php
$stmt->close();
require_once __DIR__ . '/footer.php';
?>
