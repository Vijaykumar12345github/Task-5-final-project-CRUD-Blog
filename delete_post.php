<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';
requireLogin();
$user = currentUser();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php'); exit;
}

if (!verify_csrf($_POST['csrf_token'] ?? '')) {
    die('Invalid CSRF token.');
}

$id = (int)($_POST['id'] ?? 0);
$stmt = $mysqli->prepare("SELECT user_id FROM posts WHERE id=? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$post) { header('Location: index.php'); exit; }
if ($post['user_id'] != $user['id'] && !userHasRole('admin')) { die('Unauthorized'); }

$del = $mysqli->prepare("DELETE FROM posts WHERE id=?");
$del->bind_param('i', $id);
$del->execute();
$del->close();

header('Location: index.php');
exit;
