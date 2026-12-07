<?php require_once __DIR__ . '/functions.php';
$theme = $_COOKIE['theme'] ?? 'light'; ?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= e($theme) ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle ?? 'University Portal') ?></title>
<link rel="stylesheet" href="/css/style.css">
</head>
<body>
<nav class="navbar">
  <a class="brand" href="/index.php">🎓 UniPortal</a>
  <div class="links">
    <?php if (is_admin()): ?>
      <a href="/admin/index.php">Dashboard</a>
      <a href="/admin/courses.php">Courses</a>
      <a href="/admin/students.php">Students</a>
      <a href="/admin/results.php">Results</a>
    <?php elseif (is_logged_in()): ?>
      <a href="/courses.php">Courses</a>
      <a href="/my-courses.php">My Courses</a>
      <a href="/results.php">Results</a>
      <a href="/profile.php">Profile</a>
    <?php endif; ?>
    <button id="themeBtn" type="button">🌓</button>
    <?php if (is_logged_in()): ?>
      <a href="/logout.php">Logout (<?= e($_SESSION['user']['name']) ?>)</a>
    <?php else: ?>
      <a href="/login.php">Login</a><a href="/register.php">Register</a>
    <?php endif; ?>
  </div>
</nav>
<main class="container">
<?= flash() ?>
