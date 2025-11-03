<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/header.php';


// Search logic
$search = trim($_GET['search'] ?? '');
$where = $search ? "WHERE p.title LIKE CONCAT('%', ?, '%') OR p.content LIKE CONCAT('%', ?, '%')" : '';
$sqlCount = "SELECT COUNT(*) FROM posts p $where";
$stmt = $mysqli->prepare($sqlCount);
if ($search) $stmt->bind_param('ss', $search, $search);
$stmt->execute();
$stmt->bind_result($total);
$stmt->fetch();
$stmt->close();

$perPage = 3;
$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $perPage;

// Fetch posts
$sql = "SELECT p.*, u.username 
        FROM posts p 
        JOIN users u ON p.user_id = u.id 
        $where ORDER BY p.created_at DESC LIMIT ?, ?";
$stmt = $mysqli->prepare($sql);

if ($search) $stmt->bind_param('ssii', $search, $search, $offset, $perPage);
else $stmt->bind_param('ii', $offset, $perPage);

$stmt->execute();
$result = $stmt->get_result();
?>

<div class="container mt-5">
  <h1 class="text-center fw-bold text-primary mb-4">📰 All Posts</h1>

  <form method="get" class="d-flex justify-content-center mb-4">
    <input type="text" name="search" value="<?= e($search) ?>" class="form-control w-50 me-2" placeholder="🔍 Search posts...">
    <button type="submit" class="btn btn-primary">Search</button>
  </form>

  <?php if (isset($_SESSION['user_id'])): 
    $uid = $_SESSION['user_id'];
    $user = $mysqli->query("SELECT role FROM users WHERE id = $uid")->fetch_assoc();
    if ($user['role'] === 'admin' || $user['role'] === 'editor'): ?>
      <div class="text-end mb-3">
        <a href="create_post.php" class="btn btn-success">➕ New Post</a>
      </div>
  <?php endif; endif; ?>

  <div class="row g-4">
    <?php while ($post = $result->fetch_assoc()): ?>
      <div class="col-md-4">
        <div class="card shadow-sm h-100">
          <div class="card-body">
            <h5 class="card-title text-primary"><?= e($post['title']) ?></h5>
            <p class="card-text text-muted small">
              By <strong><?= e($post['username']) ?></strong> on <?= e($post['created_at']) ?>
            </p>
            <p class="card-text"><?= nl2br(e(substr($post['content'], 0, 150))) ?>...</p>
            <a href="view_post.php?id=<?= $post['id'] ?>" class="btn btn-outline-primary btn-sm">Read More</a>

            <?php if (isset($user['role']) && ($user['role'] === 'admin' || $user['role'] === 'editor')): ?>
              <div class="mt-2">
                <a href="edit_post.php?id=<?= $post['id'] ?>" class="text-warning me-2">✏️ Edit</a>
                <a href="delete_post.php?id=<?= $post['id'] ?>" 
                   onclick="return confirm('Are you sure you want to delete this post?');" 
                   class="text-danger">🗑 Delete</a>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>

  <?php
  $stmt->close();
  $totalPages = ceil($total / $perPage);
  ?>

  <!-- Pagination -->
  <nav class="mt-5">
    <ul class="pagination justify-content-center">
      <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <li class="page-item <?= $page === $i ? 'active' : '' ?>">
          <a class="page-link" href="?page=<?= $i ?><?= $search ? '&search=' . urlencode($search) : '' ?>"><?= $i ?></a>
        </li>
      <?php endfor; ?>
    </ul>
  </nav>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
