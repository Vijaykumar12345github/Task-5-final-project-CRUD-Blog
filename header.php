<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';
$user = currentUser();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Mini Blog</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- ✅ Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- ✅ Google Fonts & Custom CSS -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f8f9fa;
    }
    .navbar {
      background: linear-gradient(90deg, #007bff, #6610f2);
    }
    .navbar-brand {
      font-weight: 600;
      font-size: 1.4rem;
      color: #fff !important;
    }
    .card {
      border: none;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      border-radius: 15px;
      transition: transform 0.2s ease;
    }
    .card:hover {
      transform: translateY(-5px);
    }
    .footer {
      background-color: #212529;
      color: #ccc;
      text-align: center;
      padding: 20px 0;
      margin-top: 50px;
    }
    .pagination .page-link {
      border-radius: 50px;
    }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="index.php">Mini Blog</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navmenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navmenu">
      <ul class="navbar-nav ms-auto">
        <?php if ($user): ?>
          <li class="nav-item"><a class="nav-link" href="#">👋 <?= e($user['username']) ?></a></li>
          <li class="nav-item"><a class="nav-link" href="create_post.php"✍️ New Post</a></li>
          <?php if ($user['role'] === 'admin'): ?>
            <li class="nav-item"><a class="nav-link" href="admin_dashboard.php">⚙️ Admin</a></li>
          <?php endif; ?>
          <li class="nav-item"><a class="nav-link" href="logout.php">🚪 Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="login.php">🔑 Login</a></li>
          <li class="nav-item"><a class="nav-link" href="register.php">📝 Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<main class="container my-5">
